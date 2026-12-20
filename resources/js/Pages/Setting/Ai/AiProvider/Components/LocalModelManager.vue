<script setup>
/**
 * "Yerel Modelleri Yönet" for the built-in local AI service: the model engine (llama.cpp, installed
 * by the app), the models on this server's disk, one-click install of the recommended 3B/7B/8B models
 * from Hugging Face and removal. Downloads run on the server in their own process; this only starts
 * them and polls.
 */
import {computed, onBeforeUnmount, ref, watch} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import LocalModelGuide from "./LocalModelGuide.vue"

const {t} = useI18n()

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    provider: {type: Object, default: null},
})
const emit = defineEmits(['update:modelValue', 'changed'])

const show = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})

const loading = ref(false)
const error = ref(null)
const actionError = ref(null)
const installed = ref(null)
const catalog = ref([])
const embeddingCatalog = ref([])
const states = ref({})
const engine = ref({installed: false, supported: true, running: false, model: null, embedding_running: false, embedding_model: null, install: null})
const defaultModel = ref(null)
const customSource = ref('')
const inspecting = ref(false)
const inspection = ref(null)
const selectedFile = ref('')
const showGuide = ref(false)
const guideKind = ref('models')
let timer = null

const openGuide = (kind) => {
    guideKind.value = kind
    showGuide.value = true
}

const installedIds = computed(() => new Set((installed.value ?? []).map(m => m.id)))
const engineInstalling = computed(() => engine.value.install?.status === 'pulling')
const busy = computed(() => engineInstalling.value || Object.values(states.value).some(s => s.status === 'pulling'))

const url = (name) => route(`ai-provider.local-models.${name}`, props.provider.id)
const gb = (bytes) => `${(bytes / 1073741824).toFixed(1)} GB`
const percent = (state) => state?.total > 0 ? Math.min(100, Math.round(state.completed / state.total * 100)) : 0
const isDefault = (id) => defaultModel.value === id
const isCatalogSpec = (spec) => catalog.value.some(m => m.id === spec) || embeddingCatalog.value.some(m => m.id === spec)
const isEmbedding = (id) => embeddingCatalog.value.some(m => m.id === id)

const load = async () => {
    loading.value = true
    try {
        const {data} = await axios.get(url('index'))
        installed.value = data.installed
        error.value = data.error
        catalog.value = data.catalog
        embeddingCatalog.value = data.embedding_catalog ?? []
        states.value = data.states
        engine.value = data.engine
        defaultModel.value = data.default_model
    } catch (e) {
        error.value = e.response?.data?.message ?? t('localModel.loadError')
    } finally {
        loading.value = false
    }
}

const poll = async () => {
    const before = {models: states.value, engine: engine.value.install?.status}
    try {
        const {data} = await axios.get(url('states'))
        states.value = data.states
        engine.value = data.engine
    } catch (e) {
        return
    }
    // a download or the engine install just finished: refresh what is installed
    const finished = Object.keys(states.value).some(m => before.models[m]?.status === 'pulling' && states.value[m].status !== 'pulling')
        || (before.engine === 'pulling' && engine.value.install?.status !== 'pulling')
    if (finished) {
        await load()
        emit('changed')
    }
}

watch(busy, (working) => {
    clearInterval(timer)
    timer = working ? setInterval(poll, 2000) : null
})

watch(show, (open) => {
    if (open && props.provider) {
        actionError.value = null
        customSource.value = ''
        inspection.value = null
        load()
    } else {
        clearInterval(timer)
        timer = null
    }
})

onBeforeUnmount(() => clearInterval(timer))

const run = async (action) => {
    actionError.value = null
    try {
        await action()
    } catch (e) {
        actionError.value = e.response?.data?.message ?? t('localModel.actionError')
    }
}

const install = (spec) => run(async () => {
    const {data} = await axios.post(url('pull'), {model: spec})
    states.value = data.states
})

watch(customSource, () => { inspection.value = null })

// Before anything is downloaded, the server looks at the pasted Hugging Face link: is it a GGUF chat model the engine can run?
const inspect = () => run(async () => {
    inspecting.value = true
    inspection.value = null
    try {
        const {data} = await axios.post(url('inspect'), {source: customSource.value.trim()})
        inspection.value = data
        selectedFile.value = data.recommended ?? ''
    } finally {
        inspecting.value = false
    }
})

const fileOptions = computed(() => (inspection.value?.files ?? []).map(f => ({
    id: f.file,
    label: [f.file, f.size_gb ? `${f.size_gb} GB` : null, f.ram_gb ? `~${f.ram_gb} GB RAM` : null, f.file === inspection.value.recommended ? t('localModel.recommendedFile') : null].filter(Boolean).join(' · '),
})))
const selectedWarning = computed(() => inspection.value?.files?.find(f => f.file === selectedFile.value)?.warning)

const installChecked = () => run(async () => {
    await install(`${inspection.value.repo}:${selectedFile.value}`)
    customSource.value = ''
    inspection.value = null
})

const installEngine = () => run(async () => {
    engine.value = (await axios.post(url('engine.install'))).data.engine
})

const stopEngine = () => run(async () => {
    engine.value = (await axios.delete(url('engine.stop'))).data.engine
})

const remove = (id) => run(async () => {
    if (!confirm(t('localModel.removeConfirm', {name: id}))) return
    await axios.delete(url('destroy'), {data: {model: id}})
    await load()
    emit('changed')
})

const useAsDefault = (id) => run(async () => {
    defaultModel.value = (await axios.post(url('default-model'), {model: id})).data.default_model
    emit('changed')
})
</script>

<template>
    <teleport to="body">
        <Modal v-model="show" :header="`${t('localModel.title')}${provider ? ' · ' + provider.name : ''}`" closeable close-button size="2xl">
            <div class="space-y-5">
                <div class="flex gap-3 rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-200">
                    <font-awesome-icon icon="shield" class="mt-0.5 shrink-0"/>
                    <span v-text="t('localModel.localNote')"/>
                </div>

                <div v-if="error" class="rounded-lg border border-rose-300 bg-rose-50 p-3 text-sm text-rose-800 dark:border-rose-700 dark:bg-rose-900/20 dark:text-rose-200">
                    <p class="font-semibold" v-text="error"/>
                </div>

                <p v-if="actionError" class="text-sm text-rose-600" v-text="actionError"/>

                <!-- Engine -->
                <section>
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <h4 class="font-semibold" v-text="t('localModel.engine')"/>
                        <button type="button" class="text-xs text-sky-600 hover:underline" @click="openGuide('windows')">
                            <font-awesome-icon icon="circle-question" class="mr-1"/>{{ t('localModel.guideWindows') }}
                        </button>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3 text-sm dark:border-slate-700">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span v-if="engine.installed" class="text-emerald-600">
                                <font-awesome-icon icon="check" class="mr-1"/>{{ t('localModel.engineInstalled') }}
                                <span class="ml-2 text-slate-500" v-text="engine.running ? t('localModel.engineRunning', {model: engine.model}) : t('localModel.engineIdle')"/>
                            </span>
                            <span v-else class="text-amber-600" v-text="t('localModel.engineMissing')"/>
                            <div class="flex gap-2">
                                <simple-button v-if="engine.running" color="neutral" size="slim" @click="stopEngine">
                                    <font-awesome-icon icon="stop" class="mr-1"/>{{ t('localModel.engineStop') }}
                                </simple-button>
                                <simple-button v-if="!engine.installed && engine.supported && !engineInstalling" color="green" size="slim" @click="installEngine">
                                    <font-awesome-icon icon="download" class="mr-1"/>{{ t('localModel.engineInstall') }}
                                </simple-button>
                            </div>
                        </div>
                        <p v-if="!engine.installed" class="mt-1 text-xs text-slate-500" v-text="engine.supported ? t('localModel.engineHelp') : t('localModel.engineUnsupported')"/>
                        <div v-if="engineInstalling" class="mt-2">
                            <div class="h-2 overflow-hidden rounded bg-slate-200 dark:bg-slate-700">
                                <div class="h-full bg-emerald-500 transition-all" :style="{width: percent(engine.install) + '%'}"/>
                            </div>
                            <p class="mt-1 text-xs text-slate-500" v-text="`${engine.install.message} ${percent(engine.install)}%`"/>
                        </div>
                        <p v-else-if="engine.install?.status === 'failed'" class="mt-1 text-xs text-rose-600" v-text="engine.install.message"/>
                    </div>
                </section>

                <section v-if="installed !== null">
                    <h4 class="mb-2 font-semibold" v-text="t('localModel.installed')"/>
                    <p v-if="!installed.length" class="text-sm text-slate-400" v-text="t('localModel.noneInstalled')"/>
                    <ul v-else class="divide-y divide-slate-100 rounded-lg border border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                        <li v-for="model in installed" :key="model.id" class="flex flex-wrap items-center justify-between gap-2 p-3 text-sm">
                            <div>
                                <span class="font-medium" v-text="model.id"/>
                                <span class="ml-2 text-slate-400" v-text="gb(model.size)"/>
                                <span v-if="engine.model === model.id || engine.embedding_model === model.id" class="ml-2 rounded bg-sky-100 px-2 py-0.5 text-xs text-sky-700" v-text="t('localModel.loaded')"/>
                                <span v-if="isEmbedding(model.id)" class="ml-2 rounded bg-purple-100 px-2 py-0.5 text-xs text-purple-700" v-text="t('localModel.embedding.badge')"/>
                                <span v-if="isDefault(model.id)" class="ml-2 rounded bg-emerald-100 px-2 py-0.5 text-xs text-emerald-700" v-text="t('localModel.default')"/>
                            </div>
                            <div class="flex gap-2">
                                <simple-button v-if="!isDefault(model.id) && !isEmbedding(model.id)" color="neutral" size="slim" @click="useAsDefault(model.id)">
                                    <span v-text="t('localModel.useAsDefault')"/>
                                </simple-button>
                                <simple-button color="red" size="slim" @click="remove(model.id)">
                                    <font-awesome-icon icon="trash"/>
                                </simple-button>
                            </div>
                        </li>
                    </ul>
                </section>

                <section>
                    <div class="mb-1 flex items-center justify-between gap-2">
                        <h4 class="font-semibold" v-text="t('localModel.recommended')"/>
                        <button type="button" class="text-xs text-sky-600 hover:underline" @click="openGuide('models')">
                            <font-awesome-icon icon="circle-question" class="mr-1"/>{{ t('localModel.guideModels') }}
                        </button>
                    </div>
                    <p class="mb-2 text-xs text-slate-500" v-text="t('localModel.recommendedHelp')"/>
                    <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                        <li v-for="model in catalog" :key="model.id" class="p-3 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-medium" v-text="`${model.family} ${model.parameters}`"/>
                                    <span class="ml-2 text-xs text-slate-400" v-text="t('localModel.requirements', {size: model.size_gb, ram: model.ram_gb})"/>
                                </div>
                                <span v-if="installedIds.has(model.id)" class="text-xs text-emerald-600">
                                    <font-awesome-icon icon="check" class="mr-1"/>{{ t('localModel.alreadyInstalled') }}
                                </span>
                                <simple-button
                                    v-else-if="states[model.id]?.status !== 'pulling'"
                                    color="green"
                                    size="slim"
                                    :disabled="installed === null"
                                    @click="install(model.id)"
                                >
                                    <font-awesome-icon icon="download" class="mr-1"/>{{ t('localModel.install') }}
                                </simple-button>
                            </div>
                            <p class="mt-1 text-xs text-slate-500" v-text="model.description"/>
                            <p class="mt-0.5 text-xs text-slate-400" v-text="`huggingface.co/${model.repo}`"/>
                            <div v-if="states[model.id]?.status === 'pulling'" class="mt-2">
                                <div class="h-2 overflow-hidden rounded bg-slate-200 dark:bg-slate-700">
                                    <div class="h-full bg-emerald-500 transition-all" :style="{width: percent(states[model.id]) + '%'}"/>
                                </div>
                                <p class="mt-1 text-xs text-slate-500" v-text="`${t('localModel.downloading')} ${percent(states[model.id])}%`"/>
                            </div>
                            <p v-else-if="states[model.id]?.status === 'failed'" class="mt-1 text-xs text-rose-600" v-text="states[model.id].message"/>
                        </li>
                    </ul>
                </section>

                <!-- Embedding model: the default of the agents' document search -->
                <section v-if="embeddingCatalog.length">
                    <h4 class="mb-1 font-semibold" v-text="t('localModel.embedding.title')"/>
                    <p class="mb-2 text-xs text-slate-500" v-text="t('localModel.embedding.help')"/>
                    <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                        <li v-for="model in embeddingCatalog" :key="model.id" class="p-3 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-medium" v-text="`${model.family} (${model.parameters})`"/>
                                    <span class="ml-2 text-xs text-slate-400" v-text="t('localModel.requirements', {size: model.size_gb, ram: model.ram_gb})"/>
                                </div>
                                <span v-if="installedIds.has(model.id)" class="text-xs text-emerald-600">
                                    <font-awesome-icon icon="check" class="mr-1"/>{{ t('localModel.alreadyInstalled') }}
                                </span>
                                <simple-button v-else-if="states[model.id]?.status !== 'pulling'" color="green" size="slim" :disabled="installed === null" @click="install(model.id)">
                                    <font-awesome-icon icon="download" class="mr-1"/>{{ t('localModel.install') }}
                                </simple-button>
                            </div>
                            <p class="mt-1 text-xs text-slate-500" v-text="model.description"/>
                            <p class="mt-0.5 text-xs text-slate-400" v-text="`huggingface.co/${model.repo}`"/>
                            <div v-if="states[model.id]?.status === 'pulling'" class="mt-2">
                                <div class="h-2 overflow-hidden rounded bg-slate-200 dark:bg-slate-700">
                                    <div class="h-full bg-emerald-500 transition-all" :style="{width: percent(states[model.id]) + '%'}"/>
                                </div>
                                <p class="mt-1 text-xs text-slate-500" v-text="`${t('localModel.downloading')} ${percent(states[model.id])}%`"/>
                            </div>
                            <p v-else-if="states[model.id]?.status === 'failed'" class="mt-1 text-xs text-rose-600" v-text="states[model.id].message"/>
                        </li>
                    </ul>
                </section>

                <section>
                    <div class="mb-1 flex items-center justify-between gap-2">
                        <h4 class="font-semibold" v-text="t('localModel.custom')"/>
                        <button type="button" class="text-xs text-sky-600 hover:underline" @click="openGuide('models')">
                            <font-awesome-icon icon="circle-question" class="mr-1"/>{{ t('localModel.guideModels') }}
                        </button>
                    </div>
                    <p class="mb-2 text-xs text-slate-500" v-text="t('localModel.customHelp')"/>
                    <div class="flex gap-2">
                        <text-input v-model="customSource" class="flex-1" :placeholder="t('localModel.customPlaceholder')" @keyup.enter="customSource.trim() && inspect()"/>
                        <simple-button color="neutral" :loading="inspecting" :disabled="!customSource.trim() || installed === null" @click="inspect">
                            <font-awesome-icon icon="magnifying-glass" class="mr-1"/>{{ t('localModel.check') }}
                        </simple-button>
                    </div>

                    <!-- result of the pre-download check -->
                    <div v-if="inspection && !inspection.ok" class="mt-3 rounded-lg border border-rose-300 bg-rose-50 p-3 text-sm text-rose-800 dark:border-rose-700 dark:bg-rose-900/20 dark:text-rose-200">
                        <p class="font-semibold">
                            <font-awesome-icon icon="triangle-exclamation" class="mr-1"/>{{ inspection.raw ? t('localModel.rawTitle') : t('localModel.notSuitable') }}
                        </p>
                        <p class="mt-1" v-text="inspection.message"/>
                        <a v-if="inspection.search_url" :href="inspection.search_url" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-sky-600 underline">
                            {{ t('localModel.searchGguf') }}
                        </a>
                    </div>
                    <div v-else-if="inspection" class="mt-3 space-y-2 rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-900 dark:border-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-100">
                        <p class="font-semibold">
                            <font-awesome-icon icon="check" class="mr-1"/>{{ t('localModel.suitable') }}
                            <a :href="inspection.url" target="_blank" rel="noopener noreferrer" class="ml-1 font-normal text-sky-600 underline" v-text="inspection.repo"/>
                        </p>
                        <ul v-if="inspection.warnings.length" class="list-disc space-y-1 pl-5 text-amber-700 dark:text-amber-300">
                            <li v-for="warning in inspection.warnings" :key="warning" v-text="warning"/>
                        </ul>
                        <div class="flex gap-2">
                            <select-input v-model="selectedFile" class="flex-1" :options="fileOptions"/>
                            <simple-button color="green" :disabled="!selectedFile" @click="installChecked">
                                <font-awesome-icon icon="download" class="mr-1"/>{{ t('localModel.install') }}
                            </simple-button>
                        </div>
                        <p v-if="selectedWarning" class="text-xs text-amber-700 dark:text-amber-300" v-text="selectedWarning"/>
                    </div>

                    <template v-for="(state, spec) in states" :key="spec">
                        <div v-if="state.status === 'pulling' && !isCatalogSpec(spec)" class="mt-2">
                            <div class="h-2 overflow-hidden rounded bg-slate-200 dark:bg-slate-700">
                                <div class="h-full bg-emerald-500 transition-all" :style="{width: percent(state) + '%'}"/>
                            </div>
                            <p class="mt-1 text-xs text-slate-500" v-text="`${spec} — ${t('localModel.downloading')} ${percent(state)}%`"/>
                        </div>
                        <p v-else-if="state.status === 'failed' && !isCatalogSpec(spec)" class="mt-2 text-xs text-rose-600" v-text="`${spec}: ${state.message}`"/>
                    </template>
                </section>
            </div>
        </Modal>
    </teleport>

    <local-model-guide v-model="showGuide" :guide="guideKind"/>
</template>

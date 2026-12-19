<script setup>
/**
 * "Modelleri Yönet" for an Ollama AI service: what is installed on the server,
 * one-click install of the recommended 3B/7B/8B models and removal. The download
 * itself runs on the server in its own process; this only starts it and polls.
 */
import {computed, onBeforeUnmount, ref, watch} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import TextInput from "@/Components/Form/TextInput.vue"

const {t} = useI18n()

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    provider: {type: Object, default: null},
})
const emit = defineEmits(['update:modelValue'])

const show = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})

const loading = ref(false)
const error = ref(null)
const actionError = ref(null)
const installed = ref(null)
const catalog = ref([])
const states = ref({})
const defaultModel = ref(null)
const isLocal = ref(true)
const customModel = ref('')
let timer = null

const installedNames = computed(() => new Set((installed.value ?? []).map(m => m.name)))
const anyPulling = computed(() => Object.values(states.value).some(s => s.status === 'pulling'))

const url = (name) => route(`ai-provider.ollama.${name}`, props.provider.id)
const gb = (bytes) => `${(bytes / 1073741824).toFixed(1)} GB`
const percent = (state) => state.total > 0 ? Math.min(100, Math.round(state.completed / state.total * 100)) : 0
const isDefault = (name) => defaultModel.value === name

const load = async () => {
    loading.value = true
    try {
        const {data} = await axios.get(url('index'))
        installed.value = data.installed
        error.value = data.error
        catalog.value = data.catalog
        states.value = data.states
        defaultModel.value = data.default_model
        isLocal.value = data.is_local
    } catch (e) {
        error.value = e.response?.data?.message ?? t('ollama.loadError')
    } finally {
        loading.value = false
    }
}

const poll = async () => {
    const before = states.value
    try {
        states.value = (await axios.get(url('states'))).data.states
    } catch (e) {
        return
    }
    // a download just finished: refresh what is installed
    const finished = Object.keys(states.value).some(m => before[m]?.status === 'pulling' && states.value[m].status !== 'pulling')
    if (finished) await load()
}

watch(anyPulling, (pulling) => {
    clearInterval(timer)
    timer = pulling ? setInterval(poll, 2000) : null
})

watch(show, (open) => {
    if (open && props.provider) {
        actionError.value = null
        customModel.value = ''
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
        actionError.value = e.response?.data?.message ?? t('ollama.actionError')
    }
}

const install = (name) => run(async () => {
    const {data} = await axios.post(url('pull'), {model: name})
    states.value = data.states
    customModel.value = ''
})

const remove = (name) => run(async () => {
    if (!confirm(t('ollama.removeConfirm', {name}))) return
    await axios.delete(url('destroy'), {data: {model: name}})
    await load()
})

const useAsDefault = (name) => run(async () => {
    defaultModel.value = (await axios.post(url('default-model'), {model: name})).data.default_model
})
</script>

<template>
    <teleport to="body">
        <Modal v-model="show" :header="`${t('ollama.title')}${provider ? ' · ' + provider.name : ''}`" closeable close-button size="2xl">
            <div class="space-y-5">
                <div
                    class="flex gap-3 rounded-lg border p-3 text-sm"
                    :class="isLocal
                        ? 'border-emerald-300 bg-emerald-50 text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-200'
                        : 'border-amber-300 bg-amber-50 text-amber-800 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-200'"
                >
                    <font-awesome-icon :icon="isLocal ? 'shield' : 'triangle-exclamation'" class="mt-0.5 shrink-0"/>
                    <span v-text="isLocal ? t('ollama.localNote') : t('ollama.remoteNote')"/>
                </div>

                <div v-if="error" class="rounded-lg border border-rose-300 bg-rose-50 p-3 text-sm text-rose-800 dark:border-rose-700 dark:bg-rose-900/20 dark:text-rose-200">
                    <p class="font-semibold" v-text="error"/>
                    <p class="mt-2" v-text="t('ollama.installHelp')"/>
                    <pre class="mt-1 overflow-x-auto rounded bg-slate-900 p-2 text-xs text-slate-100">curl -fsSL https://ollama.com/install.sh | sh
# Docker: docker compose --profile ai up -d  →  http://ollama:11434</pre>
                </div>

                <p v-if="actionError" class="text-sm text-rose-600" v-text="actionError"/>

                <section v-if="installed !== null">
                    <h4 class="mb-2 font-semibold" v-text="t('ollama.installed')"/>
                    <p v-if="!installed.length" class="text-sm text-slate-400" v-text="t('ollama.noneInstalled')"/>
                    <ul v-else class="divide-y divide-slate-100 rounded-lg border border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                        <li v-for="model in installed" :key="model.name" class="flex flex-wrap items-center justify-between gap-2 p-3 text-sm">
                            <div>
                                <span class="font-medium" v-text="model.name"/>
                                <span class="ml-2 text-slate-400" v-text="[model.parameters, model.quantization, gb(model.size)].filter(Boolean).join(' · ')"/>
                                <span v-if="isDefault(model.name)" class="ml-2 rounded bg-emerald-100 px-2 py-0.5 text-xs text-emerald-700" v-text="t('ollama.default')"/>
                            </div>
                            <div class="flex gap-2">
                                <simple-button v-if="!isDefault(model.name)" color="neutral" size="slim" @click="useAsDefault(model.name)">
                                    <span v-text="t('ollama.useAsDefault')"/>
                                </simple-button>
                                <simple-button color="red" size="slim" @click="remove(model.name)">
                                    <font-awesome-icon icon="trash"/>
                                </simple-button>
                            </div>
                        </li>
                    </ul>
                </section>

                <section>
                    <h4 class="mb-1 font-semibold" v-text="t('ollama.recommended')"/>
                    <p class="mb-2 text-xs text-slate-500" v-text="t('ollama.recommendedHelp')"/>
                    <ul class="divide-y divide-slate-100 rounded-lg border border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                        <li v-for="model in catalog" :key="model.name" class="p-3 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-medium" v-text="model.name"/>
                                    <span class="ml-2 rounded bg-slate-100 px-2 py-0.5 text-xs dark:bg-slate-700" v-text="model.parameters"/>
                                    <span class="ml-2 text-xs text-slate-400" v-text="t('ollama.requirements', {size: model.size_gb, ram: model.ram_gb})"/>
                                </div>
                                <span v-if="installedNames.has(model.name)" class="text-xs text-emerald-600">
                                    <font-awesome-icon icon="check" class="mr-1"/>{{ t('ollama.alreadyInstalled') }}
                                </span>
                                <simple-button
                                    v-else-if="states[model.name]?.status !== 'pulling'"
                                    color="green"
                                    size="slim"
                                    :disabled="installed === null"
                                    @click="install(model.name)"
                                >
                                    <font-awesome-icon icon="download" class="mr-1"/>{{ t('ollama.install') }}
                                </simple-button>
                            </div>
                            <p class="mt-1 text-xs text-slate-500" v-text="model.description"/>
                            <div v-if="states[model.name]?.status === 'pulling'" class="mt-2">
                                <div class="h-2 overflow-hidden rounded bg-slate-200 dark:bg-slate-700">
                                    <div class="h-full bg-emerald-500 transition-all" :style="{width: percent(states[model.name]) + '%'}"/>
                                </div>
                                <p class="mt-1 text-xs text-slate-500" v-text="`${t('ollama.downloading')} ${percent(states[model.name])}%`"/>
                            </div>
                            <p v-else-if="states[model.name]?.status === 'failed'" class="mt-1 text-xs text-rose-600" v-text="states[model.name].message"/>
                        </li>
                    </ul>
                </section>

                <section>
                    <h4 class="mb-1 font-semibold" v-text="t('ollama.custom')"/>
                    <div class="flex gap-2">
                        <text-input v-model="customModel" class="flex-1" :placeholder="t('ollama.customPlaceholder')"/>
                        <simple-button color="green" :disabled="!customModel.trim() || installed === null" @click="install(customModel.trim())">
                            <font-awesome-icon icon="download" class="mr-1"/>{{ t('ollama.install') }}
                        </simple-button>
                    </div>
                    <template v-for="(state, name) in states" :key="name">
                        <div v-if="state.status === 'pulling' && !catalog.some(m => m.name === name)" class="mt-2 text-xs text-slate-500">
                            <span v-text="`${name} — ${t('ollama.downloading')} ${percent(state)}%`"/>
                        </div>
                        <p v-else-if="state.status === 'failed' && !catalog.some(m => m.name === name)" class="mt-2 text-xs text-rose-600" v-text="`${name}: ${state.message}`"/>
                    </template>
                </section>
            </div>
        </Modal>
    </teleport>
</template>

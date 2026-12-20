<script setup>
import {computed, ref, watch} from "vue"
import {router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import axios from "axios"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"

/*
 * Brings an agent in from a JSON file or from one of the ready-made templates. Both go through the same
 * two steps: preview (server checks the content, nothing is written) and import (after the person has seen
 * the content, the warnings and any clash with an agent of the same code).
 */
const {t} = useI18n()

const show = defineModel({type: Boolean, default: false})

const props = defineProps({
    templates: {type: Array, default: () => []},
    aiProviders: {type: Array, default: () => []},
    moduleKeys: {type: Object, default: () => ({})},
    canReplace: {type: Boolean, default: false}
})

const source = ref(null) // {payload} or {template}
const plan = ref(null)
const error = ref(null)
const busy = ref(false)
const mode = ref('create')
const code = ref('')
const providerId = ref('')
const activate = ref(false)

const reset = () => {
    source.value = null
    plan.value = null
    error.value = null
    busy.value = false
    mode.value = 'create'
    code.value = ''
    providerId.value = ''
    activate.value = false
}

watch(show, (open) => {
    if (!open) reset()
})

const messageOf = (e) => {
    const errors = e.response?.data?.errors
    return errors ? Object.values(errors).flat().join(' ') : (e.response?.data?.message ?? t('aiAgent.import.failed'))
}

const preview = async (payload) => {
    busy.value = true
    error.value = null
    try {
        const {data} = await axios.post(route('ai-agent.import.preview'), payload)
        source.value = payload
        plan.value = data
        mode.value = 'create'
        code.value = data.suggested_code
    } catch (e) {
        plan.value = null
        error.value = messageOf(e)
    } finally {
        busy.value = false
    }
}

const onFile = (event) => {
    const file = event.target.files?.[0]
    event.target.value = ''
    if (!file) return
    if (file.size > 1024 * 1024) {
        error.value = t('aiAgent.import.tooLarge')
        return
    }
    const reader = new FileReader()
    reader.onload = () => preview({payload: String(reader.result)})
    reader.readAsText(file)
}

const providerOptions = computed(() => [
    {id: '', label: t('aiAgent.import.keepProvider')},
    ...props.aiProviders
        .filter(p => !plan.value?.agent.local_only || p.is_local)
        .map(p => ({id: p.id, label: p.is_local ? `${p.name} (${t('aiAgent.localSuffix')})` : p.name}))
])

const submit = () => {
    busy.value = true
    router.post(route('ai-agent.import'), {
        ...source.value,
        mode: mode.value,
        code: mode.value === 'create' ? code.value : null,
        ai_provider_id: providerId.value || null,
        activate: activate.value
    }, {
        preserveScroll: true,
        onSuccess: () => {
            show.value = false
        },
        onError: (errors) => {
            error.value = Object.values(errors).join(' ')
        },
        onFinish: () => {
            busy.value = false
        }
    })
}

const moduleLabel = (key) => props.moduleKeys[key] ?? t('aiAgent.moduleKeyGeneral')
</script>

<template>
    <Modal v-model="show" :header="t('aiAgent.import.title')" closeable close-button size="2xl">
        <p v-if="error" class="mb-3 rounded-md bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-900/30 dark:text-rose-200" v-text="error"/>

        <template v-if="!plan">
            <p class="mb-3 text-sm text-slate-500 dark:text-slate-400" v-text="t('aiAgent.import.help')"/>
            <label class="mb-5 flex cursor-pointer items-center justify-center gap-2 rounded-lg border-2 border-dashed border-slate-300 p-5 text-sm text-slate-600 hover:border-purple-400 dark:border-slate-600 dark:text-slate-300">
                <font-awesome-icon icon="file-import"/>
                <span v-text="t('aiAgent.import.chooseFile')"/>
                <input type="file" accept=".json,application/json" class="hidden" :disabled="busy" @change="onFile">
            </label>

            <h4 class="mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200" v-text="t('aiAgent.import.templates')"/>
            <ul class="space-y-2">
                <li v-for="template in templates" :key="template.code"
                    class="flex items-center justify-between gap-4 rounded-md border border-slate-200 p-3 dark:border-slate-700">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-slate-700 dark:text-slate-200" v-text="template.name"/>
                        <p class="text-xs text-slate-500 dark:text-slate-400" v-text="moduleLabel(template.module_key)"/>
                    </div>
                    <simple-button color="neutral" size="slim" :loading="busy" @click="preview({template: template.code})">
                        <span v-text="t('aiAgent.import.preview')"/>
                    </simple-button>
                </li>
            </ul>
        </template>

        <template v-else>
            <div class="rounded-lg border border-slate-200 p-4 dark:border-slate-700">
                <p class="font-semibold text-slate-800 dark:text-slate-100" v-text="plan.agent.name"/>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                    <code v-text="plan.agent.code"/> · <span v-text="moduleLabel(plan.agent.module_key)"/>
                    · <span v-text="t('aiAgent.import.contextCount', {count: plan.contexts.length})"/>
                </p>
                <p v-if="plan.agent.description" class="mt-2 text-sm text-slate-600 dark:text-slate-300" v-text="plan.agent.description"/>
                <pre class="mt-3 max-h-48 overflow-auto whitespace-pre-wrap rounded-md bg-slate-50 p-3 text-xs text-slate-700 dark:bg-slate-900 dark:text-slate-300" v-text="plan.agent.system_instructions"/>
                <p v-if="plan.agent.local_only || plan.agent.mask_personal_data" class="mt-2 text-xs text-emerald-700 dark:text-emerald-400">
                    <font-awesome-icon icon="shield"/>
                    <span v-if="plan.agent.local_only" v-text="' ' + t('aiAgent.import.localOnly')"/>
                    <span v-if="plan.agent.mask_personal_data" v-text="' ' + t('aiAgent.import.masks')"/>
                </p>
            </div>

            <ul v-if="plan.warnings.length" class="mt-3 list-disc space-y-1 rounded-md bg-amber-50 p-3 pl-7 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-200">
                <li v-for="(warning, i) in plan.warnings" :key="i" v-text="warning"/>
            </ul>

            <div v-if="plan.conflict" class="mt-4 rounded-md border border-amber-300 p-3 text-sm dark:border-amber-700">
                <p class="mb-2 text-amber-800 dark:text-amber-200" v-text="t('aiAgent.import.conflict', {name: plan.agent.code})"/>
                <label class="mb-1 flex items-center gap-2">
                    <input v-model="mode" type="radio" value="create">
                    <span v-text="t('aiAgent.import.asNew')"/>
                </label>
                <label v-if="canReplace && !plan.conflict.protected" class="flex items-center gap-2">
                    <input v-model="mode" type="radio" value="replace">
                    <span v-text="t('aiAgent.import.replace')"/>
                </label>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div v-if="mode === 'create'">
                    <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-200" v-text="t('aiAgent.code')"/>
                    <text-input v-model="code"/>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-200" v-text="t('aiAgent.provider')"/>
                    <select-input v-model="providerId" :options="providerOptions"/>
                </div>
            </div>
            <label v-if="mode === 'create'" class="mt-3 flex items-center gap-3 text-sm">
                <switch-input v-model="activate"/>
                <span v-text="t('aiAgent.import.activate')"/>
            </label>
            <p v-if="mode === 'replace'" class="mt-3 text-xs text-slate-500" v-text="t('aiAgent.import.replaceHelp')"/>

            <div class="mt-5 flex justify-end gap-2">
                <simple-button color="neutral" @click="reset"><span v-text="t('aiAgent.import.back')"/></simple-button>
                <simple-button color="green" :loading="busy" @click="submit">
                    <font-awesome-icon icon="file-import" class="mr-2"/>
                    <span v-text="t('aiAgent.import.action')"/>
                </simple-button>
            </div>
        </template>
    </Modal>
</template>

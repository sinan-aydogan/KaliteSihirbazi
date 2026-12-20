<script setup>
import {computed, ref, watch} from "vue"
import {useForm, router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import SettingLayout from "@/Layouts/SettingLayout.vue"
import useSettingMenu from "@/Sources/settingMenu.js"

/*Components*/
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Table from "@/Components/Table/Table.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"
import AiAgentCard from "./Components/AiAgentCard.vue"
import AgentImportModal from "./Components/AgentImportModal.vue"
import AgentSchemaEditor from "./Components/AgentSchemaEditor.vue"

const {t} = useI18n()
const {links} = useSettingMenu()

const props = defineProps({
    tableData: {
        type: Object,
        default: () => ({})
    },
    aiProviders: {
        type: Array,
        default: () => []
    },
    roles: {
        type: Array,
        default: () => []
    },
    moduleKeys: {
        type: Object,
        default: () => ({})
    },
    defaultAgents: {
        type: Array,
        default: () => []
    },
    toolCatalog: {
        type: Array,
        default: () => []
    },
    canReplace: {
        type: Boolean,
        default: false
    },
    // every agent, for the card view
    agents: {
        type: Array,
        default: () => []
    }
})

/* Cards or table: the choice is remembered in this browser */
const view = ref(localStorage.getItem('aiAgent.view') === 'table' ? 'table' : 'cards')
watch(view, (value) => localStorage.setItem('aiAgent.view', value))

const search = ref('')
const providerOf = (agent) => props.aiProviders.find(p => p.id === agent.ai_provider_id) ?? null
const moduleLabelOf = (agent) => props.moduleKeys[agent.module_key] ?? null
const filteredAgents = computed(() => {
    const needle = search.value.trim().toLocaleLowerCase('tr-TR')
    if (!needle) return props.agents

    return props.agents.filter(agent => [agent.name, agent.code, agent.description, moduleLabelOf(agent), providerOf(agent)?.name, agent.model]
        .some(value => value && String(value).toLocaleLowerCase('tr-TR').includes(needle)))
})

const confirmDelete = (agent) => {
    if (confirm(t('message.question.deleteConfirm'))) handleDelete(agent.id)
}

const moduleKeyOptions = [
    {id: '', label: t('aiAgent.moduleKeyGeneral')},
    ...Object.entries(props.moduleKeys).map(([id, label]) => ({id, label})),
]

const headers = [
    {id: 'name', label: t('aiAgent.name')},
    {id: 'code', label: t('aiAgent.code')},
    {id: 'module_key', label: t('aiAgent.moduleKey'), value: (row) => props.moduleKeys[row.module_key] ?? row.module_key ?? '-'},
    {id: 'provider', label: t('aiAgent.provider'), value: (row) => row.provider?.name ?? '-'},
    {id: 'is_active', label: t('aiAgent.isActive'), value: (row) => row.is_active ? '✔' : '-'},
    {id: 'is_protected', label: t('aiAgent.protected'), value: (row) => row.is_protected ? '✔' : '-'},
]

const showModal = ref(false)
const formType = ref('create')
const form = useForm({
    id: null,
    code: '',
    name: '',
    description: '',
    ai_provider_id: null,
    model: '',
    system_instructions: '',
    temperature: null,
    top_p: null,
    max_tokens: null,
    fallbacks: [],
    mask_personal_data: false,
    mask_rules: [],
    local_only: false,
    allowed_roles: [],
    output_schema: [],
    tools: [],
    module_key: '',
    is_active: true,
    is_default: false,
})

/* The built-in local service lists the models downloaded on this server: pick one instead of typing a name */
const selectedProvider = computed(() => props.aiProviders.find(p => p.id === form.ai_provider_id))
// the embedding agent runs the built-in engine's embedding models, not its chat models
const isEmbeddingAgent = computed(() => form.module_key === 'embedding')
const localModels = computed(() => isEmbeddingAgent.value ? (selectedProvider.value?.local_embedding_models ?? null) : (selectedProvider.value?.local_models ?? null))
const localModelOptions = computed(() => [
    {id: '', label: isEmbeddingAgent.value ? t('aiAgent.embedding.defaultModel') : t('aiAgent.modelServiceDefault', {model: selectedProvider.value?.default_model || '-'})},
    ...(localModels.value ?? []).map(m => ({id: m, label: m})),
])
watch(localModels, (models) => {
    if (models && form.model && !models.includes(form.model)) form.model = ''
})

/* KVKK: a module that hands candidate data to the agent should run on a local (in-house) model */
const providerOptions = computed(() => props.aiProviders.filter(p => !form.local_only || p.is_local).map(p => ({id: p.id, label: p.is_local ? `${p.name} (${t('aiAgent.localSuffix')})` : p.name})))
const kvkkNotice = computed(() => {
    if (form.module_key !== 'job_application') return null
    const provider = props.aiProviders.find(p => p.id === form.ai_provider_id)
    if (!provider) return {type: 'warning', text: t('aiAgent.kvkkNoProvider')}
    return provider.is_local ? {type: 'info', text: t('aiAgent.kvkkLocal')} : {type: 'warning', text: t('aiAgent.kvkkRemote')}
})

/* Backup services: tried in this order when the agent's own service cannot answer */
const maxFallbacks = 3
const personalData = computed(() => form.module_key === 'job_application')
const fallbackProviderOptions = (index) => props.aiProviders
    .filter(p => p.id !== form.ai_provider_id)
    .filter(p => !personalData.value || p.is_local)
    .filter(p => !form.local_only || p.is_local)
    .filter(p => p.id === form.fallbacks[index]?.ai_provider_id || !form.fallbacks.some(entry => entry.ai_provider_id === p.id))
    .map(p => ({id: p.id, label: p.is_local ? `${p.name} (${t('aiAgent.localSuffix')})` : p.name}))
/* Privacy: masking rules and the "local only" lock */
const maskRuleKeys = ['email', 'link', 'national_id', 'phone', 'iban', 'birth']
const masksAlways = computed(() => personalData.value)
const toggleTool = (key) => {
    form.tools = form.tools.includes(key) ? form.tools.filter(k => k !== key) : [...form.tools, key]
}
const toggleRole = (id) => {
    form.allowed_roles = form.allowed_roles.includes(id) ? form.allowed_roles.filter(r => r !== id) : [...form.allowed_roles, id]
}
const toggleRule = (key) => {
    form.mask_rules = form.mask_rules.includes(key) ? form.mask_rules.filter(k => k !== key) : [...form.mask_rules, key]
}
const addFallback = () => form.fallbacks.push({ai_provider_id: null, model: ''})
const removeFallback = (index) => form.fallbacks.splice(index, 1)

const openCreate = () => {
    form.reset()
    formType.value = 'create'
    showModal.value = true
}

const getRowInfo = (row) => {
    form.id = row.id
    form.code = row.code
    form.name = row.name
    form.description = row.description
    form.ai_provider_id = row.ai_provider_id
    form.model = row.model
    form.system_instructions = row.system_instructions
    form.temperature = row.temperature
    form.top_p = row.top_p
    form.max_tokens = row.max_tokens
    form.fallbacks = (row.fallbacks ?? []).map(entry => ({ai_provider_id: entry.ai_provider_id, model: entry.model ?? ''}))
    form.mask_personal_data = !!row.mask_personal_data
    form.mask_rules = row.mask_rules ?? []
    form.local_only = !!row.local_only
    form.allowed_roles = row.allowed_roles ?? []
    form.tools = row.tools ?? []
    form.output_schema = (row.output_schema ?? []).map(field => ({...field, description: field.description ?? '', optionsText: (field.options ?? []).join('\n')}))
    form.module_key = row.module_key ?? ''
    form.is_active = row.is_active
    form.is_default = row.is_default
    formType.value = 'update'
    showModal.value = true
}

/* the schema rows keep the allowed values as text while being edited; the server gets them as a list (none = free text) */
const schemaForServer = (rows) => rows.length ? rows.map(field => ({
    key: field.key,
    label: field.label,
    type: field.type,
    required: !!field.required,
    description: field.description || null,
    options: field.type === 'enum' ? (field.optionsText ?? '').split('\n').map(line => line.trim()).filter(Boolean) : [],
})) : null

const handleSubmit = () => {
    form.transform(data => ({...data, output_schema: schemaForServer(data.output_schema)}))
    const options = {
        onSuccess: () => {
            form.reset()
            showModal.value = false
        }
    }

    if (formType.value === 'create') {
        form.post(route('ai-agent.store'), options)
    } else {
        form.put(route('ai-agent.update', form.id), options)
    }
}

const handleDelete = (id) => {
    router.delete(route('ai-agent.destroy', id), {preserveState: true})
}

const generateCode = () => {
    form.code = crypto.randomUUID()
}

const showRestoreModal = ref(false)
const showImportModal = ref(false)
const exportAgent = (agent) => {
    window.location.href = route('ai-agent.export', agent.id)
}
const restoringCode = ref(null)

const restoreDefault = (code) => {
    restoringCode.value = code
    router.post(route('ai-agent.restore-defaults'), {code}, {
        preserveState: true,
        onFinish: () => {
            restoringCode.value = null
            showRestoreModal.value = false
        }
    })
}
</script>

<template>
    <setting-layout :title="t('settingMenu.aiAgents')" :links="links">
        <div class="mb-3 flex flex-wrap items-center gap-3">
            <div v-if="view === 'cards'" class="relative min-w-[16rem] flex-1">
                <font-awesome-icon icon="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"/>
                <input v-model="search" type="search" :placeholder="t('aiAgent.searchPlaceholder')"
                       class="w-full rounded-md border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm focus:border-purple-400 focus:outline-none focus:ring-1 focus:ring-purple-400 dark:border-slate-600 dark:bg-slate-800">
            </div>
            <div class="ml-auto flex items-center gap-2">
                <template v-if="view === 'cards'">
                    <simple-button color="neutral" @click="showImportModal = true">
                        <font-awesome-icon icon="file-import" class="mr-2"/>
                        <span v-text="t('aiAgent.import.button')"/>
                    </simple-button>
                    <simple-button color="neutral" @click="showRestoreModal = true">
                        <font-awesome-icon icon="rotate-left" class="mr-2"/>
                        <span v-text="t('aiAgent.restoreDefaults')"/>
                    </simple-button>
                    <simple-button color="green" @click="openCreate">
                        <font-awesome-icon icon="plus" class="mr-2"/>
                        <span v-text="t('action.addNew')"/>
                    </simple-button>
                </template>
                <div class="inline-flex overflow-hidden rounded-md border border-slate-300 dark:border-slate-600" role="group">
                    <button type="button" class="px-3 py-2 text-sm" :class="view === 'cards' ? 'bg-purple-600 text-white' : 'bg-white text-slate-500 hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700'"
                            :title="t('aiAgent.viewCards')" :aria-pressed="view === 'cards'" @click="view = 'cards'">
                        <font-awesome-icon icon="table-cells-large"/>
                    </button>
                    <button type="button" class="px-3 py-2 text-sm" :class="view === 'table' ? 'bg-purple-600 text-white' : 'bg-white text-slate-500 hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700'"
                            :title="t('aiAgent.viewTable')" :aria-pressed="view === 'table'" @click="view = 'table'">
                        <font-awesome-icon icon="list"/>
                    </button>
                </div>
            </div>
        </div>

        <template v-if="view === 'cards'">
            <p v-if="!filteredAgents.length" class="rounded-lg bg-slate-50 p-6 text-center text-sm text-slate-500 dark:bg-slate-800" v-text="t('aiAgent.noMatches')"/>
            <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                <ai-agent-card
                    v-for="agent in filteredAgents"
                    :key="agent.id"
                    :agent="agent"
                    :module-label="moduleLabelOf(agent)"
                    :provider="providerOf(agent)"
                    @view="router.visit(route('ai-agent.show', $event.id))"
                    @edit="getRowInfo"
                    @export="exportAgent"
                    @delete="confirmDelete"
                />
            </div>
        </template>

        <Table
            v-else
            :data="tableData"
            :headers="headers"
            edit-action
            delete-action
            :delete-action-visible="(row) => !row.is_protected"
            @edit="getRowInfo"
            @delete="handleDelete($event.id)"
            :custom-actions="[{
                action: (row) => router.visit(route('ai-agent.show', row.id)),
                color: 'blue',
                icon: 'eye',
                label: t('action.view'),
            }, {
                action: exportAgent,
                color: 'neutral',
                icon: 'file-arrow-down',
                label: t('aiAgent.import.export'),
            }]"
        >
            <template #actionArea>
                <simple-button color="neutral" @click="showImportModal = true">
                    <font-awesome-icon icon="file-import" class="mr-2"/>
                    <span v-text="t('aiAgent.import.button')"/>
                </simple-button>
                <simple-button color="neutral" @click="showRestoreModal = true">
                    <font-awesome-icon icon="rotate-left" class="mr-2"/>
                    <span v-text="t('aiAgent.restoreDefaults')"/>
                </simple-button>
                <simple-button color="green" @click="openCreate">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="t('action.addNew')"/>
                </simple-button>
            </template>
        </Table>

        <teleport to="body">
            <Modal
                v-model="showModal"
                :header="formType === 'create' ? t('aiAgent.createTitle') : t('aiAgent.editTitle')"
                closeable
                close-button
                size="2xl"
            >
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-6" labelFor="code" :label="t('aiAgent.code')">
                            <div class="flex gap-2">
                                <text-input v-model="form.code" class="flex-1"/>
                                <simple-button type="button" color="neutral" @click="generateCode">
                                    <span v-text="t('aiAgent.generateCode')"/>
                                </simple-button>
                            </div>
                        </input-group>
                        <input-group class="col-span-6" labelFor="name" :label="t('aiAgent.name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" :label="t('aiAgent.description')">
                            <text-input v-model="form.description"/>
                        </input-group>
                        <p v-if="isEmbeddingAgent" class="col-span-12 rounded-lg border border-sky-200 bg-sky-50/60 p-3 text-xs text-slate-600 dark:border-sky-900/50 dark:bg-sky-900/10 dark:text-slate-300" v-text="t('aiAgent.embedding.formHelp')"/>
                        <input-group class="col-span-6" labelFor="ai_provider_id" :label="t('aiAgent.provider')">
                            <select-input
                                v-model="form.ai_provider_id"
                                :options="providerOptions"
                            />
                        </input-group>
                        <input-group class="col-span-6" labelFor="model" :label="t('aiAgent.model')">
                            <template v-if="localModels !== null">
                                <select-input :model-value="form.model ?? ''" :options="localModelOptions" @update:model-value="form.model = $event"/>
                                <p v-if="!localModels.length" class="mt-1 text-xs text-amber-600" v-text="t('aiAgent.noLocalModels')"/>
                                <p v-else class="mt-1 text-xs text-slate-500" v-text="t('aiAgent.localModelsHelp')"/>
                            </template>
                            <text-input v-else v-model="form.model"/>
                        </input-group>
                        <div class="col-span-12">
                            <div class="mb-1 flex items-center justify-between">
                                <span class="inline-flex items-center gap-1 text-sm text-slate-600 dark:text-slate-300">
                                    {{ t('aiAgent.fallbacks') }}
                                    <field-info-button :title="t('aiAgent.fallbacks')" :text="personalData ? t('aiAgent.fallbacksHelpLocal') : t('aiAgent.fallbacksHelp')"/>
                                </span>
                                <simple-button v-if="form.fallbacks.length < maxFallbacks" type="button" color="neutral" size="sm" @click="addFallback">
                                    <font-awesome-icon icon="plus" class="mr-1"/>
                                    <span v-text="t('aiAgent.addFallback')"/>
                                </simple-button>
                            </div>
                            <p v-if="!form.fallbacks.length" class="text-xs text-slate-400" v-text="t('aiAgent.noFallbacks')"/>
                            <div v-for="(entry, index) in form.fallbacks" :key="index" class="mb-2 grid grid-cols-12 items-start gap-2">
                                <span class="col-span-1 pt-2 text-center text-sm text-slate-400" v-text="`${index + 1}.`"/>
                                <div class="col-span-5">
                                    <select-input v-model="entry.ai_provider_id" :options="fallbackProviderOptions(index)"/>
                                </div>
                                <div class="col-span-5">
                                    <text-input v-model="entry.model" :placeholder="t('aiAgent.fallbackModelPlaceholder')"/>
                                </div>
                                <button type="button" class="col-span-1 pt-2 text-slate-400 hover:text-rose-600" :title="t('action.delete')" @click="removeFallback(index)">
                                    <font-awesome-icon icon="trash"/>
                                </button>
                            </div>
                            <p v-if="form.errors.fallbacks" class="text-xs text-rose-600" v-text="form.errors.fallbacks"/>
                        </div>
                        <input-group class="col-span-12" labelFor="system_instructions" :label="t('aiAgent.systemInstructions')">
                            <text-area-input v-model="form.system_instructions" rows="6"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="module_key" :label="t('aiAgent.moduleKey')">
                            <select-input v-model="form.module_key" :options="moduleKeyOptions"/>
                        </input-group>
                        <div class="col-span-12 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <p class="mb-2 inline-flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                                <font-awesome-icon icon="shield" class="text-emerald-600"/>
                                <span v-text="t('aiAgent.privacy')"/>
                            </p>
                            <label class="flex items-start gap-2 text-sm">
                                <switch-input v-if="!masksAlways" v-model="form.mask_personal_data"/>
                                <font-awesome-icon v-else icon="check" class="mt-1 w-12 text-emerald-600"/>
                                <span>
                                    {{ t('aiAgent.maskPersonalData') }}
                                    <span class="block text-xs text-slate-500" v-text="masksAlways ? t('aiAgent.maskAlways') : t('aiAgent.maskHelp')"/>
                                </span>
                            </label>
                            <div v-if="masksAlways || form.mask_personal_data" class="mt-2 flex flex-wrap gap-x-4 gap-y-1 pl-12">
                                <label v-for="key in maskRuleKeys" :key="key" class="flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-300">
                                    <input type="checkbox" class="rounded" :checked="!form.mask_rules.length || form.mask_rules.includes(key)" @change="() => { if (!form.mask_rules.length) form.mask_rules = maskRuleKeys.filter(k => k !== key); else toggleRule(key) }"/>
                                    <span v-text="t(`aiAgent.maskRules.${key}`)"/>
                                </label>
                            </div>
                            <label class="mt-3 flex items-start gap-2 text-sm">
                                <switch-input v-model="form.local_only"/>
                                <span>
                                    {{ t('aiAgent.localOnly') }}
                                    <span class="block text-xs text-slate-500" v-text="t('aiAgent.localOnlyHelp')"/>
                                </span>
                            </label>
                            <p v-if="form.errors.local_only" class="mt-1 text-xs text-rose-600" v-text="form.errors.local_only"/>
                        </div>
                        <div class="col-span-12 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <p class="mb-1 inline-flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                                <font-awesome-icon icon="user-lock" class="text-slate-400"/>
                                <span v-text="t('aiAgent.allowedRoles')"/>
                            </p>
                            <p class="mb-2 text-xs text-slate-500" v-text="t('aiAgent.allowedRolesHelp')"/>
                            <div class="flex flex-wrap gap-x-4 gap-y-1">
                                <label v-for="role in roles" :key="role.id" class="flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-300">
                                    <input type="checkbox" class="rounded" :checked="form.allowed_roles.includes(role.id)" @change="toggleRole(role.id)"/>
                                    <span v-text="role.name"/>
                                </label>
                            </div>
                        </div>
                        <agent-schema-editor v-model="form.output_schema" :errors="form.errors" class="col-span-12"/>
                        <div v-if="!personalData" class="col-span-12 rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                            <p class="mb-1 inline-flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                                <font-awesome-icon icon="magnifying-glass" class="text-slate-400"/>
                                <span v-text="t('aiAgent.tools.title')"/>
                            </p>
                            <p class="mb-2 text-xs text-slate-500" v-text="t('aiAgent.tools.help')"/>
                            <label v-for="tool in toolCatalog" :key="tool.key" class="mb-1 flex items-start gap-2 text-sm text-slate-600 dark:text-slate-300">
                                <input type="checkbox" class="mt-1 rounded" :checked="form.tools.includes(tool.key)" @change="toggleTool(tool.key)"/>
                                <span>
                                    <span class="font-medium" v-text="tool.label"/>
                                    <span class="block text-xs text-slate-500" v-text="tool.description"/>
                                </span>
                            </label>
                            <p v-if="form.tools.length && selectedProvider?.is_local" class="mt-2 text-xs text-amber-700" v-text="t('aiAgent.tools.localWarning')"/>
                        </div>
                        <div
                            v-if="kvkkNotice"
                            class="col-span-12 flex gap-3 rounded-lg border p-3 text-sm"
                            :class="kvkkNotice.type === 'warning'
                                ? 'border-amber-300 bg-amber-50 text-amber-800 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-200'
                                : 'border-emerald-300 bg-emerald-50 text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-200'"
                        >
                            <font-awesome-icon :icon="kvkkNotice.type === 'warning' ? 'triangle-exclamation' : 'shield'" class="mt-0.5 shrink-0"/>
                            <div>
                                <p class="font-semibold" v-text="t('aiAgent.kvkkTitle')"/>
                                <p v-text="kvkkNotice.text"/>
                            </div>
                        </div>
                        <input-group class="col-span-4" labelFor="temperature">
                            <template #label>
                                <span class="inline-flex items-center gap-1">
                                    {{ t('aiAgent.temperature') }}
                                    <field-info-button :title="t('aiAgent.temperature')" :text="t('aiAgent.temperatureHelp')"/>
                                </span>
                            </template>
                            <text-input input-type="number" step="0.1" min="0" max="2" v-model="form.temperature"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="top_p">
                            <template #label>
                                <span class="inline-flex items-center gap-1">
                                    {{ t('aiAgent.topP') }}
                                    <field-info-button :title="t('aiAgent.topP')" :text="t('aiAgent.topPHelp')"/>
                                </span>
                            </template>
                            <text-input input-type="number" step="0.05" min="0" max="1" v-model="form.top_p"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="max_tokens">
                            <template #label>
                                <span class="inline-flex items-center gap-1">
                                    {{ t('aiAgent.maxTokens') }}
                                    <field-info-button :title="t('aiAgent.maxTokens')" :text="t('aiAgent.maxTokensHelp')"/>
                                </span>
                            </template>
                            <text-input input-type="number" v-model="form.max_tokens"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="is_active" :label="t('aiAgent.isActive')">
                            <switch-input v-model="form.is_active"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="is_default" :label="t('aiAgent.isDefault')">
                            <switch-input v-model="form.is_default"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(`action.${formType === 'create' ? 'create' : 'update'}`)" color="green" @click="handleSubmit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>

        <agent-import-modal
            v-model="showImportModal"
            :templates="defaultAgents.filter(agent => agent.module_key !== 'embedding')"
            :ai-providers="aiProviders"
            :module-keys="moduleKeys"
            :can-replace="canReplace"
        />

        <teleport to="body">
            <Modal
                v-model="showRestoreModal"
                :header="t('aiAgent.restoreDefaultsTitle')"
                closeable
                close-button
            >
                <p class="mb-4 text-sm text-slate-500 dark:text-slate-400" v-text="t('aiAgent.restoreDefaultsHelp')"/>
                <ul class="space-y-2">
                    <li
                        v-for="agent in defaultAgents"
                        :key="agent.code"
                        class="flex items-center justify-between gap-4 rounded-md border border-slate-200 p-3 dark:border-slate-700"
                    >
                        <div>
                            <p class="font-medium text-slate-700 dark:text-slate-200" v-text="agent.name"/>
                            <p class="text-xs text-slate-500 dark:text-slate-400" v-text="moduleKeys[agent.module_key] ?? t('aiAgent.moduleKeyGeneral')"/>
                        </div>
                        <simple-button
                            color="neutral"
                            size="slim"
                            :loading="restoringCode === agent.code"
                            @click="restoreDefault(agent.code)"
                        >
                            <span v-text="t('aiAgent.restoreAction')"/>
                        </simple-button>
                    </li>
                </ul>
            </Modal>
        </teleport>
    </setting-layout>
</template>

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
    moduleKeys: {
        type: Object,
        default: () => ({})
    },
    defaultAgents: {
        type: Array,
        default: () => []
    }
})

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
    module_key: '',
    is_active: true,
    is_default: false,
})

/* The built-in local service lists the models downloaded on this server: pick one instead of typing a name */
const selectedProvider = computed(() => props.aiProviders.find(p => p.id === form.ai_provider_id))
const localModels = computed(() => selectedProvider.value?.local_models ?? null)
const localModelOptions = computed(() => [
    {id: '', label: t('aiAgent.modelServiceDefault', {model: selectedProvider.value?.default_model || '-'})},
    ...(localModels.value ?? []).map(m => ({id: m, label: m})),
])
watch(localModels, (models) => {
    if (models && form.model && !models.includes(form.model)) form.model = ''
})

/* KVKK: a module that hands candidate data to the agent should run on a local (in-house) model */
const providerOptions = computed(() => props.aiProviders.map(p => ({id: p.id, label: p.is_local ? `${p.name} (${t('aiAgent.localSuffix')})` : p.name})))
const kvkkNotice = computed(() => {
    if (form.module_key !== 'job_application') return null
    const provider = props.aiProviders.find(p => p.id === form.ai_provider_id)
    if (!provider) return {type: 'warning', text: t('aiAgent.kvkkNoProvider')}
    return provider.is_local ? {type: 'info', text: t('aiAgent.kvkkLocal')} : {type: 'warning', text: t('aiAgent.kvkkRemote')}
})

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
    form.module_key = row.module_key ?? ''
    form.is_active = row.is_active
    form.is_default = row.is_default
    formType.value = 'update'
    showModal.value = true
}

const handleSubmit = () => {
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
        <Table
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
            }]"
        >
            <template #actionArea>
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
                        <input-group class="col-span-12" labelFor="system_instructions" :label="t('aiAgent.systemInstructions')">
                            <text-area-input v-model="form.system_instructions" rows="6"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="module_key" :label="t('aiAgent.moduleKey')">
                            <select-input v-model="form.module_key" :options="moduleKeyOptions"/>
                        </input-group>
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

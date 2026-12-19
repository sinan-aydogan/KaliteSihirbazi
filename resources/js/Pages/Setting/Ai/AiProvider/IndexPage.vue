<script setup>
import {computed, ref, watch} from "vue"
import {useForm, router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import axios from "axios"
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
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import LocalModelManager from "./Components/LocalModelManager.vue"

const {t} = useI18n()
const {links} = useSettingMenu()

const props = defineProps({
    tableData: {
        type: Object,
        default: () => ({})
    },
    drivers: {
        type: Array,
        default: () => []
    }
})

const headers = [
    {id: 'name', label: t('aiProvider.name')},
    {id: 'driver', label: t('aiProvider.driver')},
    {id: 'is_local', label: t('aiProvider.isLocal'), value: (row) => row.is_local ? '✔' : '-'},
    {id: 'agents_count', label: t('aiProvider.agentsCount')},
    {id: 'is_active', label: t('aiProvider.isActive'), value: (row) => row.is_active ? '✔' : '-'},
    {id: 'is_default', label: t('aiProvider.isDefault'), value: (row) => row.is_default ? '✔' : '-'},
]

/* The built-in local service gets a "manage local models" dialog (list / install 3B-7B-8B / remove) */
const showModels = ref(false)
const modelsProvider = ref(null)
const customActions = [{
    action: (row) => { modelsProvider.value = row; showModels.value = true },
    visible: (row) => row.driver === 'local',
    color: 'blue',
    icon: 'microchip',
    label: t('localModel.title'),
}]

const showModal = ref(false)
const formType = ref('create')
const form = useForm({
    id: null,
    name: '',
    driver: '',
    api_schema: '',
    api_key: '',
    base_url: '',
    default_model: '',
    is_active: true,
    is_default: false,
})

// Ollama and LM Studio (the two most common local servers) share the same host/model-query form
const localDrivers = ['local', 'ollama', 'openai-compatible']
const isLocalDriver = computed(() => localDrivers.includes(form.driver))
// The built-in "Yerel" service runs the models on this server: no address, key or API shape to enter
const isBuiltIn = computed(() => form.driver === 'local')
const driverOptions = computed(() => [...props.drivers].sort((a, b) => (a === 'local' ? -1 : b === 'local' ? 1 : 0))
    .map(d => ({id: d, label: d === 'local' ? t('aiProvider.driverLocal') : d})))
// Only "ollama" gets the manual override: "openai-compatible" is already an explicit schema choice
const showApiSchema = computed(() => form.driver === 'ollama')
const apiSchemaOptions = computed(() => [
    {id: '', label: t('aiProvider.apiSchemaAuto')},
    {id: 'ollama', label: t('aiProvider.apiSchemaOllama')},
    {id: 'openai-compatible', label: t('aiProvider.apiSchemaOpenAiCompatible')},
])

const modelOptions = ref([])
const queryingModels = ref(false)
const queryError = ref('')
watch(() => form.driver, () => { modelOptions.value = []; queryError.value = ''; if (!showApiSchema.value) form.api_schema = ''; if (isBuiltIn.value) { form.base_url = ''; form.api_key = '' } })

const queryModels = () => {
    queryError.value = ''
    queryingModels.value = true
    axios.post(route('ai-provider.query-models'), {driver: form.driver, base_url: isBuiltIn.value ? undefined : form.base_url, api_key: form.api_key || undefined, api_schema: form.api_schema || undefined})
        .then(res => {
            modelOptions.value = res.data.models.map(m => ({id: m, label: m}))
            // The host answered on another API than the chosen driver (LM Studio entered as "Ollama"):
            // remember it, otherwise chat requests go to /api/chat and the server rejects them.
            if (showApiSchema.value && res.data.schema === 'openai-compatible') form.api_schema = 'openai-compatible'
        })
        .catch(err => { queryError.value = err.response?.data?.message || t('aiProvider.queryModelsError') })
        .finally(() => { queryingModels.value = false })
}

const openCreate = () => {
    form.reset()
    modelOptions.value = []
    queryError.value = ''
    formType.value = 'create'
    showModal.value = true
}

const getRowInfo = (row) => {
    form.id = row.id
    form.name = row.name
    form.driver = row.driver
    form.api_schema = row.api_schema || ''
    form.api_key = ''
    form.base_url = row.base_url
    form.default_model = row.default_model
    form.is_active = row.is_active
    form.is_default = row.is_default
    modelOptions.value = []
    queryError.value = ''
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
        form.post(route('ai-provider.store'), options)
    } else {
        form.put(route('ai-provider.update', form.id), options)
    }
}

const handleDelete = (id) => {
    router.delete(route('ai-provider.destroy', id), {preserveState: true})
}
</script>

<template>
    <setting-layout :title="t('settingMenu.aiServices')" :links="links">
        <Table
            :data="tableData"
            :headers="headers"
            edit-action
            delete-action
            :custom-actions="customActions"
            @edit="getRowInfo"
            @delete="handleDelete($event.id)"
        >
            <template #actionArea>
                <simple-button color="green" @click="openCreate">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="t('action.addNew')"/>
                </simple-button>
            </template>
        </Table>

        <local-model-manager v-model="showModels" :provider="modelsProvider"/>

        <teleport to="body">
            <Modal
                v-model="showModal"
                :header="formType === 'create' ? t('aiProvider.createTitle') : t('aiProvider.editTitle')"
                closeable
                close-button
            >
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="name" :label="t('aiProvider.name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="driver" :label="t('aiProvider.driver')">
                            <select-input
                                v-model="form.driver"
                                :options="driverOptions"
                            />
                        </input-group>
                        <p v-if="isBuiltIn" class="col-span-12 rounded-lg bg-sky-50 p-3 text-sm text-sky-800 dark:bg-sky-900/20 dark:text-sky-200" v-text="t('aiProvider.driverLocalHelp')"/>
                        <input-group v-if="!isBuiltIn" class="col-span-6" labelFor="api_key" :label="t('aiProvider.apiKey')">
                            <text-input v-model="form.api_key" :placeholder="t('aiProvider.apiKeyPlaceholder')" type="password"/>
                        </input-group>
                        <input-group v-if="!isBuiltIn" class="col-span-12" labelFor="base_url" :label="t('aiProvider.baseUrl')">
                            <text-input v-model="form.base_url"/>
                            <p v-if="isLocalDriver" class="text-xs text-slate-500 mt-1">{{ t('aiProvider.baseUrlLocalHint') }}</p>
                        </input-group>
                        <input-group v-if="showApiSchema" class="col-span-12" labelFor="api_schema" :label="t('aiProvider.apiSchema')">
                            <select-input v-model="form.api_schema" :options="apiSchemaOptions"/>
                            <p class="text-xs text-slate-500 mt-1">{{ t('aiProvider.apiSchemaHelp') }}</p>
                        </input-group>
                        <input-group v-if="isLocalDriver" class="col-span-12" labelFor="query_models">
                            <simple-button type="button" color="neutral" size="sm" :loading="queryingModels" :disabled="!isBuiltIn && !form.base_url" @click="queryModels">
                                <font-awesome-icon icon="magnifying-glass" class="mr-2"/>
                                <span v-text="t('aiProvider.queryModels')"/>
                            </simple-button>
                            <p class="text-xs text-slate-500 mt-1">{{ t('aiProvider.queryModelsHelp') }}</p>
                            <p v-if="queryError" class="text-xs text-rose-600 mt-1">{{ queryError }}</p>
                        </input-group>
                        <input-group class="col-span-6" labelFor="default_model" :label="t('aiProvider.defaultModel')">
                            <text-input v-model="form.default_model"/>
                        </input-group>
                        <input-group v-if="modelOptions.length" class="col-span-6" labelFor="queried_model" :label="t('aiProvider.queryModelsSelect')">
                            <select-input v-model="form.default_model" :options="modelOptions"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="is_active" :label="t('aiProvider.isActive')">
                            <switch-input v-model="form.is_active"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="is_default" :label="t('aiProvider.isDefault')">
                            <switch-input v-model="form.is_default"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(`action.${formType === 'create' ? 'create' : 'update'}`)" color="green" @click="handleSubmit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </setting-layout>
</template>

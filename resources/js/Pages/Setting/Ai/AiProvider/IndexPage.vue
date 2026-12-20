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
import ProviderHealthDetail from "./Components/ProviderHealthDetail.vue"
import {healthStyle} from "./Components/providerHealth.js"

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
    },
    // id -> the last health check result (remembered for a while), null when it was never run
    health: {
        type: Object,
        default: () => ({})
    }
})

const headers = [
    {id: 'name', label: t('aiProvider.name')},
    {id: 'driver', label: t('aiProvider.driver')},
    {id: 'is_local', label: t('aiProvider.isLocal'), value: (row) => row.is_local ? '✔' : '-'},
    {id: 'health', label: t('providerHealth.status')},
    {id: 'agents_count', label: t('aiProvider.agentsCount')},
    {id: 'is_active', label: t('aiProvider.isActive'), value: (row) => row.is_active ? '✔' : '-'},
    {id: 'is_default', label: t('aiProvider.isDefault'), value: (row) => row.is_default ? '✔' : '-'},
]

/* The built-in local service gets a "manage local models" dialog (list / install 3B-7B-8B / remove) */
const showModels = ref(false)
const modelsProvider = ref(null)

/* Health check: the light in the list comes from the last remembered result; the button runs a fresh one */
const results = ref({...props.health})
watch(() => props.health, (value) => { results.value = {...value} })
const checking = ref({})
const detailProvider = ref(null)
const showDetail = ref(false)

const runCheck = async (row, openDetail = true) => {
    if (checking.value[row.id]) return
    checking.value = {...checking.value, [row.id]: true}
    try {
        const {data} = await axios.post(route('ai-provider.health', row.id))
        results.value = {...results.value, [row.id]: data}
        if (openDetail) { detailProvider.value = row; showDetail.value = true }
    } catch (err) {
        results.value = {...results.value, [row.id]: {
            status: 'down', latency_ms: null, checked_at: null,
            message: err.response?.data?.message || t('providerHealth.requestFailed'), checks: [],
        }}
    } finally {
        checking.value = {...checking.value, [row.id]: false}
    }
}
const checkAll = async () => {
    for (const row of (props.tableData?.data ?? [])) {
        if (row.is_active) await runCheck(row, false)
    }
}
const openDetail = (row) => { detailProvider.value = row; showDetail.value = true }
const detailResult = computed(() => (detailProvider.value ? results.value[detailProvider.value.id] : null) ?? null)

const customActions = [{
    action: (row) => runCheck(row),
    color: 'green',
    icon: 'heart-pulse',
    label: t('providerHealth.test'),
}, {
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
    rate_limit_per_minute: null,
    price_input_per_million: null,
    price_output_per_million: null,
    model_prices: [],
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
    form.rate_limit_per_minute = row.rate_limit_per_minute ?? null
    form.price_input_per_million = row.price_input_per_million ?? null
    form.price_output_per_million = row.price_output_per_million ?? null
    form.model_prices = (row.model_prices ?? []).map(entry => ({model: entry.model, input: entry.input ?? null, output: entry.output ?? null}))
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
            <template #health="{props: row}">
                <button type="button" class="inline-flex items-center gap-1.5 text-xs" :class="healthStyle(results[row.id], checking[row.id]).text"
                        :title="t('providerHealth.details')" @click="results[row.id] ? openDetail(row) : runCheck(row)">
                    <span class="h-2.5 w-2.5 rounded-full" :class="[healthStyle(results[row.id], checking[row.id]).dot, {'animate-pulse': checking[row.id]}]"/>
                    <span v-text="checking[row.id] ? t('providerHealth.checking') : t(`providerHealth.${results[row.id]?.status ?? 'never'}`)"/>
                    <span v-if="results[row.id]?.latency_ms != null && !checking[row.id]" class="text-slate-400" v-text="`${results[row.id].latency_ms} ms`"/>
                </button>
            </template>
            <template #actionArea>
                <simple-button color="neutral" @click="checkAll">
                    <font-awesome-icon icon="heart-pulse" class="mr-2"/>
                    <span v-text="t('providerHealth.testAll')"/>
                </simple-button>
                <simple-button color="green" @click="openCreate">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="t('action.addNew')"/>
                </simple-button>
            </template>
        </Table>

        <local-model-manager v-model="showModels" :provider="modelsProvider"/>

        <provider-health-detail v-model="showDetail" :provider="detailProvider" :result="detailResult"
                                :loading="detailProvider ? !!checking[detailProvider.id] : false"
                                @retest="detailProvider && runCheck(detailProvider, false)"/>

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
                        <input-group class="col-span-12" labelFor="rate_limit_per_minute" :label="t('aiProvider.rateLimit')">
                            <text-input v-model="form.rate_limit_per_minute" input-type="number" min="1" :placeholder="t('aiProvider.rateLimitPlaceholder')"/>
                            <p class="text-xs text-slate-500 mt-1">{{ t('aiProvider.rateLimitHelp') }}</p>
                        </input-group>
                        <div v-if="!isBuiltIn" class="col-span-12">
                            <p class="mb-1 text-sm text-slate-600 dark:text-slate-300" v-text="t('aiProvider.prices')"/>
                            <div class="grid grid-cols-2 gap-2">
                                <text-input v-model="form.price_input_per_million" input-type="number" step="0.0001" min="0" :placeholder="t('aiProvider.priceInput')"/>
                                <text-input v-model="form.price_output_per_million" input-type="number" step="0.0001" min="0" :placeholder="t('aiProvider.priceOutput')"/>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-xs text-slate-500" v-text="t('aiProvider.modelPrices')"/>
                                <simple-button type="button" color="neutral" size="sm" @click="form.model_prices.push({model: '', input: null, output: null})">
                                    <font-awesome-icon icon="plus" class="mr-1"/><span v-text="t('aiProvider.addModelPrice')"/>
                                </simple-button>
                            </div>
                            <div v-for="(entry, index) in form.model_prices" :key="index" class="mt-1 grid grid-cols-12 gap-2">
                                <div class="col-span-5"><text-input v-model="entry.model" :placeholder="t('aiProvider.defaultModel')"/></div>
                                <div class="col-span-3"><text-input v-model="entry.input" input-type="number" step="0.0001" min="0" :placeholder="t('aiProvider.priceInput')"/></div>
                                <div class="col-span-3"><text-input v-model="entry.output" input-type="number" step="0.0001" min="0" :placeholder="t('aiProvider.priceOutput')"/></div>
                                <button type="button" class="col-span-1 text-slate-400 hover:text-rose-600" @click="form.model_prices.splice(index, 1)"><font-awesome-icon icon="trash"/></button>
                            </div>
                            <p class="mt-1 text-xs text-slate-500" v-text="t('aiProvider.priceHelp')"/>
                        </div>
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

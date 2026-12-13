<script setup>
import {ref} from "vue"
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
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"

const {t} = useI18n()
const {links} = useSettingMenu()

defineProps({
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
    {id: 'agents_count', label: t('aiProvider.agentsCount')},
    {id: 'is_active', label: t('aiProvider.isActive'), value: (row) => row.is_active ? '✔' : '-'},
    {id: 'is_default', label: t('aiProvider.isDefault'), value: (row) => row.is_default ? '✔' : '-'},
]

const showModal = ref(false)
const formType = ref('create')
const form = useForm({
    id: null,
    name: '',
    driver: '',
    api_key: '',
    base_url: '',
    default_model: '',
    is_active: true,
    is_default: false,
})

const openCreate = () => {
    form.reset()
    formType.value = 'create'
    showModal.value = true
}

const getRowInfo = (row) => {
    form.id = row.id
    form.name = row.name
    form.driver = row.driver
    form.api_key = ''
    form.base_url = row.base_url
    form.default_model = row.default_model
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
                                :options="drivers.map(d => ({id: d, label: d}))"
                            />
                        </input-group>
                        <input-group class="col-span-6" labelFor="api_key" :label="t('aiProvider.apiKey')">
                            <text-input v-model="form.api_key" :placeholder="t('aiProvider.apiKeyPlaceholder')" type="password"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="default_model" :label="t('aiProvider.defaultModel')">
                            <text-input v-model="form.default_model"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="base_url" :label="t('aiProvider.baseUrl')">
                            <text-input v-model="form.base_url"/>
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

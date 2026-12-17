<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {ref} from "vue";
import {router, useForm} from "@inertiajs/vue3";
import axios from "axios";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import Translates from "../translates";

/**
 * One option list under Modül Ayarları (interview types, invitation methods,
 * sources, negative-outcome reasons). The server tells which list it is.
 */
const {t} = Translates();

const props = defineProps({
    tableData: {type: Object, default: () => ({})},
    lookup: {type: Object, required: true},
})

const channelLabel = (channel) => t(`term.channels.${channel ?? 'none'}`)

const headers = [
    {id: 'name', label: t('term.name')},
    ...(props.lookup.hasChannel ? [{id: 'channel', label: t('term.channel'), value: (row) => channelLabel(row.channel)}] : []),
    {id: 'sort_order', label: t('term.sortOrder')},
    {id: 'is_protected', label: t('term.protected'), value: (row) => row.is_protected ? '✔' : '-'},
]
const channelOptions = ['none', 'mail', 'sms'].map(c => ({id: c, label: t(`term.channels.${c}`)}))

const showModal = ref(false)
const editingId = ref(null)
const form = useForm({name: '', sort_order: null, channel: 'none'})
const err = (path) => form.errors[path] ? [{$message: form.errors[path]}] : []

const openCreate = () => {
    editingId.value = null
    form.reset()
    form.clearErrors()
    showModal.value = true
}
const openEdit = async (row) => {
    const {data} = await axios.get(route(`${props.lookup.routeBase}.edit`, row.id))
    editingId.value = data.id
    form.name = data.name
    form.sort_order = data.sort_order
    form.channel = data.channel ?? 'none'
    form.clearErrors()
    showModal.value = true
}
const submit = () => {
    const done = {preserveScroll: true, onSuccess: () => { showModal.value = false }}
    form.transform((data) => ({...data, channel: props.lookup.hasChannel ? (data.channel === 'none' ? null : data.channel) : undefined}))
    if (editingId.value) form.put(route(`${props.lookup.routeBase}.update`, editingId.value), done)
    else form.post(route(`${props.lookup.routeBase}.store`), done)
}
const handleDelete = (row) => router.delete(route(`${props.lookup.routeBase}.destroy`, row.id), {preserveScroll: true})
</script>

<template>
    <app-layout :title="lookup.title" :sub-title="t('title.settingsPage.title')">
        <template #actionArea>
            <simple-button type="route" :link="route('job-application-setting.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
            <simple-button color="green" @click="openCreate">
                <font-awesome-icon icon="plus" class="mr-2"/>
                <span v-text="t('action.addNew')"/>
            </simple-button>
        </template>

        <Table :data="tableData" :headers="headers" edit-action delete-action
               :delete-action-visible="(row) => !row.is_protected"
               @edit="openEdit" @delete="handleDelete"/>

        <teleport to="body">
            <Modal v-model="showModal" :header="lookup.title" closeable close-button>
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-8" :label="t('term.name')" :errors="err('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-4" :label="t('term.sortOrder')" :errors="err('sort_order')">
                            <text-input input-type="number" v-model="form.sort_order"/>
                        </input-group>
                        <input-group v-if="lookup.hasChannel" class="col-span-12" :label="t('term.channel')" :errors="err('channel')">
                            <select-input v-model="form.channel" :options="channelOptions"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.save')" color="green" :loading="form.processing" @click="submit"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

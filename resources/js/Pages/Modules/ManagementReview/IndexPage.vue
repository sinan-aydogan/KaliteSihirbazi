<script setup>
import {computed, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import AppLayout from "@/Layouts/AppLayout.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Table from "@/Components/Table/Table.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue"
import Translates from "./translates"

const {t} = Translates()

const props = defineProps({
    tableData: {type: Object, default: () => ({})},
    users: {type: Array, default: () => []},
})

const headers = [
    {id: 'code', label: t('term.code')},
    {id: 'title', label: t('term.title')},
    {id: 'review_date', label: t('term.reviewDate')},
    {id: 'period_start', label: `${t('term.periodStart')} – ${t('term.periodEnd')}`},
    {id: 'chair', label: t('term.chair')},
    {id: 'decisions_count', label: t('term.decisionCount')},
    {id: 'status', label: t('term.status')},
]
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const errorsOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []

const lastYear = new Date().getFullYear() - 1
const localToday = () => {
    const d = new Date()
    return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
}
const showModal = ref(false)
const form = useForm({
    title: `${new Date().getFullYear()} Yönetimin Gözden Geçirmesi`,
    review_date: localToday(),
    period_start: `${lastYear}-01-01`,
    period_end: `${lastYear}-12-31`,
    chair_id: null,
    participants: [],
})
const openCreate = () => {
    form.reset()
    form.clearErrors()
    showModal.value = true
}
const submit = () => form.post(route('management-review.store'), {onSuccess: () => showModal.value = false})
const remove = (id) => router.delete(route('management-review.destroy', id), {preserveScroll: true})
</script>

<template>
    <app-layout :title="t('title.indexPage.title')" :sub-title="t('title.indexPage.subTitle')">
        <Table
            :data="tableData"
            :headers="headers"
            @delete="remove($event.id)"
            delete-action
            :custom-actions="[{
                action: (row) => router.visit(route('management-review.show', row.id)),
                color: 'blue',
                icon: 'people-group',
                label: t('action.viewDetails'),
            }]"
        >
            <template #title="{props: row}">
                <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('management-review.show', row.id))" v-text="row.title"/>
            </template>
            <template #review_date="{props: row}">{{ formatDate(row.review_date) }}</template>
            <template #period_start="{props: row}">{{ formatDate(row.period_start) }} – {{ formatDate(row.period_end) }}</template>
            <template #chair="{props: row}">{{ row.chair?.name ?? '-' }}</template>
            <template #status="{props: row}">
                <span class="px-2 py-0.5 rounded text-xs" :class="row.status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                      v-text="t(`term.${row.status}`)"/>
            </template>
            <template #actionArea>
                <simple-button @click="openCreate" color="green">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="t('action.addNew')"/>
                </simple-button>
            </template>
        </Table>

        <teleport to="body">
            <Modal v-model="showModal" :header="t('title.createPage.title')" :sub-header="t('title.createPage.subTitle')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="title" :label="t('term.title')" :errors="errorsOf('title')">
                            <text-input v-model="form.title"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="review_date" :label="t('term.reviewDate')" :errors="errorsOf('review_date')">
                            <text-input input-type="date" v-model="form.review_date"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="period_start" :label="t('term.periodStart')" :errors="errorsOf('period_start')">
                            <text-input input-type="date" v-model="form.period_start"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="period_end" :label="t('term.periodEnd')" :errors="errorsOf('period_end')">
                            <text-input input-type="date" v-model="form.period_end"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="chair_id" :label="t('term.chair')">
                            <select-input v-model="form.chair_id" :options="userOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="participants" :label="t('term.participants')">
                            <multi-select-input v-model="form.participants" :options="userOptions" searchable/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.addNew')" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

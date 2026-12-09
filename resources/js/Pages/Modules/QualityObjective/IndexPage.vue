<script setup>
import {ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import AppLayout from "@/Layouts/AppLayout.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Table from "@/Components/Table/Table.vue"
import ObjectiveForm from "./Components/ObjectiveForm.vue"
import Translates from "./translates"

const {t} = Translates()

const props = defineProps({
    tableData: {type: Object, default: () => ({})},
    indicators: {type: Array, default: () => []},
    frequencies: {type: Array, default: () => []},
    statuses: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
})

const headers = [
    {id: 'code', label: t('term.code')},
    {id: 'title', label: t('term.title')},
    {id: 'indicator', label: t('term.indicator')},
    {id: 'target', label: t('term.target')},
    {id: 'latest_value', label: t('term.latest')},
    {id: 'measurements_count', label: t('term.achievement')},
    {id: 'owner', label: t('term.owner')},
    {id: 'status', label: t('term.status')},
]

const statusColor = {
    active: 'bg-sky-100 text-sky-700',
    achieved: 'bg-emerald-100 text-emerald-700',
    not_achieved: 'bg-rose-100 text-rose-700',
    cancelled: 'bg-slate-100 text-slate-600',
}
const label = (list, id) => list.find(x => x.id === id)?.label ?? id
const number = (value) => value === null || value === undefined ? '-' : Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 3})

const yearStart = () => `${new Date().getFullYear()}-01-01`
const yearEnd = () => `${new Date().getFullYear()}-12-31`
const showModal = ref(false)
const form = useForm({
    id: null, title: '', description: '', department_id: null, owner_id: null, indicator: 'manual', unit: '', direction: 'higher',
    baseline: null, target: null, frequency: 'monthly', start_date: yearStart(), end_date: yearEnd(), plan: '', status: 'active',
})
const openCreate = () => {
    form.reset()
    form.clearErrors()
    form.start_date = yearStart()
    form.end_date = yearEnd()
    showModal.value = true
}
const openEdit = (id) => {
    axios.get(route('quality-objective.edit', id)).then(({data}) => {
        form.clearErrors()
        Object.assign(form, {
            ...data,
            description: data.description ?? '', plan: data.plan ?? '', unit: data.unit ?? '',
            start_date: data.start_date?.slice(0, 10), end_date: data.end_date?.slice(0, 10),
        })
        showModal.value = true
    })
}
const submit = () => {
    const options = {preserveScroll: true, onSuccess: () => showModal.value = false}
    form.id ? form.put(route('quality-objective.update', form.id), options) : form.post(route('quality-objective.store'), options)
}
const remove = (id) => router.delete(route('quality-objective.destroy', id), {preserveScroll: true})
</script>

<template>
    <app-layout :title="t('title.indexPage.title')" :sub-title="t('title.indexPage.subTitle')">
        <Table
            :data="tableData"
            :headers="headers"
            @edit="openEdit($event.id)"
            @delete="remove($event.id)"
            edit-action
            delete-action
            :custom-actions="[{
                action: (row) => router.visit(route('quality-objective.show', row.id)),
                color: 'blue',
                icon: 'chart-line',
                label: t('action.viewDetails'),
            }]"
        >
            <template #title="{props: row}">
                <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('quality-objective.show', row.id))" v-text="row.title"/>
                <div class="text-xs text-slate-400">{{ row.department?.name }}</div>
            </template>
            <template #indicator="{props: row}">
                <span class="text-xs" v-text="label(indicators, row.indicator)"/>
                <div class="text-xs text-slate-400">{{ label(frequencies, row.frequency) }}</div>
            </template>
            <template #target="{props: row}">
                {{ row.direction === 'lower' ? '≤' : '≥' }} {{ number(row.target) }} {{ row.unit }}
            </template>
            <template #latest_value="{props: row}">
                <span v-if="row.latest_value !== null && row.latest_value !== undefined" class="font-semibold"
                      :class="row.latest_achieved ? 'text-emerald-600' : 'text-rose-600'">{{ number(row.latest_value) }} {{ row.unit }}</span>
                <span v-else class="text-slate-400">-</span>
            </template>
            <template #measurements_count="{props: row}">
                {{ row.achieved_count }} / {{ row.measurements_count }}
            </template>
            <template #owner="{props: row}">{{ row.owner?.name ?? '-' }}</template>
            <template #status="{props: row}">
                <span class="px-2 py-0.5 rounded text-xs" :class="statusColor[row.status]" v-text="label(statuses, row.status)"/>
            </template>

            <template #actionArea>
                <simple-button @click="openCreate" color="green">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="t('action.addNew')"/>
                </simple-button>
            </template>
        </Table>

        <objective-form v-model="showModal" :form="form" :indicators="indicators" :frequencies="frequencies" :statuses="statuses"
                        :departments="departments" :users="users" @submit="submit"/>
    </app-layout>
</template>

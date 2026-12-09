<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, reactive} from "vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import StatusBadge from "../Components/StatusBadge.vue";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

const props = defineProps({
    tableData: {type: Object, default: () => ({data: []})},
    filters: {type: Object, default: () => ({})},
    forms: {type: Array, default: () => []},
    points: {type: Array, default: () => []},
})

const filter = reactive({
    form: props.filters.form ? Number(props.filters.form) : null,
    point: props.filters.point ? Number(props.filters.point) : null,
    status: props.filters.status ?? null,
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
})

const formOptions = computed(() => props.forms.map(f => ({id: f.id, label: `${f.code} - ${f.name}`})))
const pointOptions = computed(() => props.points.map(p => ({id: p.id, label: `${p.code} - ${p.name}`})))
const statusOptions = ['ok', 'nonconforming'].map(s => ({id: s, label: tm(`term.statuses.${s}`)}))

const query = () => Object.fromEntries(Object.entries(filter).filter(([, v]) => v !== null && v !== ''))
const apply = () => router.get(route('quality-measurement.index'), query(), {preserveState: true, replace: true})
const clear = () => {
    Object.assign(filter, {form: null, point: null, status: null, from: '', to: ''})
    apply()
}
const exportUrl = computed(() => filter.form ? route('quality-measurement.export', query()) : null)

const headers = [
    {id: 'measured_at', label: tm('term.date'), value: (row) => format.dateTime(row.measured_at)},
    {id: 'form', label: tm('term.form'), value: (row) => `${row.form.code} · v${row.version}`},
    {id: 'point', label: tm('term.point'), value: (row) => `${row.point.code} ${row.point.name}`},
    {id: 'user', label: tm('term.user'), value: (row) => row.user ?? '-'},
    {id: 'status', label: tm('term.status')},
    {id: 'alerts', label: tm('term.alerts')},
]
</script>

<template>
    <app-layout :title="tm('title.measurements')" :sub-title="tm('title.measurementsSub')">
        <div class="rounded-xl bg-white dark:bg-slate-800 shadow-sm p-4 mb-4 grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
            <div class="md:col-span-2">
                <label class="text-xs text-slate-500" v-text="tm('term.form')"/>
                <select-input v-model="filter.form" :options="formOptions" searchable/>
            </div>
            <div>
                <label class="text-xs text-slate-500" v-text="tm('term.point')"/>
                <select-input v-model="filter.point" :options="pointOptions" searchable/>
            </div>
            <div>
                <label class="text-xs text-slate-500" v-text="tm('term.status')"/>
                <select-input v-model="filter.status" :options="statusOptions"/>
            </div>
            <div>
                <label class="text-xs text-slate-500" v-text="tm('term.from')"/>
                <input type="date" v-model="filter.from" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 px-3 py-2 text-sm"/>
            </div>
            <div>
                <label class="text-xs text-slate-500" v-text="tm('term.to')"/>
                <input type="date" v-model="filter.to" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 dark:bg-slate-800 px-3 py-2 text-sm"/>
            </div>
            <div class="md:col-span-6 flex flex-wrap justify-end gap-2">
                <simple-button color="neutral" @click="clear" :label="tm('action.clear')"/>
                <simple-button color="blue" @click="apply">
                    <font-awesome-icon icon="filter" class="mr-2"/>
                    <span v-text="tm('action.filter')"/>
                </simple-button>
                <a v-if="exportUrl" :href="exportUrl"
                   class="inline-flex items-center rounded-lg bg-green-600 hover:bg-green-500 text-green-50 px-4 py-2 text-sm font-semibold">
                    <font-awesome-icon icon="file-csv" class="mr-2"/>
                    <span v-text="tm('action.export')"/>
                </a>
                <span v-else class="self-center text-xs text-slate-400" v-text="tm('term.exportHint')"/>
            </div>
        </div>

        <Table :data="tableData" :headers="headers"
               :custom-actions="[{action: (row) => router.visit(route('quality-measurement.show', row.id)), color: 'blue', icon: 'eye', label: tm('action.open')}]">
            <template #status="{props: row}">
                <status-badge :status="row.status" :label="tm(`term.statuses.${row.status}`)"/>
            </template>
            <template #alerts="{props: row}">
                <span v-if="row.alerts" class="text-amber-600 font-semibold">
                    <font-awesome-icon icon="bell" class="mr-1"/>{{ row.alerts }}
                </span>
                <span v-else class="text-slate-400">-</span>
            </template>
        </Table>
    </app-layout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {ref} from "vue";
import {router} from "@inertiajs/vue3";
import Table from "@/Components/Table/Table.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import PriorityBadge from "./PriorityBadge.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

const props = defineProps({
    tableData: {type: Object, default: () => ({data: []})},
    filters: {type: Object, default: () => ({})},
    categories: {type: Array, default: () => []},
})

const category = ref(props.filters.category || null)
const search = ref(props.filters.search || '')
const categoryOptions = props.categories.map(c => ({id: c.id, label: c.name}))

const apply = () => router.get(route('notification.center.index'), {
    category: category.value || undefined,
    search: search.value || undefined,
}, {preserveState: true})

const headers = [
    {id: 'title', label: tm('term.title')},
    {id: 'category_label', label: tm('term.category')},
    {id: 'priority', label: tm('term.priority')},
    {id: 'sender', label: tm('term.sender')},
    {id: 'read_count', label: tm('term.readRate')},
    {id: 'acknowledged_count', label: tm('term.acknowledged')},
    {id: 'created_at', label: tm('term.date'), value: (row) => format.dateTime(row.created_at)},
]
</script>

<template>
    <app-layout :title="tm('title.center')" :sub-title="tm('title.centerSub')">
        <div class="flex flex-wrap items-end gap-3 mb-4">
            <div class="w-60"><select-input v-model="category" :options="categoryOptions" :placeholder="tm('term.category')"/></div>
            <div class="w-72"><text-input v-model="search" :placeholder="tm('term.title')" @keyup.enter="apply"/></div>
            <simple-button color="blue" @click="apply"><font-awesome-icon icon="magnifying-glass"/></simple-button>
        </div>

        <Table :data="tableData" :headers="headers"
               :custom-actions="[{
                   action: (row) => router.visit(route('notification.center.show', row.id)),
                   color: 'blue',
                   icon: 'eye',
                   label: tm('action.open'),
               }]">
            <template #priority="{props: row}">
                <priority-badge :priority="row.priority" :label="row.priority_label"/>
            </template>
            <template #read_count="{props: row}">
                <span v-text="`${row.read_count} / ${row.recipients_count}`"/>
            </template>
            <template #acknowledged_count="{props: row}">
                <span v-if="row.requires_acknowledgement" v-text="`${row.acknowledged_count} / ${row.recipients_count}`"/>
                <span v-else class="text-slate-400">-</span>
            </template>
        </Table>
    </app-layout>
</template>

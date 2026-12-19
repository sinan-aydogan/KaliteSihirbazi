<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {ref} from "vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import {useFormat} from "@/Stores/useFormat.js";
import PostingFormModal from "./Components/PostingFormModal.vue";
import PostingStatusBadge from "./Components/PostingStatusBadge.vue";
import Translates from "./translates";

const {t} = Translates();
const format = useFormat();

const props = defineProps({
    tableData: {type: Object, default: () => ({})},
    jobDescriptions: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    statusLabels: {type: Object, default: () => ({})},
})

const headers = [
    {id: 'code', label: t('term.code')},
    {id: 'title', label: t('term.title')},
    {id: 'job_description_id', label: t('term.position'), value: (row) => row.job_description?.name ?? '-'},
    {id: 'department', label: t('term.department'), value: (row) => row.department?.name ?? '-', filterValue: () => ''},
    {id: 'status', label: t('term.status'), filterValue: (row) => props.statusLabels[row.status] ?? row.status},
    {id: 'headcount', label: t('term.headcount')},
    {id: 'applications_count', label: t('term.applicationCount'), filterValue: () => ''},
    {id: 'closes_at', label: t('term.closesAt'), value: (row) => row.closes_at ? format.date(String(row.closes_at).slice(0, 10)) : '-', filterValue: () => ''},
]

const showForm = ref(false)

const handleDelete = (id) => {
    if (!confirm(t('action.deleteConfirm'))) return
    router.delete(route('job-posting.destroy', id))
}
</script>

<template>
    <app-layout :title="t('title.indexPage.title')" :sub-title="t('title.indexPage.subTitle')">
        <template #actionArea>
            <simple-button type="route" :link="route('job-application.index')" color="neutral">
                <font-awesome-icon icon="briefcase" class="mr-2"/>
                <span v-text="t('action.newApplication')"/>
            </simple-button>
            <simple-button color="green" @click="showForm = true">
                <font-awesome-icon icon="plus" class="mr-2"/>
                <span v-text="t('action.newPosting')"/>
            </simple-button>
        </template>

        <Table :data="tableData" :headers="headers" show-action delete-action
               @view="router.visit(route('job-posting.show', $event.id))"
               @delete="handleDelete($event.id)">
            <template #title="{props: row}">
                <a :href="route('job-posting.show', row.id)" class="font-semibold hover:underline" v-text="row.title"/>
            </template>
            <template #status="{props: row}">
                <posting-status-badge :status="row.status" :label="statusLabels[row.status]"/>
            </template>
        </Table>

        <posting-form-modal v-model="showForm" :job-descriptions="jobDescriptions" :departments="departments"/>
    </app-layout>
</template>

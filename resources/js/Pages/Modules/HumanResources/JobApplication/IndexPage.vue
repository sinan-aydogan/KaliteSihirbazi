<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {ref} from "vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import {useFormat} from "@/Stores/useFormat.js";
import ApplicationFormModal from "./Components/ApplicationFormModal.vue";
import StatusBadge from "./Components/StatusBadge.vue";
import ReferralBadge from "./Components/ReferralBadge.vue";
import Translates from "./translates";

const {t} = Translates();
const format = useFormat();

const props = defineProps({
    tableData: {type: Object, default: () => ({})},
    identity: {type: String, default: ''},
    sources: {type: Array, default: () => []},
    jobDescriptions: {type: Array, default: () => []},
    jobPostings: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
    customFields: {type: Array, default: () => []},
    statusLabels: {type: Object, default: () => ({})},
})

const headers = [
    {id: 'code', label: t('term.code')},
    {id: 'full_name', label: t('term.candidate')},
    {id: 'position_applied', label: t('term.position')},
    {id: 'job_posting', label: t('term.jobPosting'), value: (row) => row.job_posting?.code ?? '-'},
    {id: 'status', label: t('term.status'), filterValue: (row) => props.statusLabels[row.status] ?? row.status},
    {id: 'source.name', label: t('term.source'), value: (row) => row.source?.name ?? ''},
    {id: 'contact', label: t('term.contact'), filterValue: () => ''},
    {id: 'application_date', label: t('term.applicationDate'), value: (row) => format.date(String(row.application_date).slice(0, 10))},
]

const showForm = ref(false)

const identityQuery = ref(props.identity)
const searchIdentity = () => router.get(route('job-application.index'), {identity: identityQuery.value || undefined}, {preserveState: true, replace: true})
const clearIdentity = () => { identityQuery.value = ''; searchIdentity() }

const handleDelete = (id) => {
    if (!confirm(t('action.deleteConfirm'))) return
    router.delete(route('job-application.destroy', id))
}
</script>

<template>
    <app-layout :title="t('title.indexPage.title')" :sub-title="t('title.indexPage.subTitle')">
        <template #actionArea>
            <simple-button type="route" :link="route('job-application-setting.index')" color="blue">
                <font-awesome-icon icon="fa-solid fa-cog" class="mr-2"/>
                <span v-text="t('term.manageModule')"/>
            </simple-button>
            <simple-button color="green" @click="showForm = true">
                <font-awesome-icon icon="plus" class="mr-2"/>
                <span v-text="t('action.newApplication')"/>
            </simple-button>
        </template>

        <form class="mb-4 flex flex-wrap items-center gap-2" @submit.prevent="searchIdentity">
            <div class="w-full sm:w-96">
                <text-input v-model="identityQuery" :placeholder="t('term.identitySearch')"/>
            </div>
            <simple-button type="submit" color="blue" :label="t('action.search')"/>
            <simple-button v-if="identity" color="neutral" :label="t('action.clear')" @click="clearIdentity"/>
        </form>

        <Table :data="tableData" :headers="headers" show-action delete-action
               @view="router.visit(route('job-application.show', $event.id))"
               @delete="handleDelete($event.id)">
            <template #full_name="{props: row}">
                <div class="flex flex-wrap items-center gap-1">
                    <a :href="route('job-application.show', row.id)" class="font-semibold hover:underline" v-text="row.full_name"/>
                    <referral-badge v-if="row.referrer_employee_id"/>
                </div>
            </template>
            <template #status="{props: row}">
                <status-badge :status="row.status" :label="statusLabels[row.status]"/>
            </template>
            <template #contact="{props: row}">
                <div class="text-xs text-slate-500 dark:text-slate-300 leading-5">
                    <div v-if="row.masked_phone"><font-awesome-icon icon="phone" class="mr-1"/>{{ row.masked_phone }}</div>
                    <div v-if="row.masked_email"><font-awesome-icon icon="envelope" class="mr-1"/>{{ row.masked_email }}</div>
                </div>
            </template>
        </Table>

        <application-form-modal v-model="showForm" :sources="sources" :job-descriptions="jobDescriptions" :job-postings="jobPostings" :departments="departments" :employees="employees" :custom-fields="customFields"/>
    </app-layout>
</template>

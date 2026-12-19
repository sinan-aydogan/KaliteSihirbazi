<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue";
import {computed, ref} from "vue";
import {Link, router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Badge from "@/Components/Badge/Badge.vue";
import {useFormat} from "@/Stores/useFormat.js";
import PostingFormModal from "./Components/PostingFormModal.vue";
import PostingStatusBadge from "./Components/PostingStatusBadge.vue";
import Translates from "./translates";

const {t} = Translates();
const format = useFormat();

const props = defineProps({
    posting: {type: Object, required: true},
    salary: {type: Object, default: () => ({min: null, max: null})},
    applications: {type: Array, default: () => []},
    statusLabels: {type: Object, default: () => ({})},
    applicationStatusLabels: {type: Object, default: () => ({})},
    jobDescriptions: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
})

const showEdit = ref(false)
const description = computed(() => props.posting.job_description ?? {})
const day = (value) => value ? format.date(String(value).slice(0, 10)) : '-'
const money = (v) => v == null ? '…' : new Intl.NumberFormat('tr-TR', {maximumFractionDigits: 0}).format(v)
const hasSalary = computed(() => props.salary.min != null || props.salary.max != null)
const ownSalary = computed(() => props.posting.salary_min != null || props.posting.salary_max != null)
const items = (key) => (description.value[key] ?? []).filter(i => String(i ?? '').trim())
const travel = computed(() => (description.value.travel_status ?? []).filter(i => i && (i.reason || i.name)))
const travelLabel = (i) => `${i.reason ?? i.name}${i.location ? ' (' + (i.location === 'abroad' ? t('term.locationAbroad') : t('term.locationDomestic')) + ')' : ''}`
const conditionSections = computed(() => [
    ['workingHours', 'working_hours'], ['workingConditions', 'working_conditions'], ['overtime', 'overtime_status'],
].filter(([, key]) => items(key).length))

const setStatus = (status) => router.patch(route('job-posting.status', props.posting.id), {status}, {preserveScroll: true})
</script>

<template>
    <app-layout :title="posting.title" :sub-title="`${posting.code} · ${description.name ?? ''}`">
        <template #actionArea>
            <audit-trail-button model="job-posting" :id="posting.id"/>
            <simple-button type="route" :link="route('job-posting.index')" color="neutral">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.back')"/>
            </simple-button>
            <simple-button color="blue" @click="showEdit = true">
                <font-awesome-icon icon="pen" class="mr-2"/>{{ t('action.edit') }}
            </simple-button>
            <simple-button v-if="posting.status === 'draft'" color="green" @click="setStatus('open')" :label="t('action.publish')"/>
            <simple-button v-if="posting.status === 'open'" color="orange" @click="setStatus('closed')" :label="t('action.close')"/>
            <simple-button v-if="['draft', 'open'].includes(posting.status)" color="red" @click="setStatus('cancelled')" :label="t('action.cancel')"/>
            <simple-button v-if="['closed', 'cancelled'].includes(posting.status)" color="green" @click="setStatus('open')" :label="t('action.reopen')"/>
        </template>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <div class="mb-4"><posting-status-badge :status="posting.status" :label="statusLabels[posting.status]"/></div>
                    <dl class="grid grid-cols-3 gap-x-3 gap-y-2 text-sm">
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.position')"/>
                        <dd class="col-span-2"><Link :href="route('job-description.show', description.id)" class="text-sky-600 hover:underline">{{ description.name }}</Link></dd>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.department')"/><dd class="col-span-2" v-text="posting.department?.name ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.headcount')"/><dd class="col-span-2" v-text="posting.headcount"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.opensAt')"/><dd class="col-span-2" v-text="day(posting.opens_at)"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.closesAt')"/><dd class="col-span-2" v-text="posting.closes_at ? day(posting.closes_at) : t('term.unlimited')"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.workLocation')"/><dd class="col-span-2" v-text="posting.work_location || '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.salary')"/>
                        <dd class="col-span-2">
                            <template v-if="hasSalary">{{ money(salary.min) }} – {{ money(salary.max) }}
                                <span class="text-xs text-slate-400" v-text="`(${ownSalary ? t('term.salaryOwn') : t('term.salaryInherited')})`"/>
                            </template>
                            <template v-else>-</template>
                        </dd>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.shift')"/>
                        <dd class="col-span-2" v-text="description.is_shift_work ? (description.shift_details || t('term.yes')) : t('term.no')"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.createdBy')"/><dd class="col-span-2" v-text="posting.creator?.name ?? '-'"/>
                    </dl>
                    <p v-if="posting.description" class="mt-4 whitespace-pre-line text-sm text-slate-600 dark:text-slate-300" v-text="posting.description"/>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <h3 class="mb-2 font-semibold" v-text="t('term.jobDescriptionRequirements')"/>
                    <ul class="list-inside list-disc text-sm text-slate-600 dark:text-slate-300">
                        <li v-for="(item, i) in items('requirements')" :key="`r${i}`" v-text="item"/>
                    </ul>
                    <template v-if="posting.extra_requirements?.length">
                        <h3 class="mb-2 mt-4 font-semibold" v-text="t('term.extraRequirements')"/>
                        <ul class="list-inside list-disc text-sm text-slate-600 dark:text-slate-300">
                            <li v-for="(item, i) in posting.extra_requirements" :key="`e${i}`" v-text="item"/>
                        </ul>
                    </template>
                </div>

                <div v-if="conditionSections.length || travel.length" class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <h3 class="mb-2 font-semibold" v-text="t('term.conditions')"/>
                    <div v-for="[label, key] in conditionSections" :key="key" class="mb-2 text-sm">
                        <p class="text-xs uppercase text-slate-400" v-text="t(`term.${label}`)"/>
                        <p class="text-slate-600 dark:text-slate-300" v-text="items(key).join(' · ')"/>
                    </div>
                    <div v-if="travel.length" class="text-sm">
                        <p class="text-xs uppercase text-slate-400" v-text="t('term.travel')"/>
                        <p class="text-slate-600 dark:text-slate-300" v-text="travel.map(travelLabel).join(' · ')"/>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3">
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <h3 class="mb-1 font-semibold">{{ t('term.applications') }} <span class="text-sm font-normal text-slate-400">({{ applications.length }})</span></h3>
                    <p class="mb-3 text-xs text-slate-500" v-text="t('term.aiHint')"/>
                    <p v-if="!applications.length" class="rounded-lg bg-slate-100 p-3 text-sm dark:bg-slate-900/50" v-text="t('term.noApplications')"/>
                    <table v-else class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-xs uppercase text-slate-400">
                                <th class="py-1" v-text="t('term.code')"/><th v-text="t('term.candidate')"/><th v-text="t('term.status')"/>
                                <th v-text="t('term.applicationDate')"/><th class="text-right" v-text="t('term.expectedSalary')"/>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="a in applications" :key="a.id" class="border-t border-slate-100 dark:border-slate-700">
                                <td class="py-2" v-text="a.code"/>
                                <td><Link :href="route('job-application.show', a.id)" class="font-medium text-sky-600 hover:underline">{{ a.full_name }}</Link></td>
                                <td><badge color="neutral">{{ applicationStatusLabels[a.status] ?? a.status }}</badge></td>
                                <td v-text="day(a.application_date)"/>
                                <td class="text-right" v-text="a.expected_salary != null ? money(a.expected_salary) : '-'"/>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <posting-form-modal v-model="showEdit" :posting="posting" :job-descriptions="jobDescriptions" :departments="departments"/>
    </app-layout>
</template>

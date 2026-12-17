<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue";
import {computed, ref} from "vue";
import {router} from "@inertiajs/vue3";
import axios from "axios";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import FileInput from "@/Components/Form/FileInput.vue";
import {useFormat} from "@/Stores/useFormat.js";
import ApplicationFormModal from "./Components/ApplicationFormModal.vue";
import InviteModal from "./Components/InviteModal.vue";
import ConcludeModal from "./Components/ConcludeModal.vue";
import InterviewDetailModal from "./Components/InterviewDetailModal.vue";
import StatusBadge from "./Components/StatusBadge.vue";
import ReferralBadge from "./Components/ReferralBadge.vue";
import Translates from "./translates";

const {t} = Translates();
const format = useFormat();

const props = defineProps({
    application: {type: Object, required: true},
    statusLabels: {type: Object, default: () => ({})},
    interviewStatusLabels: {type: Object, default: () => ({})},
    outcomeLabels: {type: Object, default: () => ({})},
    files: {type: Array, default: () => []},
    interviewTypes: {type: Array, default: () => []},
    invitationMethods: {type: Array, default: () => []},
    outcomeReasons: {type: Array, default: () => []},
    canInterview: {type: Boolean, default: true},
    sources: {type: Array, default: () => []},
    jobDescriptions: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
    customFields: {type: Array, default: () => []},
})

const wall = (value) => value ? String(value).slice(0, 19) : null
const day = (value) => value ? format.date(String(value).slice(0, 10)) : '-'
const employeeName = (e) => e?.employeeName ?? e?.name ?? ''

/* Personal data stays masked until asked for (every reveal is recorded) */
const sensitive = ref(null)
const revealing = ref(false)
const toggleSensitive = async () => {
    if (sensitive.value) { sensitive.value = null; return }
    revealing.value = true
    try {
        sensitive.value = (await axios.get(route('job-application.reveal', props.application.id))).data
    } finally {
        revealing.value = false
    }
}

const showEdit = ref(false)
const showInvite = ref(false)
const showDetail = ref(false)
const showConclude = ref(false)
const selectedId = ref(null)
const selected = computed(() => props.application.interviews.find(i => i.id === selectedId.value) ?? null)
const openInterview = (interview) => { selectedId.value = interview.id; showDetail.value = true }
const openConclude = (interview) => {
    selectedId.value = interview.id
    showDetail.value = false
    showConclude.value = true
}
const pendingInterview = computed(() => props.application.interviews.find(i => !i.outcome && i.status === 'scheduled') ?? null)

const customRows = computed(() => props.customFields
    .map(f => ({field: f, value: props.application.custom_values?.[f.key]}))
    .filter(r => r.value !== null && r.value !== undefined && r.value !== ''))
const displayCustom = (r) => r.field.type === 'boolean' ? (r.value ? t('term.yes') : t('term.no'))
    : (r.field.type === 'date' ? day(r.value) : r.value)

/* Files */
const uploadFile = (collection, files) => {
    const file = files?.[0]
    if (!file) return
    router.post(route('job-application.media.store', props.application.id), {collection, file}, {forceFormData: true, preserveScroll: true})
}
const removeFile = (file) => {
    if (confirm(t('action.deleteConfirm'))) router.delete(route('job-application.media.destroy', [props.application.id, file.id]), {preserveScroll: true})
}
const size = (bytes) => bytes > 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`
</script>

<template>
    <app-layout :title="application.full_name" :sub-title="`${application.code} · ${application.position_applied}`">
        <template #actionArea>
            <audit-trail-button model="job-application" :id="application.id"/>
            <simple-button type="route" :link="route('job-application.index')" color="neutral">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.back')"/>
            </simple-button>
            <simple-button color="blue" @click="showEdit = true">
                <font-awesome-icon icon="pen" class="mr-2"/>{{ t('action.edit') }}
            </simple-button>
            <simple-button v-if="pendingInterview" color="orange" @click="openConclude(pendingInterview)">
                <font-awesome-icon icon="circle-check" class="mr-2"/>{{ t('action.concludeInterview') }}
            </simple-button>
            <simple-button v-if="canInterview" color="green" @click="showInvite = true">
                <font-awesome-icon icon="calendar-plus" class="mr-2"/>{{ t('action.inviteCandidate') }}
            </simple-button>
        </template>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
            <!-- Candidate -->
            <div class="space-y-6 lg:col-span-2">
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <div class="mb-4 flex flex-wrap items-center gap-2">
                        <status-badge :status="application.status" :label="statusLabels[application.status]"/>
                        <referral-badge v-if="application.referrer" :name="employeeName(application.referrer)"/>
                    </div>

                    <dl class="grid grid-cols-3 gap-x-3 gap-y-2 text-sm">
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.position')"/><dd class="col-span-2" v-text="application.position_applied"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.department')"/><dd class="col-span-2" v-text="application.department?.name ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.source')"/><dd class="col-span-2" v-text="application.source?.name ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.applicationDate')"/><dd class="col-span-2" v-text="day(application.application_date)"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.birthDate')"/><dd class="col-span-2" v-text="day(application.birth_date)"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.educationLevel')"/><dd class="col-span-2" v-text="application.education_level ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.experienceYears')"/><dd class="col-span-2" v-text="application.experience_years ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.expectedSalary')"/><dd class="col-span-2" v-text="application.expected_salary != null ? Number(application.expected_salary).toLocaleString('tr-TR', {maximumFractionDigits: 2}) : '-'"/>
                        <template v-if="application.hired_employee">
                            <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.hiredEmployee')"/>
                            <dd class="col-span-2">
                                <a :href="route('employee-personal-info.index', application.hired_employee.id)" class="text-sky-600 hover:underline">
                                    {{ application.hired_employee.code }} · {{ application.hired_employee.name }}
                                </a>
                            </dd>
                        </template>
                    </dl>
                    <p v-if="application.notes" class="mt-3 whitespace-pre-line border-t border-slate-100 pt-3 text-sm text-slate-600 dark:border-slate-700 dark:text-slate-300" v-text="application.notes"/>
                </div>

                <!-- Contact and identity (KVKK) -->
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <div class="mb-3 flex items-center justify-between">
                        <h3 class="font-semibold text-slate-700 dark:text-slate-200">
                            <font-awesome-icon icon="lock" class="mr-2 text-slate-400"/>{{ t('term.contact') }}
                        </h3>
                        <simple-button size="sm" color="neutral" :loading="revealing" @click="toggleSensitive">
                            <font-awesome-icon :icon="sensitive ? 'xmark' : 'eye'" class="mr-2"/>{{ sensitive ? t('term.hide') : t('term.show') }}
                        </simple-button>
                    </div>
                    <dl class="grid grid-cols-3 gap-x-3 gap-y-2 text-sm">
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.nationalId')"/><dd class="col-span-2 font-mono" v-text="(sensitive ? sensitive.national_id : application.masked_national_id) ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.phone')"/><dd class="col-span-2 font-mono" v-text="(sensitive ? sensitive.phone : application.masked_phone) ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.email')"/><dd class="col-span-2 break-all font-mono" v-text="(sensitive ? sensitive.email : application.masked_email) ?? '-'"/>
                        <dt class="text-slate-500 dark:text-slate-300" v-text="t('term.address')"/><dd class="col-span-2 whitespace-pre-line" v-text="sensitive ? (sensitive.address ?? '-') : '••••••'"/>
                    </dl>
                    <p class="mt-3 text-xs text-slate-400" v-text="t('term.revealNote')"/>
                </div>

                <div v-if="customRows.length" class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <h3 class="mb-3 font-semibold text-slate-700 dark:text-slate-200" v-text="t('term.customFields')"/>
                    <dl class="grid grid-cols-3 gap-x-3 gap-y-2 text-sm">
                        <template v-for="r in customRows" :key="r.field.key">
                            <dt class="text-slate-500 dark:text-slate-300" v-text="r.field.label"/><dd class="col-span-2" v-text="displayCustom(r)"/>
                        </template>
                    </dl>
                </div>

                <!-- Files -->
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <h3 class="mb-3 font-semibold text-slate-700 dark:text-slate-200">
                        <font-awesome-icon icon="paperclip" class="mr-2 text-slate-400"/>{{ t('term.files') }}
                    </h3>
                    <p v-if="!files.length" class="text-sm text-slate-500 dark:text-slate-300" v-text="t('term.noFiles')"/>
                    <ul v-else class="divide-y divide-slate-100 text-sm dark:divide-slate-700">
                        <li v-for="file in files" :key="file.id" class="flex items-center justify-between gap-2 py-2">
                            <a :href="file.url" target="_blank" class="min-w-0 truncate text-sky-600 hover:underline">
                                <font-awesome-icon :icon="file.mime === 'application/pdf' ? 'file-pdf' : 'file'" class="mr-2"/>{{ file.name }}
                            </a>
                            <span class="flex shrink-0 items-center gap-2 text-xs text-slate-500 dark:text-slate-300">
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 dark:bg-slate-700" v-text="file.collection === 'cv' ? t('term.cv') : t('term.attachments')"/>
                                {{ size(file.size) }}
                                <button type="button" class="text-rose-500 hover:text-rose-700" @click="removeFile(file)"><font-awesome-icon icon="trash"/></button>
                            </span>
                        </li>
                    </ul>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        <div>
                            <p class="mb-1 text-xs text-slate-500 dark:text-slate-300" v-text="t('term.cv')"/>
                            <file-input accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" @change="uploadFile('cv', $event)"/>
                        </div>
                        <div>
                            <p class="mb-1 text-xs text-slate-500 dark:text-slate-300" v-text="t('term.attachments')"/>
                            <file-input accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" @change="uploadFile('attachments', $event)"/>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interviews -->
            <div class="lg:col-span-3">
                <div class="rounded-xl bg-white p-5 shadow-sm dark:bg-slate-800">
                    <h3 class="mb-4 font-semibold text-slate-700 dark:text-slate-200">
                        <font-awesome-icon icon="calendar-days" class="mr-2 text-slate-400"/>{{ t('term.interviews') }}
                        <span class="ml-1 text-sm font-normal text-slate-400">({{ application.interviews.length }})</span>
                    </h3>
                    <p v-if="!application.interviews.length" class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500 dark:text-slate-300 dark:bg-slate-900" v-text="t('term.noInterviews')"/>
                    <ul v-else class="space-y-2">
                        <li v-for="interview in application.interviews" :key="interview.id">
                            <button type="button" class="w-full rounded-lg border border-slate-200 p-3 text-left transition hover:border-sky-500 hover:bg-sky-50 dark:border-slate-600 dark:hover:bg-slate-700"
                                    @click="openInterview(interview)">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-semibold">
                                        {{ interview.type?.name ?? t('term.interviews') }}
                                        <span class="ml-2 font-normal text-slate-500 dark:text-slate-300">{{ format.dateTime(wall(interview.scheduled_at)) }}</span>
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <status-badge :status="interview.status" :label="interviewStatusLabels[interview.status]"/>
                                        <status-badge v-if="interview.outcome" :status="interview.outcome" :label="outcomeLabels[interview.outcome]"/>
                                    </span>
                                </div>
                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-300">
                                    <template v-if="interview.interviewers?.length">
                                        <font-awesome-icon icon="user-tie" class="mr-1"/>{{ interview.interviewers.map(employeeName).join(', ') }}
                                    </template>
                                    <template v-if="interview.location"> · {{ interview.location }}</template>
                                    <template v-if="interview.rating"> · <font-awesome-icon icon="star-half-stroke"/> {{ interview.rating }}/5</template>
                                </div>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <application-form-modal v-model="showEdit" :application="application" :sources="sources" :job-descriptions="jobDescriptions" :departments="departments" :employees="employees" :custom-fields="customFields"/>
        <invite-modal v-model="showInvite" :application="application" :invitation-methods="invitationMethods" :interview-types="interviewTypes" :employees="employees"/>
        <interview-detail-modal v-model="showDetail" :interview="selected" :interview-types="interviewTypes" :employees="employees"
                                :interview-status-labels="interviewStatusLabels" :outcome-labels="outcomeLabels" @conclude="openConclude"/>
        <conclude-modal v-model="showConclude" :interview="selected" :application="application" :invitation-methods="invitationMethods"
                        :interview-types="interviewTypes" :outcome-reasons="outcomeReasons" :departments="departments" :employees="employees"/>
    </app-layout>
</template>

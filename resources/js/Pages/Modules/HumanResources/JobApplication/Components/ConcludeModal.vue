<script setup>
import {computed, ref, watch} from "vue";
import {useForm} from "@inertiajs/vue3";
import axios from "axios";
import Modal from "@/Components/Modal/Modal.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import InterviewPlanFields from "./InterviewPlanFields.vue";
import Translates from "../translates";

/**
 * "Görüşmeyi Sonuçlandır": step 1 choose the outcome (cards), step 2 the
 * details of that outcome: reason (negative), next interview (new round) or
 * the employee data (hired).
 */
const {t} = Translates();

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    interview: {type: Object, default: null},
    application: {type: Object, required: true},
    invitationMethods: {type: Array, default: () => []},
    interviewTypes: {type: Array, default: () => []},
    outcomeReasons: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
})
const emit = defineEmits(['update:modelValue'])
const open = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})

const cards = [
    {outcome: 'negative', icon: 'xmark', color: 'text-rose-600 dark:text-rose-400', border: 'hover:border-rose-500'},
    {outcome: 'next_round', icon: 'calendar-plus', color: 'text-amber-600 dark:text-amber-400', border: 'hover:border-amber-500'},
    {outcome: 'hired', icon: 'user-check', color: 'text-emerald-600 dark:text-emerald-400', border: 'hover:border-emerald-500'},
]
const employmentTypes = ['fullTime', 'partTime', 'seasonal', 'intern', 'contracted', 'dailyWage', 'handicappedStaff', 'convictStaff']

const step = ref(1)
const blank = () => ({
    outcome: null, outcome_reason_id: null, outcome_note: '',
    next: {invitation_method_id: null, interview_type_id: null, scheduled_at: '', location: '', notes: '', interviewer_ids: []},
    hire: {code: '', department_id: null, employment_date: new Date().toISOString().slice(0, 10), employment_type: 'fullTime'},
})
const form = useForm(blank())

watch(open, (isOpen) => {
    if (!isOpen) return
    step.value = 1
    hireConflict.value = null
    form.defaults(blank()).reset()
    form.hire.department_id = props.application.department_id
    form.clearErrors()
})

const reasonOptions = computed(() => props.outcomeReasons.map(r => ({id: r.id, label: r.name})))
const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))
const typeOptions = computed(() => employmentTypes.map(k => ({id: k, label: t(`employmentTypes.${k}`)})))
const err = (path) => form.errors[path] ? [{$message: form.errors[path]}] : []

/* Uses the candidate's T.C. kimlik no as the employee code (read through the reveal endpoint, which is recorded) */
const loadingNationalId = ref(false)
const useNationalId = async () => {
    loadingNationalId.value = true
    try {
        const {data} = await axios.get(route('job-application.reveal', props.application.id))
        if (data.national_id) form.hire.code = data.national_id
    } finally {
        loadingNationalId.value = false
    }
}

/* A person who is already an employee (same T.C. no) cannot be hired again: reported as soon as "İşe Alım Yapıldı" is chosen */
const hireConflict = ref(null)
const checkingHire = ref(false)
const checkHire = async () => {
    hireConflict.value = null
    checkingHire.value = true
    try {
        hireConflict.value = (await axios.get(route('job-application.hire-check', props.application.id))).data.conflict
    } finally {
        checkingHire.value = false
    }
}

const choose = (outcome) => {
    form.outcome = outcome
    step.value = 2
    if (outcome === 'hired') checkHire()
}

/* The confirm button stays off until what the chosen outcome needs is filled in */
const filled = (v) => v !== null && v !== undefined && String(v).trim() !== ''
const canSubmit = computed(() => {
    if (form.processing) return false
    if (form.outcome === 'negative') return true
    if (form.outcome === 'next_round') return filled(form.next.invitation_method_id) && filled(form.next.interview_type_id) && filled(form.next.scheduled_at)
    if (form.outcome === 'hired') return !checkingHire.value && !hireConflict.value && filled(form.hire.code) && String(form.hire.code).length <= 25 && filled(form.hire.employment_date)
    return false
})

const submit = () => form
    .transform((data) => {
        const payload = {outcome: data.outcome, outcome_note: data.outcome_note}
        if (data.outcome === 'negative') payload.outcome_reason_id = data.outcome_reason_id
        if (data.outcome === 'next_round') payload.next = {...data.next, scheduled_at: data.next.scheduled_at ? data.next.scheduled_at.replace('T', ' ') : null}
        if (data.outcome === 'hired') payload.hire = data.hire
        return payload
    })
    .post(route('job-application-interview.conclude', props.interview.id), {
        preserveScroll: true,
        // Closed only when the record really was concluded; never on a silent failure
        onSuccess: (page) => {
            if (form.outcome === 'hired' && page.props.application?.status !== 'hired') {
                form.setError('outcome', t('conclude.notCompleted'))
                return
            }
            open.value = false
        },
    })
</script>

<template>
    <teleport to="body">
        <Modal v-model="open" :header="t('conclude.title')" :sub-header="`${application.full_name} · ${application.position_applied}`" size="2xl" closeable close-button>
            <Form full-size>
                <!-- Errors that belong to no field (e.g. already hired / already concluded) -->
                <p v-for="key in ['outcome', 'application', 'hire.national_id']" :key="key" v-show="form.errors[key]"
                   class="mb-3 rounded-lg bg-rose-50 p-3 text-sm text-rose-800 dark:bg-rose-900/30 dark:text-rose-200" v-text="form.errors[key]"/>

                <!-- Step 1: outcome cards -->
                <div v-if="step === 1">
                    <p class="mb-3 text-sm font-semibold text-slate-600 dark:text-slate-300" v-text="t('conclude.step1')"/>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <button v-for="c in cards" :key="c.outcome" type="button"
                                class="flex flex-col items-center gap-2 rounded-xl border-2 border-slate-200 p-5 text-center transition hover:bg-slate-50 dark:border-slate-500 dark:bg-slate-700/60 dark:hover:bg-slate-600"
                                :class="c.border" @click="choose(c.outcome)">
                            <font-awesome-icon :icon="c.icon" class="text-3xl" :class="c.color"/>
                            <span class="font-semibold text-slate-800 dark:text-slate-50" v-text="t(`conclude.${c.outcome}`)"/>
                            <span class="text-xs text-slate-600 dark:text-slate-300" v-text="t(`conclude.${c.outcome}Hint`)"/>
                        </button>
                    </div>
                </div>

                <!-- Step 2: details -->
                <div v-else>
                    <p class="mb-3 text-sm font-semibold text-slate-600 dark:text-slate-300">
                        <span v-text="t(`conclude.${form.outcome}`)"/>
                    </p>

                    <FormSection v-if="form.outcome === 'negative'" bg-less grid>
                        <input-group class="col-span-12" :label="t('term.outcomeReason')" :errors="err('outcome_reason_id')">
                            <select-input v-model="form.outcome_reason_id" :options="reasonOptions"/>
                        </input-group>
                    </FormSection>

                    <interview-plan-fields v-else-if="form.outcome === 'next_round'" :model="form.next" prefix="next."
                                           :errors="form.errors" with-method
                                           :invitation-methods="invitationMethods" :interview-types="interviewTypes" :employees="employees"/>

                    <FormSection v-else bg-less grid>
                        <div v-if="hireConflict" class="col-span-12 flex gap-3 rounded-lg border border-rose-300 bg-rose-50 p-3 text-sm font-medium text-rose-800 dark:border-rose-500/50 dark:bg-rose-900/30 dark:text-rose-200">
                            <font-awesome-icon icon="circle-exclamation" class="mt-0.5 text-lg"/>
                            <span v-text="hireConflict"/>
                        </div>
                        <p v-else class="col-span-12 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-200"
                           v-text="t('conclude.hireSummary', {name: application.full_name})"/>
                        <input-group class="col-span-6" :errors="err('hire.code')">
                            <template #label>
                                <span class="inline-flex items-center gap-2">
                                    {{ t('conclude.employeeCode') }}
                                    <button v-if="application.masked_national_id" type="button" :disabled="loadingNationalId"
                                            class="rounded bg-sky-100 px-2 py-0.5 text-xs font-semibold text-sky-800 transition hover:bg-sky-200 disabled:opacity-50 dark:bg-sky-900/50 dark:text-sky-200 dark:hover:bg-sky-800"
                                            :title="t('conclude.useNationalIdHint')" @click="useNationalId">
                                        <font-awesome-icon icon="address-card" class="mr-1"/>{{ t('conclude.useNationalId') }}
                                    </button>
                                </span>
                            </template>
                            <text-input v-model="form.hire.code" :maxlength="25"/>
                        </input-group>
                        <input-group class="col-span-6" :label="t('conclude.employmentDate')" :errors="err('hire.employment_date')">
                            <text-input input-type="date" v-model="form.hire.employment_date"/>
                        </input-group>
                        <input-group class="col-span-6" :label="t('term.department')" :errors="err('hire.department_id')">
                            <select-input v-model="form.hire.department_id" :options="departmentOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-6" :label="t('conclude.employmentType')" :errors="err('hire.employment_type')">
                            <select-input v-model="form.hire.employment_type" :options="typeOptions"/>
                        </input-group>
                    </FormSection>

                    <FormSection v-if="form.outcome !== 'next_round'" bg-less grid class="mt-2">
                        <input-group class="col-span-12" :label="t('term.outcomeNote')" :errors="err('outcome_note')">
                            <text-area-input v-model="form.outcome_note" :rows="2"/>
                        </input-group>
                    </FormSection>
                </div>
            </Form>
            <template #footer>
                <SimpleButton v-if="step === 2" :label="t('action.back')" color="neutral" @click="step = 1"/>
                <SimpleButton v-if="step === 2" :label="form.outcome === 'hired' ? t('action.confirmHire') : t('action.conclude')"
                              :color="form.outcome === 'negative' ? 'red' : 'green'" :loading="form.processing" :disabled="!canSubmit" @click="submit"/>
            </template>
        </Modal>
    </teleport>
</template>

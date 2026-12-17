<script setup>
import {computed, ref, watch} from "vue";
import {useForm} from "@inertiajs/vue3";
import Modal from "@/Components/Modal/Modal.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue";
import {useFormat} from "@/Stores/useFormat.js";
import StatusBadge from "./StatusBadge.vue";
import Translates from "../translates";

/**
 * Detail of one interview: the record the interviewers fill in after the
 * interview (notes, rating, status, interviewers) and the outcome once concluded.
 */
const {t} = Translates();
const format = useFormat();

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    interview: {type: Object, default: null},
    interviewTypes: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
    interviewStatusLabels: {type: Object, default: () => ({})},
    outcomeLabels: {type: Object, default: () => ({})},
})
const emit = defineEmits(['update:modelValue', 'conclude'])
const open = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})

const wall = (value) => value ? String(value).slice(0, 19) : null
const concluded = computed(() => !!props.interview?.outcome)

const form = useForm({interview_type_id: null, scheduled_at: '', location: '', notes: '', rating: null, status: 'scheduled', interviewer_ids: []})
watch(() => [open.value, props.interview], () => {
    const i = props.interview
    if (!open.value || !i) return
    form.defaults({
        interview_type_id: i.interview_type_id,
        scheduled_at: wall(i.scheduled_at)?.slice(0, 16) ?? '',
        location: i.location ?? '', notes: i.notes ?? '', rating: i.rating,
        status: i.status, interviewer_ids: (i.interviewers ?? []).map(e => e.id),
    }).reset()
    form.clearErrors()
}, {immediate: true})

const typeOptions = computed(() => props.interviewTypes.map(i => ({id: i.id, label: i.name})))
const employeeOptions = computed(() => props.employees.map(e => ({id: e.id, label: e.name})))
const statusOptions = computed(() => ['scheduled', 'cancelled', 'no_show'].map(s => ({id: s, label: props.interviewStatusLabels[s] ?? s})))
const ratingOptions = [1, 2, 3, 4, 5].map(n => ({id: n, label: `${n} / 5`}))
const err = (path) => form.errors[path] ? [{$message: form.errors[path]}] : []

const save = () => form
    .transform((data) => ({...data, scheduled_at: data.scheduled_at ? data.scheduled_at.replace('T', ' ') : null}))
    .put(route('job-application-interview.update', props.interview.id), {preserveScroll: true, onSuccess: () => { open.value = false }})
</script>

<template>
    <teleport to="body">
        <Modal v-model="open" :header="t('term.interviews')" :sub-header="interview?.type?.name" size="2xl" closeable close-button>
            <Form v-if="interview" full-size>
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <status-badge :status="interview.status" :label="interviewStatusLabels[interview.status]"/>
                    <status-badge v-if="interview.outcome" :status="interview.outcome" :label="outcomeLabels[interview.outcome]"/>
                    <span v-if="interview.invitation_method" class="text-xs text-slate-500 dark:text-slate-300">
                        {{ t('term.invitationMethod') }}: {{ interview.invitation_method.name }}
                        <template v-if="interview.invitation_delivery"> · {{ t('term.delivery') }}: {{ t(`term.deliveries.${interview.invitation_delivery}`) }}</template>
                    </span>
                </div>

                <!-- Outcome of a concluded interview -->
                <div v-if="concluded" class="mb-4 rounded-lg bg-slate-50 p-3 text-sm dark:bg-slate-800">
                    <div><b>{{ t('term.outcome') }}:</b> {{ outcomeLabels[interview.outcome] }}
                        <template v-if="interview.outcome_reason"> · {{ interview.outcome_reason.name }}</template>
                    </div>
                    <div v-if="interview.outcome_note" class="mt-1 whitespace-pre-line text-slate-600 dark:text-slate-300" v-text="interview.outcome_note"/>
                    <div class="mt-1 text-xs text-slate-500 dark:text-slate-300">
                        {{ format.dateTime(interview.concluded_at) }}<template v-if="interview.concluded_by"> · {{ interview.concluded_by.name }}</template>
                    </div>
                </div>

                <FormSection bg-less grid>
                    <input-group class="col-span-6" :label="t('term.interviewType')" :errors="err('interview_type_id')">
                        <select-input v-model="form.interview_type_id" :options="typeOptions"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.scheduledAt')" :errors="err('scheduled_at')">
                        <text-input input-type="datetime-local" v-model="form.scheduled_at"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.location')" :errors="err('location')">
                        <text-input v-model="form.location"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.interviewers')" :errors="err('interviewer_ids')">
                        <multi-select-input v-model="form.interviewer_ids" :options="employeeOptions" searchable/>
                    </input-group>
                    <input-group v-if="!concluded" class="col-span-6" :label="t('term.interviewStatus')" :errors="err('status')">
                        <select-input v-model="form.status" :options="statusOptions"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.rating')" :errors="err('rating')">
                        <select-input v-model="form.rating" :options="ratingOptions"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.notes')" :errors="err('notes')">
                        <text-area-input v-model="form.notes" :rows="5"/>
                    </input-group>
                </FormSection>
            </Form>
            <template #footer>
                <SimpleButton v-if="interview && !concluded" color="orange" @click="emit('conclude', interview)">
                    <font-awesome-icon icon="circle-check" class="mr-2"/>{{ t('action.concludeInterview') }}
                </SimpleButton>
                <SimpleButton :label="t('action.saveRecord')" color="green" :loading="form.processing" @click="save"/>
            </template>
        </Modal>
    </teleport>
</template>

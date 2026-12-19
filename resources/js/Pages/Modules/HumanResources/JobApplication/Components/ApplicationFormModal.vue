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
import FileInput from "@/Components/Form/FileInput.vue";
import CustomFieldInput from "@/Components/Form/CustomFieldInput.vue";
import MoneyInput from "@/Components/Form/MoneyInput.vue";
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue";
import {useFormat} from "@/Stores/useFormat.js";
import Translates from "../translates";

/**
 * Create / edit form of a job application. Personal data of an existing
 * application is loaded through the reveal endpoint (recorded in the audit
 * trail) so that saving never overwrites it with masked or empty values.
 */
const {t} = Translates();
const format = useFormat();

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    application: {type: Object, default: null},
    sources: {type: Array, default: () => []},
    jobDescriptions: {type: Array, default: () => []},
    jobPostings: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
    customFields: {type: Array, default: () => []},
})
const emit = defineEmits(['update:modelValue'])

const open = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})
const isEdit = computed(() => !!props.application)
const loadingSensitive = ref(false)

const today = () => new Date().toISOString().slice(0, 10)
const blank = () => ({
    first_name: '', last_name: '', job_posting_id: '', position_choice: null, position_applied: '', department_id: null, source_id: null,
    referrer_employee_id: null, application_date: today(), birth_date: null, education_level: '',
    experience_years: null, expected_salary: null, notes: '', national_id: '', phone: '', email: '', address: '',
    custom_values: {}, cv: null, attachments: [],
})
const form = useForm(blank())

const employeeOptions = computed(() => props.employees.map(e => ({id: e.id, label: e.name})))
const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))
const OTHER = 'other'
// The position comes from the job descriptions; "Diğer" lets the user type a free text instead
const positionOptions = computed(() => {
    const list = props.jobDescriptions.map(j => ({id: j.id, label: j.code ? `${j.name} (${j.code})` : j.name}))
    const current = props.application?.job_description
    if (current && !list.some(o => o.id === current.id)) list.push({id: current.id, label: current.name})
    return [...list, {id: OTHER, label: t('term.positionOther')}]
})
const onPosition = (choice) => {
    const description = props.jobDescriptions.find(j => j.id === choice)
    if (description?.department_id && !form.department_id) form.department_id = description.department_id
}
// An application is either for an open job posting (which fixes the position) or goes to the pool
const postingOptions = computed(() => {
    const list = props.jobPostings.map(p => ({id: p.id, label: `${p.code} · ${p.title}`}))
    const current = props.application?.job_posting
    if (current && !list.some(o => o.id === current.id)) list.push({id: current.id, label: `${current.code} · ${current.title}`})
    return [{id: '', label: t('term.noPosting')}, ...list]
})
const onPosting = (id) => {
    const posting = props.jobPostings.find(p => p.id === id)
    if (!posting) return
    form.position_choice = posting.job_description_id
    onPosition(posting.job_description_id)
    if (posting.department_id) form.department_id = posting.department_id
}
const sourceOptions = computed(() => props.sources.map(s => ({id: s.id, label: s.name})))
const err = (path) => form.errors[path] ? [{$message: form.errors[path]}] : []

watch(open, async (isOpen) => {
    if (!isOpen) return
    form.clearErrors()
    if (!props.application) {
        form.defaults(blank()).reset()
        return
    }
    const a = props.application
    form.defaults({
        ...blank(),
        first_name: a.first_name, last_name: a.last_name,
        job_posting_id: a.job_posting_id ?? '',
        position_choice: a.job_description_id ?? OTHER, position_applied: a.job_description_id ? '' : a.position_applied,
        department_id: a.department_id, source_id: a.source_id, referrer_employee_id: a.referrer_employee_id,
        application_date: format.toInputDate(String(a.application_date).slice(0, 10)),
        birth_date: a.birth_date ? String(a.birth_date).slice(0, 10) : null,
        education_level: a.education_level ?? '', experience_years: a.experience_years, expected_salary: a.expected_salary,
        notes: a.notes ?? '', custom_values: {...(a.custom_values ?? {})},
    }).reset()
    loadingSensitive.value = true
    try {
        const {data} = await axios.get(route('job-application.reveal', a.id))
        form.national_id = data.national_id ?? ''
        form.phone = data.phone ?? ''
        form.email = data.email ?? ''
        form.address = data.address ?? ''
    } finally {
        loadingSensitive.value = false
    }
})

const payload = ({position_choice, ...data}) => position_choice === OTHER || position_choice === null
    ? {...data, job_description_id: null}
    : {...data, job_description_id: position_choice, position_applied: ''}

const submit = () => {
    const done = {preserveScroll: true, onSuccess: () => { open.value = false }}
    if (isEdit.value) {
        form.transform(({cv, attachments, ...data}) => payload(data)).put(route('job-application.update', props.application.id), done)
    } else {
        form.transform((data) => ({...payload(data), cv: data.cv ?? undefined})).post(route('job-application.store'), {...done, forceFormData: true})
    }
}
</script>

<template>
    <teleport to="body">
        <Modal v-model="open" :header="isEdit ? t('action.edit') : t('action.newApplication')" size="3xl" closeable close-button>
            <Form full-size>
                <FormSection bg-less grid>
                    <input-group class="col-span-6" :label="t('term.firstName')" :errors="err('first_name')">
                        <text-input v-model="form.first_name"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.lastName')" :errors="err('last_name')">
                        <text-input v-model="form.last_name"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.jobPosting')" :errors="err('job_posting_id')">
                        <select-input v-model="form.job_posting_id" :options="postingOptions" searchable @update:model-value="onPosting"/>
                    </input-group>
                    <input-group :class="form.position_choice === OTHER ? 'col-span-6' : 'col-span-12'" :label="t('term.position')" :errors="[...err('job_description_id'), ...(form.position_choice === OTHER ? [] : err('position_applied'))]">
                        <select-input v-model="form.position_choice" :options="positionOptions" searchable :disabled="!!form.job_posting_id" @update:model-value="onPosition"/>
                    </input-group>
                    <input-group v-if="form.position_choice === OTHER" class="col-span-6" :label="t('term.positionOtherText')" :errors="err('position_applied')">
                        <text-input v-model="form.position_applied"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.department')" :errors="err('department_id')">
                        <select-input v-model="form.department_id" :options="departmentOptions" searchable/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.applicationDate')" :errors="err('application_date')">
                        <text-input input-type="date" v-model="form.application_date"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.source')" :errors="err('source_id')">
                        <select-input v-model="form.source_id" :options="sourceOptions"/>
                    </input-group>
                    <input-group class="col-span-6" :errors="err('referrer_employee_id')">
                        <template #label>
                            <span class="inline-flex items-center gap-1">
                                {{ t('term.referrer') }}
                                <field-info-button :title="t('term.referrer')" :text="t('term.referrerHint')"/>
                            </span>
                        </template>
                        <select-input v-model="form.referrer_employee_id" :options="employeeOptions" searchable/>
                    </input-group>

                    <div class="col-span-12 border-t border-slate-200 dark:border-slate-600 pt-3">
                        <h4 class="font-semibold text-slate-700 dark:text-slate-200" v-text="t('term.contact')"/>
                        <p class="text-xs text-slate-400" v-text="t('term.contactHint')"/>
                    </div>
                    <input-group class="col-span-4" :label="t('term.nationalId')" :errors="err('national_id')">
                        <text-input v-model="form.national_id" :disabled="loadingSensitive" :maxlength="11"/>
                    </input-group>
                    <input-group class="col-span-4" :label="t('term.phone')" :errors="err('phone')">
                        <text-input v-model="form.phone" :disabled="loadingSensitive"/>
                    </input-group>
                    <input-group class="col-span-4" :label="t('term.email')" :errors="err('email')">
                        <text-input v-model="form.email" :disabled="loadingSensitive"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.address')" :errors="err('address')">
                        <text-area-input v-model="form.address" :rows="2" :disabled="loadingSensitive"/>
                    </input-group>

                    <input-group class="col-span-3" :label="t('term.birthDate')" :errors="err('birth_date')">
                        <text-input input-type="date" v-model="form.birth_date"/>
                    </input-group>
                    <input-group class="col-span-3" :label="t('term.educationLevel')" :errors="err('education_level')">
                        <text-input v-model="form.education_level"/>
                    </input-group>
                    <input-group class="col-span-3" :label="t('term.experienceYears')" :errors="err('experience_years')">
                        <text-input input-type="number" step="0.5" v-model="form.experience_years"/>
                    </input-group>
                    <input-group class="col-span-3" :label="t('term.expectedSalary')" :errors="err('expected_salary')">
                        <money-input v-model="form.expected_salary"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.notes')" :errors="err('notes')">
                        <text-area-input v-model="form.notes" :rows="2"/>
                    </input-group>

                    <template v-if="customFields.length">
                        <div class="col-span-12 border-t border-slate-200 dark:border-slate-600 pt-3">
                            <h4 class="font-semibold text-slate-700 dark:text-slate-200" v-text="t('term.customFields')"/>
                        </div>
                        <div v-for="field in customFields" :key="field.key" class="col-span-6">
                            <custom-field-input :field="field" v-model="form.custom_values[field.key]" :error="form.errors[`custom_values.${field.key}`]"/>
                        </div>
                    </template>

                    <template v-if="!isEdit">
                        <input-group class="col-span-6" :label="t('term.cv')" :errors="err('cv')">
                            <file-input accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" @change="form.cv = $event?.[0] ?? null"/>
                        </input-group>
                        <input-group class="col-span-6" :label="t('term.attachments')" :errors="err('attachments')">
                            <file-input multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" @change="form.attachments = $event ?? []"/>
                        </input-group>
                    </template>
                </FormSection>
            </Form>
            <template #footer>
                <SimpleButton :label="t('action.saveRecord')" color="green" :loading="form.processing" :disabled="loadingSensitive" @click="submit"/>
            </template>
        </Modal>
    </teleport>
</template>

<script setup>
import {computed, watch} from "vue";
import {useForm} from "@inertiajs/vue3";
import Modal from "@/Components/Modal/Modal.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import TextListInput from "@/Components/Form/TextListInput.vue";
import MoneyInput from "@/Components/Form/MoneyInput.vue";
import Translates from "../translates";

/** Create / edit form of a job posting. The position's own data (requirements, hours, pay) comes from its job description. */
const {t} = Translates();

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    posting: {type: Object, default: null},
    jobDescriptions: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
})
const emit = defineEmits(['update:modelValue'])

const open = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})
const isEdit = computed(() => !!props.posting)

const blank = () => ({
    title: '', job_description_id: null, department_id: null, headcount: 1, opens_at: null, closes_at: null,
    work_location: '', description: '', extra_requirements: [], salary_min: null, salary_max: null,
})
const form = useForm(blank())

const day = (value) => value ? String(value).slice(0, 10) : null
const err = (path) => form.errors[path] ? [{$message: form.errors[path]}] : []
const descriptionOptions = computed(() => props.jobDescriptions.map(j => ({id: j.id, label: j.code ? `${j.name} (${j.code})` : j.name})))
const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))
const selectedDescription = computed(() => props.jobDescriptions.find(j => j.id === form.job_description_id) ?? null)
const money = (v) => v == null ? '…' : new Intl.NumberFormat('tr-TR', {maximumFractionDigits: 0}).format(v)

const onDescription = (id) => {
    const description = props.jobDescriptions.find(j => j.id === id)
    if (description?.department_id && !form.department_id) form.department_id = description.department_id
    if (description && !form.title) form.title = description.name
}

watch(open, (isOpen) => {
    if (!isOpen) return
    form.clearErrors()
    const p = props.posting
    form.defaults(p ? {
        title: p.title, job_description_id: p.job_description_id, department_id: p.department_id, headcount: p.headcount,
        opens_at: day(p.opens_at), closes_at: day(p.closes_at), work_location: p.work_location ?? '', description: p.description ?? '',
        extra_requirements: [...(p.extra_requirements ?? [])], salary_min: p.salary_min, salary_max: p.salary_max,
    } : blank()).reset()
})

const submit = () => {
    const done = {preserveScroll: true, onSuccess: () => { open.value = false }}
    form.transform((data) => ({...data, salary_min: data.salary_min === '' ? null : data.salary_min, salary_max: data.salary_max === '' ? null : data.salary_max}))
    if (isEdit.value) {
        form.put(route('job-posting.update', props.posting.id), done)
    } else {
        form.post(route('job-posting.store'), done)
    }
}
</script>

<template>
    <teleport to="body">
        <Modal v-model="open" :header="isEdit ? t('action.edit') : t('action.newPosting')" size="3xl" closeable close-button>
            <Form full-size>
                <FormSection bg-less grid>
                    <input-group class="col-span-12" :label="t('term.position')" :errors="err('job_description_id')">
                        <select-input v-model="form.job_description_id" :options="descriptionOptions" searchable @update:model-value="onDescription"/>
                    </input-group>

                    <div v-if="selectedDescription" class="col-span-12 rounded-lg bg-slate-100 p-3 text-xs text-slate-600 dark:bg-slate-700 dark:text-slate-200">
                        <span class="font-semibold" v-text="t('term.inheritedInfo')"/>:
                        <span v-text="`${t('term.salary')}: ${selectedDescription.salary_min != null || selectedDescription.salary_max != null ? money(selectedDescription.salary_min) + ' – ' + money(selectedDescription.salary_max) : '-'}`"/>
                        ·
                        <span v-text="`${t('term.shift')}: ${selectedDescription.is_shift_work ? (selectedDescription.shift_details || t('term.yes')) : t('term.no')}`"/>
                    </div>

                    <input-group class="col-span-8" :label="t('term.title')" :errors="err('title')">
                        <text-input v-model="form.title"/>
                    </input-group>
                    <input-group class="col-span-4" :label="t('term.headcount')" :errors="err('headcount')">
                        <text-input input-type="number" min="1" v-model="form.headcount"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.department')" :errors="err('department_id')">
                        <select-input v-model="form.department_id" :options="departmentOptions" searchable/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.workLocation')" :errors="err('work_location')">
                        <text-input v-model="form.work_location"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.opensAt')" :errors="err('opens_at')">
                        <text-input input-type="date" v-model="form.opens_at"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.closesAt')" :errors="err('closes_at')">
                        <text-input input-type="date" v-model="form.closes_at"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.salaryMin')" :errors="err('salary_min')">
                        <money-input v-model="form.salary_min"/>
                    </input-group>
                    <input-group class="col-span-6" :label="t('term.salaryMax')" :errors="err('salary_max')">
                        <money-input v-model="form.salary_max"/>
                    </input-group>
                    <p class="col-span-12 -mt-2 text-xs text-slate-500" v-text="t('term.salaryHelp')"/>
                    <input-group class="col-span-12" :label="t('term.description')" :errors="err('description')">
                        <text-area-input v-model="form.description" rows="4"/>
                    </input-group>
                    <input-group class="col-span-12" :label="t('term.extraRequirements')" :errors="err('extra_requirements')">
                        <text-list-input v-model="form.extra_requirements" :rows="3"/>
                        <p class="mt-1 text-xs text-slate-500" v-text="t('term.extraRequirementsHelp')"/>
                    </input-group>
                </FormSection>
            </Form>
            <template #footer>
                <simple-button color="green" :label="t('action.save')" :loading="form.processing" @click="submit"/>
            </template>
        </Modal>
    </teleport>
</template>

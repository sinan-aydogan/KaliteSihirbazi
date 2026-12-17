<script setup>
import {computed} from "vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue";
import Translates from "../translates";

/** Interview fields shared by "Görüşmeye Çağır" and the next-round step of concluding. `model` is mutated in place. */
const {t} = Translates();

const props = defineProps({
    model: {type: Object, required: true},
    errors: {type: Object, default: () => ({})},
    prefix: {type: String, default: ''},
    interviewTypes: {type: Array, default: () => []},
    invitationMethods: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
    withMethod: {type: Boolean, default: false},
})

const err = (field) => props.errors[props.prefix + field] ? [{$message: props.errors[props.prefix + field]}] : []
const typeOptions = computed(() => props.interviewTypes.map(i => ({id: i.id, label: i.name})))
const methodOptions = computed(() => props.invitationMethods.map(i => ({id: i.id, label: i.name})))
const employeeOptions = computed(() => props.employees.map(e => ({id: e.id, label: e.name})))
</script>

<template>
    <FormSection bg-less grid>
        <input-group v-if="withMethod" class="col-span-12" :label="t('term.invitationMethod')" :errors="err('invitation_method_id')">
            <select-input v-model="model.invitation_method_id" :options="methodOptions"/>
        </input-group>
        <input-group class="col-span-6" :label="t('term.interviewType')" :errors="err('interview_type_id')">
            <select-input v-model="model.interview_type_id" :options="typeOptions"/>
        </input-group>
        <input-group class="col-span-6" :label="t('term.scheduledAt')" :errors="err('scheduled_at')">
            <text-input input-type="datetime-local" v-model="model.scheduled_at"/>
        </input-group>
        <input-group class="col-span-12" :label="t('term.location')" :errors="err('location')">
            <text-input v-model="model.location"/>
        </input-group>
        <input-group class="col-span-12" :label="t('term.interviewers')" :errors="err('interviewer_ids')">
            <multi-select-input v-model="model.interviewer_ids" :options="employeeOptions" searchable/>
        </input-group>
        <input-group class="col-span-12" :label="t('term.notes')" :errors="err('notes')">
            <text-area-input v-model="model.notes" :rows="2"/>
        </input-group>
    </FormSection>
</template>

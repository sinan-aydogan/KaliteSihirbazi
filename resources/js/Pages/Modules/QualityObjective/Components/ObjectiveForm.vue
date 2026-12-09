<script setup>
import {computed} from "vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Translates from "../translates"

const {t} = Translates()

const show = defineModel({type: Boolean, default: false})
const props = defineProps({
    form: Object,
    indicators: {type: Array, default: () => []},
    frequencies: {type: Array, default: () => []},
    statuses: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
})
const emit = defineEmits(['submit'])

const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))
const directionOptions = computed(() => [{id: 'higher', label: t('term.higher')}, {id: 'lower', label: t('term.lower')}])
const indicator = computed(() => props.indicators.find(i => i.id === props.form.indicator))
const errorsOf = (key) => props.form.errors[key] ? [{$message: props.form.errors[key]}] : []

// Picking a system indicator fills in its unit and usual direction (only on the user's own pick)
const chooseIndicator = (value) => {
    props.form.indicator = value
    const chosen = props.indicators.find(i => i.id === value)
    if (chosen && value !== 'manual') {
        props.form.unit = chosen.unit
        props.form.direction = chosen.direction
    }
}
</script>

<template>
    <teleport to="body">
        <Modal v-model="show" :header="form.id ? t('title.updatePage.title') : t('title.createPage.title')"
               :sub-header="form.id ? t('title.updatePage.subTitle') : t('title.createPage.subTitle')" closeable close-button max-width="3xl">
            <Form full-size>
                <FormSection bg-less grid>
                    <input-group class="col-span-12" labelFor="title" :label="t('term.title')" :errors="errorsOf('title')">
                        <text-input v-model="form.title"/>
                    </input-group>
                    <input-group class="col-span-12" labelFor="description" :label="t('term.description')">
                        <text-area-input v-model="form.description"/>
                    </input-group>
                    <input-group class="col-span-6" labelFor="department_id" :label="t('term.department')">
                        <select-input v-model="form.department_id" :options="departmentOptions" searchable/>
                    </input-group>
                    <input-group class="col-span-6" labelFor="owner_id" :label="t('term.owner')" :errors="errorsOf('owner_id')">
                        <select-input v-model="form.owner_id" :options="userOptions" searchable/>
                    </input-group>
                    <input-group class="col-span-12" labelFor="indicator" :label="t('term.indicator')" :errors="errorsOf('indicator')">
                        <select-input :model-value="form.indicator" @update:model-value="chooseIndicator" :options="indicators" searchable/>
                    </input-group>
                    <p class="col-span-12 text-xs text-slate-400 -mt-1" v-text="indicator?.id === 'manual' ? t('term.manualHint') : t('term.autoHint')"/>
                    <input-group class="col-span-4" labelFor="direction" :label="t('term.direction')" :errors="errorsOf('direction')">
                        <select-input v-model="form.direction" :options="directionOptions"/>
                    </input-group>
                    <input-group class="col-span-2" labelFor="unit" :label="t('term.unit')">
                        <text-input v-model="form.unit"/>
                    </input-group>
                    <input-group class="col-span-3" labelFor="baseline" :label="t('term.baseline')" :errors="errorsOf('baseline')">
                        <text-input input-type="number" v-model="form.baseline"/>
                    </input-group>
                    <input-group class="col-span-3" labelFor="target" :label="t('term.target')" :errors="errorsOf('target')">
                        <text-input input-type="number" v-model="form.target"/>
                    </input-group>
                    <input-group class="col-span-4" labelFor="frequency" :label="t('term.frequency')" :errors="errorsOf('frequency')">
                        <select-input v-model="form.frequency" :options="frequencies"/>
                    </input-group>
                    <input-group class="col-span-4" labelFor="start_date" :label="t('term.startDate')" :errors="errorsOf('start_date')">
                        <text-input input-type="date" v-model="form.start_date"/>
                    </input-group>
                    <input-group class="col-span-4" labelFor="end_date" :label="t('term.endDate')" :errors="errorsOf('end_date')">
                        <text-input input-type="date" v-model="form.end_date"/>
                    </input-group>
                    <input-group class="col-span-12" labelFor="plan" :label="t('term.plan')">
                        <text-area-input v-model="form.plan"/>
                    </input-group>
                    <input-group v-if="form.id" class="col-span-6" labelFor="status" :label="t('term.status')" :errors="errorsOf('status')">
                        <select-input v-model="form.status" :options="statuses"/>
                    </input-group>
                </FormSection>
            </Form>
            <template #footer>
                <SimpleButton :label="t(form.id ? 'action.edit' : 'action.addNew')" color="green" @click="emit('submit')" :loading="form.processing"/>
            </template>
        </Modal>
    </teleport>
</template>

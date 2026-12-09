<script setup>
import {computed, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import AppLayout from "@/Layouts/AppLayout.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import Translates from "./translates"

const {t} = Translates()

const props = defineProps({
    criteria: {type: Array, default: () => []},
})

const activeWeight = computed(() => props.criteria.filter(c => c.is_active).reduce((a, c) => a + c.weight, 0))
const share = (criterion) => criterion.is_active && activeWeight.value ? Math.round(criterion.weight / activeWeight.value * 1000) / 10 : 0

const showModal = ref(false)
const form = useForm({id: null, name: '', description: '', weight: 10, is_active: true, sort_order: 0})
const errorsOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []

const openCreate = () => {
    form.reset()
    form.clearErrors()
    form.sort_order = props.criteria.length
    showModal.value = true
}
const openEdit = (criterion) => {
    form.clearErrors()
    Object.assign(form, {
        id: criterion.id,
        name: criterion.name,
        description: criterion.description ?? '',
        weight: criterion.weight,
        is_active: criterion.is_active,
        sort_order: criterion.sort_order,
    })
    showModal.value = true
}
const submit = () => {
    const options = {preserveScroll: true, onSuccess: () => showModal.value = false}
    form.id
        ? form.put(route('supplier-evaluation.criteria.update', form.id), options)
        : form.post(route('supplier-evaluation.criteria.store'), options)
}
const remove = (criterion) => {
    if (confirm(`"${criterion.name}" silinsin mi?`)) {
        router.delete(route('supplier-evaluation.criteria.destroy', criterion.id), {preserveScroll: true})
    }
}
const toggle = (criterion) => {
    router.put(route('supplier-evaluation.criteria.update', criterion.id), {...criterion, is_active: !criterion.is_active}, {preserveScroll: true})
}
</script>

<template>
    <app-layout :title="t('term.criteria')" :sub-title="t('term.criteriaSub')">
        <template #actionArea>
            <simple-button type="route" :link="route('supplier.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
            <simple-button color="green" @click="openCreate">
                <font-awesome-icon icon="plus" class="mr-2"/>
                <span v-text="t('action.addCriterion')"/>
            </simple-button>
        </template>

        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2 w-12" v-text="t('term.sortOrder')"/>
                    <th class="px-2 pb-2" v-text="t('term.criterion')"/>
                    <th class="px-2 pb-2 w-24" v-text="t('term.weight')"/>
                    <th class="px-2 pb-2 w-24">%</th>
                    <th class="px-2 pb-2 w-20" v-text="t('term.active')"/>
                    <th class="px-2 pb-2 w-20"></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="criterion in criteria" :key="criterion.id" class="border-t border-slate-200 dark:border-slate-500" :class="criterion.is_active ? '' : 'opacity-50'">
                    <td class="px-2 py-2">{{ criterion.sort_order }}</td>
                    <td class="px-2 py-2">
                        <div class="font-medium">{{ criterion.name }}</div>
                        <div class="text-xs text-slate-400">{{ criterion.description }}</div>
                    </td>
                    <td class="px-2 py-2">{{ criterion.weight }}</td>
                    <td class="px-2 py-2">{{ share(criterion) }}</td>
                    <td class="px-2 py-2">
                        <input type="checkbox" :checked="criterion.is_active" @change="toggle(criterion)" class="rounded"/>
                    </td>
                    <td class="px-2 py-2 text-right whitespace-nowrap">
                        <font-awesome-icon icon="pen-to-square" class="cursor-pointer text-sky-600 mr-3" @click="openEdit(criterion)"/>
                        <font-awesome-icon icon="trash-can" class="cursor-pointer text-rose-600" @click="remove(criterion)"/>
                    </td>
                </tr>
                <tr v-if="!criteria.length">
                    <td colspan="6" class="text-center py-4 text-slate-400" v-text="t('term.noRecords')"/>
                </tr>
                </tbody>
            </table>
            <p class="text-xs text-slate-400 mt-4">
                {{ t('term.weightTotal') }}: <b>{{ activeWeight }}</b>. {{ t('term.weightHint') }} {{ t('term.gradeHint') }}
            </p>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="t('term.criterion')" closeable close-button max-width="xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="name" :label="t('term.criterion')" :errors="errorsOf('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" :label="t('term.description')" :errors="errorsOf('description')">
                            <text-area-input v-model="form.description"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="weight" :label="t('term.weight')" :errors="errorsOf('weight')">
                            <text-input input-type="number" v-model="form.weight"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="sort_order" :label="t('term.sortOrder')" :errors="errorsOf('sort_order')">
                            <text-input input-type="number" v-model="form.sort_order"/>
                        </input-group>
                        <label class="col-span-12 flex items-center gap-2 text-sm">
                            <input type="checkbox" v-model="form.is_active" class="rounded"/>
                            <span v-text="t('term.active')"/>
                        </label>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.update')" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

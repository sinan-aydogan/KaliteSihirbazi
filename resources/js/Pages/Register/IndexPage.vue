<script setup>
import {computed, defineAsyncComponent, onMounted, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import AppLayout from "@/Layouts/AppLayout.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Table from "@/Components/Table/Table.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"
import RegisterForm from "./Components/RegisterForm.vue"
import {badgeClass, blankForm, display, formFromRecord} from "./Components/registerUtils"

const props = defineProps({
    register: Object,
    tableData: {type: Object, default: () => ({})},
    extra: {type: Object, default: () => ({})},
})

/* Panels above the table (Pages/Register/Extensions/*.vue) */
const modules = import.meta.glob('./Extensions/*.vue')
const panels = computed(() => (props.register.indexExtensions ?? [])
    .filter(name => modules[`./Extensions/${name}.vue`])
    .map(name => ({name, component: defineAsyncComponent(modules[`./Extensions/${name}.vue`])})))

const tableFields = computed(() => props.register.fields.filter(f => f.inTable))
const headers = computed(() => [
    ...(props.register.fields.some(f => f.key === 'code') ? [] : [{id: 'code', label: 'Kod'}]),
    ...tableFields.value.map(f => ({id: f.key, label: f.label})),
])
const fieldOf = (key) => props.register.fields.find(f => f.key === key)

const showModal = ref(false)
const form = useForm(blankForm(props.register.fields))
const openCreate = () => {
    form.defaults(blankForm(props.register.fields))
    form.reset()
    form.clearErrors()
    showModal.value = true
}
const openEdit = (id) => {
    axios.get(route(`${props.register.key}.edit`, id)).then(({data}) => {
        form.clearErrors()
        Object.assign(form, formFromRecord(props.register.fields, data))
        showModal.value = true
    })
}
const submit = () => {
    const options = {preserveScroll: true, onSuccess: () => showModal.value = false}
    form.id ? form.put(route(`${props.register.key}.update`, form.id), options) : form.post(route(`${props.register.key}.store`), options)
}
const remove = (id) => {
    if (confirm(`Bu ${props.register.singular.toLocaleLowerCase('tr-TR')} kaydı silinsin mi?`)) {
        router.delete(route(`${props.register.key}.destroy`, id), {preserveScroll: true})
    }
}
// "?new=1" (e.g. a start page shortcut) opens the form right away
onMounted(() => {
    const url = new URL(window.location.href)
    if (url.searchParams.get('new') !== '1') return
    // Other parameters named after fields fill the form (e.g. a lesson learned from a CAPA)
    const prefill = {}
    props.register.fields.forEach(f => {
        if (url.searchParams.has(f.key)) prefill[f.key] = url.searchParams.get(f.key)
    })
    window.history.replaceState(window.history.state, '', url.pathname)
    if (props.register.can.create) {
        openCreate()
        Object.assign(form, prefill)
    }
})
const open = (row) => router.visit(route(`${props.register.key}.show`, row.id))
</script>

<template>
    <app-layout :title="register.title" :sub-title="register.subtitle">
        <template #actionArea>
            <help-button v-if="register.help" :title="`${register.title} — Nasıl Çalışır?`">
                <div v-html="register.help"/>
            </help-button>
        </template>

        <component v-for="panel in panels" :key="panel.name" :is="panel.component" :register="register" :extra="extra" class="mb-6"/>

        <Table
            :data="tableData"
            :headers="headers"
            @edit="openEdit($event.id)"
            @delete="remove($event.id)"
            :edit-action="register.can.update"
            :delete-action="register.can.delete"
            :custom-actions="[{action: open, color: 'blue', icon: 'eye', label: 'Detay'}]"
        >
            <template #code="{props: row}">
                <span class="text-sky-600 cursor-pointer hover:underline whitespace-nowrap" @click="open(row)">{{ row.code ?? row.id }}</span>
            </template>
            <template v-for="f in tableFields" :key="f.key" #[f.key]="{props: row}">
                <span v-if="badgeClass(f, row)" class="px-2 py-0.5 rounded text-xs whitespace-nowrap" :class="badgeClass(f, row)">{{ display(f, row) }}</span>
                <span v-else-if="f.key === register.titleField" class="text-sky-600 cursor-pointer hover:underline" @click="open(row)">{{ display(f, row) }}</span>
                <span v-else>{{ display(f, row) || '-' }}</span>
            </template>

            <template #actionArea>
                <simple-button v-if="register.can.create" @click="openCreate" color="green">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    Yeni {{ register.singular }}
                </simple-button>
            </template>
        </Table>

        <register-form v-model="showModal" :form="form" :register="register" @submit="submit"/>
    </app-layout>
</template>

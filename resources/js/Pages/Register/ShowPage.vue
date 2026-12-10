<script setup>
import {computed, defineAsyncComponent, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import AppLayout from "@/Layouts/AppLayout.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue"
import RegisterForm from "./Components/RegisterForm.vue"
import {badgeClass, display, formFromRecord} from "./Components/registerUtils"

const props = defineProps({
    register: Object,
    record: Object,
    extra: {type: Object, default: () => ({})},
})

/* Detail page extensions of this register (Pages/Register/Extensions/*.vue) */
const modules = import.meta.glob('./Extensions/*.vue')
const extensions = computed(() => props.register.extensions
    .map(name => modules[`./Extensions/${name}.vue`] ? {name, component: defineAsyncComponent(modules[`./Extensions/${name}.vue`])} : null)
    .filter(Boolean))

// Workflow panels (meta.extensionsOnTop) come before the record's fields
const onTop = (ext) => (props.register.meta?.extensionsOnTop ?? []).includes(ext.name)
const topExtensions = computed(() => extensions.value.filter(onTop))
const bottomExtensions = computed(() => extensions.value.filter(e => !onTop(e)))

const title = computed(() => {
    const field = props.register.fields.find(f => f.key === props.register.titleField)
    return (field ? display(field, props.record) : props.record[props.register.titleField]) || props.record.code
})
const groups = computed(() => {
    const list = []
    props.register.fields.forEach(f => {
        const name = f.section ?? 'Genel'
        let group = list.find(g => g.name === name)
        if (!group) list.push(group = {name, fields: []})
        group.fields.push(f)
    })
    return list
})

const showModal = ref(false)
const form = useForm(formFromRecord(props.register.fields, props.record))
const openEdit = () => {
    Object.assign(form, formFromRecord(props.register.fields, props.record))
    form.clearErrors()
    showModal.value = true
}
const submit = () => form.put(route(`${props.register.key}.update`, props.record.id), {preserveScroll: true, onSuccess: () => showModal.value = false})
const remove = () => {
    if (confirm('Bu kayıt silinsin mi?')) router.delete(route(`${props.register.key}.destroy`, props.record.id))
}
</script>

<template>
    <app-layout :title="(record.code ? record.code + ' — ' : '') + title" :sub-title="register.singular">
        <template #actionArea>
            <audit-trail-button :model="register.key" :id="record.id"/>
            <help-button v-if="register.help" :title="`${register.title} — Nasıl Çalışır?`">
                <div v-html="register.help"/>
            </help-button>
            <simple-button v-if="register.can.update" color="blue" @click="openEdit">
                <font-awesome-icon icon="pen" class="mr-2"/>Düzenle
            </simple-button>
            <simple-button v-if="register.can.delete" color="red" @click="remove">
                <font-awesome-icon icon="trash-can" class="mr-2"/>Sil
            </simple-button>
            <simple-button type="route" :link="route(`${register.key}.index`)">
                <font-awesome-icon icon="left-long" class="mr-2"/>Geri Dön
            </simple-button>
        </template>

        <div class="space-y-6">
            <component v-for="ext in topExtensions" :key="ext.name" :is="ext.component" :register="register" :record="record" :extra="extra"/>

            <section v-for="group in groups" :key="group.name" class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
                <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-3">{{ group.name }}</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    <div v-for="f in group.fields" :key="f.key" :class="f.wide || f.type === 'textarea' ? 'md:col-span-2' : ''">
                        <dt class="text-slate-500">{{ f.label }}</dt>
                        <dd class="text-slate-800 dark:text-slate-100 whitespace-pre-line">
                            <span v-if="badgeClass(f, record)" class="px-2 py-0.5 rounded text-xs" :class="badgeClass(f, record)">{{ display(f, record) }}</span>
                            <template v-else>{{ display(f, record) || '-' }}</template>
                        </dd>
                    </div>
                </dl>
            </section>

            <component v-for="ext in bottomExtensions" :key="ext.name" :is="ext.component" :register="register" :record="record" :extra="extra"/>
        </div>

        <register-form v-model="showModal" :form="form" :register="register" @submit="submit"/>
    </app-layout>
</template>

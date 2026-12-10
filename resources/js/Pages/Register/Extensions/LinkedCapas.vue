<script setup>
import {computed, ref} from "vue"
import {Link, useForm, usePage} from "@inertiajs/vue3"
import Modal from "@/Components/Modal/Modal.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* CAPAs (DÖF) opened from this record, and opening a new one */
const props = defineProps({register: Object, record: Object, extra: Object})

const canCreate = computed(() => (usePage().props.auth?.permissions ?? []).includes('capa.create'))
const STATUS = {
    open: 'Açık', action_plan: 'Aksiyon planı', in_progress: 'Devam ediyor',
    pending_verification: 'Doğrulama bekliyor', closed_effective: 'Kapandı (etkin)', closed_ineffective: 'Kapandı (etkisiz)',
}
const userOptions = computed(() => (props.extra.users ?? []).map(u => ({id: u.id, label: u.name})))
const typeOptions = [{id: 'corrective', label: 'Düzeltici faaliyet'}, {id: 'preventive', label: 'Önleyici faaliyet'}]

const show = ref(false)
const form = useForm({title: '', description: '', type: 'corrective', responsible_id: null, due_date: ''})
const openForm = () => {
    form.reset()
    form.clearErrors()
    form.title = props.extra.capaTitle ?? ''
    const due = new Date()
    due.setDate(due.getDate() + 30)
    form.due_date = due.toISOString().slice(0, 10)
    show.value = true
}
const submit = () => form.post(route(`${props.register.key}.capa`, props.record.id), {preserveScroll: true, onSuccess: () => show.value = false})
const errorsOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-700 dark:text-slate-200">Düzeltici / Önleyici Faaliyetler (DÖF)</h2>
            <simple-button v-if="canCreate" color="orange" @click="openForm">
                <font-awesome-icon icon="highlighter" class="mr-2"/>DÖF Aç
            </simple-button>
        </div>
        <table v-if="extra.capas?.length" class="w-full text-sm">
            <thead>
            <tr class="text-left text-slate-500 border-b border-slate-200 dark:border-slate-700">
                <th class="py-1">Kod</th><th class="py-1">Başlık</th><th class="py-1">Sorumlu</th><th class="py-1">Termin</th><th class="py-1">Durum</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="c in extra.capas" :key="c.id" class="border-b border-slate-100 dark:border-slate-800">
                <td class="py-1"><Link :href="route('capa.show', c.id)" class="text-sky-600 hover:underline">{{ c.code }}</Link></td>
                <td class="py-1">{{ c.title }}</td>
                <td class="py-1">{{ c.responsible?.name ?? '-' }}</td>
                <td class="py-1">{{ c.due_date ? new Date(c.due_date).toLocaleDateString('tr-TR') : '-' }}</td>
                <td class="py-1">{{ STATUS[c.status] ?? c.status }}</td>
            </tr>
            </tbody>
        </table>
        <p v-else class="text-sm text-slate-500">Bu kayıttan açılmış DÖF yok.</p>

        <teleport to="body">
            <Modal v-model="show" header="DÖF Aç" closeable close-button max-width="2xl">
                <div class="grid grid-cols-12 gap-4">
                    <input-group class="col-span-12" label-for="title" label="Başlık *" :errors="errorsOf('title')">
                        <text-input v-model="form.title"/>
                    </input-group>
                    <input-group class="col-span-12" label-for="description" label="Açıklama">
                        <text-area-input v-model="form.description"/>
                    </input-group>
                    <input-group class="col-span-12 md:col-span-4" label-for="type" label="Tür *" :errors="errorsOf('type')">
                        <select-input v-model="form.type" :options="typeOptions"/>
                    </input-group>
                    <input-group class="col-span-12 md:col-span-5" label-for="responsible_id" label="Sorumlu *" :errors="errorsOf('responsible_id')">
                        <select-input v-model="form.responsible_id" :options="userOptions" searchable/>
                    </input-group>
                    <input-group class="col-span-12 md:col-span-3" label-for="due_date" label="Termin *" :errors="errorsOf('due_date')">
                        <text-input input-type="date" v-model="form.due_date"/>
                    </input-group>
                </div>
                <template #footer>
                    <simple-button color="green" :loading="form.processing" @click="submit">DÖF Aç</simple-button>
                </template>
            </Modal>
        </teleport>
    </section>
</template>

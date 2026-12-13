<script setup>
import {useForm, router} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Who worked on a maintenance record: one or more technicians, each with a role and time spent */
const props = defineProps({register: Object, record: Object, extra: Object})

const url = (action) => route(`${props.register.key}.action`, {id: props.record.id, action})
const form = useForm({employee_id: '', role: '', spent_minutes: null})
const add = () => form.post(url('addtechnician'), {preserveScroll: true, onSuccess: () => form.reset()})
const remove = (id) => {
    if (confirm('Bu teknisyen kaldırılsın mı?')) router.post(url('removetechnician'), {id}, {preserveScroll: true})
}

const input = 'h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-3">Görevli Teknisyenler</h2>
        <p v-if="!extra.technicians.length" class="text-slate-500 text-sm mb-3">Henüz teknisyen atanmadı.</p>
        <ul v-else class="mb-3 text-sm">
            <li v-for="t in extra.technicians" :key="t.id" class="flex flex-wrap items-center gap-3 py-1.5 border-t border-slate-100 dark:border-slate-700">
                <span class="font-medium">{{ t.employee }}</span>
                <span v-if="t.role" class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ t.role }}</span>
                <span v-if="t.spent_minutes" class="text-slate-500">{{ t.spent_minutes }} dk</span>
                <button v-if="extra.canEdit" type="button" class="ml-auto text-rose-600 text-xs" @click="remove(t.id)">Kaldır</button>
            </li>
        </ul>

        <form v-if="extra.canEdit" class="flex flex-wrap items-end gap-2" @submit.prevent="add">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Teknisyen</label>
                <select v-model="form.employee_id" :class="input" class="w-56">
                    <option value="">Personel seçin</option>
                    <option v-for="e in extra.employees" :key="e.id" :value="e.id">{{ e.name }}</option>
                </select>
            </div>
            <div><label class="block text-xs text-slate-500 mb-1">Rol</label><input v-model="form.role" :class="input" class="w-32" placeholder="Sorumlu / Yardımcı"/></div>
            <div><label class="block text-xs text-slate-500 mb-1">Süre (dk)</label><input v-model="form.spent_minutes" :class="input" type="number" min="0" class="w-24"/></div>
            <simple-button color="blue" size="sm" :loading="form.processing" @click.prevent="add">
                <font-awesome-icon icon="plus" class="mr-1"/>Ekle
            </simple-button>
            <span v-if="form.hasErrors" class="text-rose-600 text-xs">{{ Object.values(form.errors)[0] }}</span>
        </form>
    </section>
</template>

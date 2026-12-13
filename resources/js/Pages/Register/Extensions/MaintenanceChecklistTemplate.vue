<script setup>
import {useForm, router} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Checklist template of a maintenance plan: the control points copied onto every record created from it */
const props = defineProps({register: Object, record: Object, extra: Object})

const url = (action) => route(`${props.register.key}.action`, {id: props.record.id, action})
const form = useForm({description: '', result_type: 'ok_nok', expected_min: null, expected_max: null, unit: '', is_required: true})
const add = () => form.transform(d => ({...d, expected_min: d.expected_min === '' ? null : d.expected_min, expected_max: d.expected_max === '' ? null : d.expected_max}))
    .post(url('additem'), {preserveScroll: true, onSuccess: () => form.reset()})
const remove = (id) => {
    if (confirm('Bu kontrol maddesi silinsin mi?')) router.post(url('removeitem'), {id}, {preserveScroll: true})
}

const input = 'h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
const TYPE_LABEL = {ok_nok: 'OK / NOK', measurement: 'Ölçüm'}
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-1">Kontrol Listesi</h2>
        <p class="text-xs text-slate-500 mb-3">Bu plana bağlı yeni bir bakım kaydı açıldığında bu maddeler kopyalanır; teknisyen her maddeyi işaretler.</p>

        <div v-if="!extra.checklistItems.length" class="text-slate-400 text-sm mb-3">Henüz kontrol maddesi yok.</div>
        <ol v-else class="space-y-1.5 mb-3 text-sm">
            <li v-for="i in extra.checklistItems" :key="i.id" class="flex flex-wrap items-center gap-2 py-1.5 border-t border-slate-100 dark:border-slate-700">
                <span class="text-slate-400 w-5 text-right">{{ i.sort_order }}.</span>
                <span class="flex-1">{{ i.description }}</span>
                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">{{ TYPE_LABEL[i.result_type] }}</span>
                <span v-if="i.result_type === 'measurement'" class="text-xs text-slate-500">{{ i.expected_min ?? '-' }} … {{ i.expected_max ?? '-' }} {{ i.unit }}</span>
                <span v-if="!i.is_required" class="text-xs text-slate-400">(opsiyonel)</span>
                <button v-if="extra.canEdit" type="button" class="text-rose-600 text-xs" @click="remove(i.id)">Sil</button>
            </li>
        </ol>

        <form v-if="extra.canEdit" class="flex flex-wrap items-end gap-2" @submit.prevent="add">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Kontrol maddesi</label>
                <input v-model="form.description" :class="input" class="w-64" placeholder="Örn: Yağ seviyesini kontrol et"/>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Tür</label>
                <select v-model="form.result_type" :class="input">
                    <option value="ok_nok">OK / NOK</option>
                    <option value="measurement">Ölçüm</option>
                </select>
            </div>
            <template v-if="form.result_type === 'measurement'">
                <div><label class="block text-xs text-slate-500 mb-1">Min</label><input v-model="form.expected_min" :class="input" type="number" step="any" class="w-20"/></div>
                <div><label class="block text-xs text-slate-500 mb-1">Maks</label><input v-model="form.expected_max" :class="input" type="number" step="any" class="w-20"/></div>
                <div><label class="block text-xs text-slate-500 mb-1">Birim</label><input v-model="form.unit" :class="input" class="w-20" placeholder="°C, bar..."/></div>
            </template>
            <label class="flex items-center gap-1.5 text-xs text-slate-600 dark:text-slate-300 h-9">
                <input v-model="form.is_required" type="checkbox" class="rounded"/> Zorunlu
            </label>
            <simple-button color="blue" size="sm" :loading="form.processing" @click.prevent="add">
                <font-awesome-icon icon="plus" class="mr-1"/>Ekle
            </simple-button>
            <span v-if="form.hasErrors" class="text-rose-600 text-xs">{{ Object.values(form.errors)[0] }}</span>
        </form>
    </section>
</template>

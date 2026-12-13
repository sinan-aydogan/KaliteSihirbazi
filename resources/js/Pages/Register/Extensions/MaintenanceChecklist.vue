<script setup>
import {useForm} from "@inertiajs/vue3"

/* Checklist results of a maintenance record, copied from its plan; the technician fills OK/NOK or a measurement per row */
const props = defineProps({register: Object, record: Object, extra: Object})

const form = useForm({results: props.extra.checklistResults.map(r => ({id: r.id, result: r.result, measurement_value: r.measurement_value, note: r.note}))})
const save = () => form.post(route(`${props.register.key}.action`, {id: props.record.id, action: 'savechecklist'}), {preserveScroll: true})

const input = 'h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
</script>

<template>
    <section v-if="extra.checklistResults.length" class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-3">Kontrol Listesi</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-slate-500 border-b border-slate-200 dark:border-slate-700">
                <tr class="text-left"><th class="py-2 pr-2 w-8">#</th><th class="pr-2">Madde</th><th class="pr-2">Sonuç</th><th class="pr-2">Not</th></tr>
                </thead>
                <tbody>
                <tr v-for="(r, idx) in extra.checklistResults" :key="r.id" class="border-b border-slate-100 dark:border-slate-700/50 align-top">
                    <td class="py-2 pr-2 text-slate-400">{{ r.sort_order }}</td>
                    <td class="pr-2">
                        {{ r.description }}
                        <span v-if="r.result_type === 'measurement'" class="block text-xs text-slate-500">Beklenen: {{ r.expected_min ?? '-' }} … {{ r.expected_max ?? '-' }} {{ r.unit }}</span>
                    </td>
                    <td class="pr-2">
                        <select v-if="r.result_type === 'ok_nok'" v-model="form.results[idx].result" :class="input" :disabled="!extra.canEdit">
                            <option :value="null">-</option>
                            <option value="ok">OK</option>
                            <option value="nok">NOK</option>
                            <option value="na">Yok / Uygulanmaz</option>
                        </select>
                        <div v-else class="flex items-center gap-2">
                            <input v-model="form.results[idx].measurement_value" :class="input" type="number" step="any" class="w-24" :disabled="!extra.canEdit"/>
                            <span class="text-xs text-slate-500">{{ r.unit }}</span>
                            <span v-if="r.out_of_range" class="text-xs px-2 py-0.5 rounded-full bg-rose-100 text-rose-700">Aralık dışı</span>
                        </div>
                    </td>
                    <td class="pr-2"><input v-model="form.results[idx].note" :class="input" class="w-full" :disabled="!extra.canEdit" placeholder="Not"/></td>
                </tr>
                </tbody>
            </table>
        </div>
        <div v-if="extra.canEdit" class="mt-3 flex items-center gap-2">
            <button type="button" class="h-9 px-4 rounded-lg bg-sky-600 text-white text-sm disabled:opacity-50" :disabled="form.processing" @click="save">Kaydet</button>
            <span v-if="form.recentlySuccessful" class="text-emerald-600 text-xs">Kaydedildi.</span>
        </div>
    </section>
</template>

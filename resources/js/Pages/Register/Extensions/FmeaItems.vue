<script setup>
import {computed} from "vue"
import {Link} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Failure mode rows of an FMEA study, highest priority first */
const props = defineProps({register: Object, record: Object, extra: Object})

const AP = {
    H: {label: 'Yüksek', cls: 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300'},
    M: {label: 'Orta', cls: 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300'},
    L: {label: 'Düşük', cls: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'},
}
const items = computed(() => props.extra.items ?? [])
const counts = computed(() => ['H', 'M', 'L'].map(k => ({k, n: items.value.filter(i => i.action_priority === k).length})))
const open = (i) => i.recommended_action && !i.completed_at
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-slate-700 dark:text-slate-200">Hata Türleri</h2>
                <span v-for="c in counts" :key="c.k" class="text-xs px-2 py-0.5 rounded-full" :class="AP[c.k].cls">AP {{ AP[c.k].label }}: {{ c.n }}</span>
            </div>
            <simple-button v-if="extra.canAddItems" color="green" type="route" :link="route('fmea-item.index', {new: 1, fmea_id: record.id})">
                <font-awesome-icon icon="plus" class="mr-2"/>Satır Ekle
            </simple-button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-slate-500 border-b border-slate-200 dark:border-slate-700">
                <tr class="text-left">
                    <th class="py-2 pr-2">Adım</th><th class="pr-2">Hata türü</th><th class="pr-2">Neden</th>
                    <th class="pr-2 text-center">S</th><th class="pr-2 text-center">O</th><th class="pr-2 text-center">D</th>
                    <th class="pr-2 text-center">RPN</th><th class="pr-2">AP</th><th class="pr-2">Aksiyon</th><th class="pr-2">Yeni AP</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="i in items" :key="i.id" class="border-b border-slate-100 dark:border-slate-700/50 align-top">
                    <td class="py-2 pr-2">{{ i.step }}</td>
                    <td class="pr-2"><Link :href="route('fmea-item.show', i.id)" class="text-sky-600 hover:underline">{{ i.failure_mode }}</Link>
                        <span v-if="i.special_characteristic" class="ml-1 text-xs text-purple-600" title="Özel karakteristik">◆</span></td>
                    <td class="pr-2 text-slate-500">{{ i.cause }}</td>
                    <td class="pr-2 text-center">{{ i.severity }}</td>
                    <td class="pr-2 text-center">{{ i.occurrence }}</td>
                    <td class="pr-2 text-center">{{ i.detection }}</td>
                    <td class="pr-2 text-center font-semibold">{{ i.rpn }}</td>
                    <td class="pr-2"><span class="text-xs px-2 py-0.5 rounded-full" :class="AP[i.action_priority]?.cls">{{ AP[i.action_priority]?.label }}</span></td>
                    <td class="pr-2">
                        <span v-if="!i.recommended_action" class="text-slate-400">-</span>
                        <span v-else :class="open(i) ? 'text-amber-600' : 'text-emerald-600'">{{ i.recommended_action }}
                            <span class="block text-xs text-slate-400">{{ i.responsible?.name }}{{ open(i) && i.target_date ? ' · ' + new Date(i.target_date).toLocaleDateString('tr-TR') : '' }}</span></span>
                    </td>
                    <td class="pr-2"><span v-if="i.new_action_priority" class="text-xs px-2 py-0.5 rounded-full" :class="AP[i.new_action_priority]?.cls">{{ AP[i.new_action_priority]?.label }} ({{ i.new_rpn }})</span></td>
                </tr>
                <tr v-if="!items.length"><td colspan="10" class="py-4 text-center text-slate-400">Henüz satır yok</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</template>

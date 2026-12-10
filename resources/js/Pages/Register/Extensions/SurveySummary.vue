<script setup>
/* Last 12 months: criterion averages (1-5), overall average and NPS */
defineProps({register: Object, extra: Object})

const bar = (v) => `${Math.max(0, Math.min(100, (v - 1) / 4 * 100))}%`
const tone = (v) => v >= 4 ? 'bg-emerald-500' : v >= 3 ? 'bg-amber-400' : 'bg-rose-500'
</script>

<template>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
        <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4 lg:col-span-2">
            <h3 class="text-sm font-semibold text-slate-600 dark:text-slate-200 mb-3">Son 12 ay kriter ortalamaları (1–5)</h3>
            <div v-for="c in extra.criteria" :key="c.key" class="flex items-center gap-3 mb-2 text-sm">
                <span class="w-48 shrink-0 text-slate-600 dark:text-slate-300">{{ c.label }}</span>
                <div class="flex-1 h-2 rounded bg-slate-100 dark:bg-slate-700 overflow-hidden">
                    <div v-if="c.average !== null" class="h-full" :class="tone(c.average)" :style="{width: bar(c.average)}"/>
                </div>
                <span class="w-10 text-right font-semibold">{{ c.average ?? '-' }}</span>
            </div>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-1 gap-3">
            <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4">
                <p class="text-xs text-slate-500">Genel memnuniyet</p>
                <p class="text-3xl font-bold">{{ extra.average ?? '-' }}<span class="text-sm text-slate-400"> / 5</span></p>
                <p class="text-xs text-slate-400">{{ extra.count }} yanıt</p>
            </div>
            <div class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-4">
                <p class="text-xs text-slate-500">NPS</p>
                <p class="text-3xl font-bold" :class="extra.nps === null ? '' : extra.nps >= 30 ? 'text-emerald-600' : extra.nps >= 0 ? 'text-amber-500' : 'text-rose-600'">{{ extra.nps ?? '-' }}</p>
                <p class="text-xs text-slate-400">{{ extra.nps_responses }} tavsiye yanıtı</p>
            </div>
        </div>
    </div>
</template>

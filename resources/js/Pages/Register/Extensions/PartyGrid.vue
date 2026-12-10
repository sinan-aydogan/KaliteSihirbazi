<script setup>
import {computed} from "vue"
import {router} from "@inertiajs/vue3"

/* Influence / interest grid of the active interested parties */
const props = defineProps({register: Object, extra: Object})

const cell = (id) => props.extra.grid?.find(g => g.id === id) ?? {label: id, items: []}
// rows: high influence on top; columns: low interest left, high interest right
const rows = computed(() => [[cell('keep_satisfied'), cell('manage_closely')], [cell('monitor'), cell('keep_informed')]])
const STYLE = {
    manage_closely: 'border-rose-300 bg-rose-50 dark:bg-rose-900/20',
    keep_satisfied: 'border-orange-300 bg-orange-50 dark:bg-orange-900/20',
    keep_informed: 'border-sky-300 bg-sky-50 dark:bg-sky-900/20',
    monitor: 'border-slate-300 bg-slate-50 dark:bg-slate-800',
}
const open = (id) => router.visit(route(`${props.register.key}.show`, id))
</script>

<template>
    <div class="flex gap-2">
        <div class="flex items-center"><span class="[writing-mode:vertical-rl] rotate-180 text-xs text-slate-500">Etki (güç) →</span></div>
        <div class="flex-1">
            <div v-for="(row, r) in rows" :key="r" class="grid grid-cols-2 gap-3 mb-3">
                <div v-for="c in row" :key="c.id" class="rounded-lg border p-3 min-h-24" :class="STYLE[c.id]">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-slate-700 dark:text-slate-200">{{ c.label }}</h3>
                        <span class="text-xs text-slate-500">{{ c.items.length }}</span>
                    </div>
                    <div class="flex flex-wrap gap-1 text-sm">
                        <span v-for="item in c.items" :key="item.id" class="px-2 py-0.5 rounded bg-white/70 dark:bg-slate-700 cursor-pointer hover:underline" @click="open(item.id)">{{ item.name }}</span>
                        <span v-if="!c.items.length" class="text-slate-400">Kayıt yok</span>
                    </div>
                </div>
            </div>
            <div class="text-center text-xs text-slate-500">İlgi →</div>
        </div>
    </div>
</template>

<script setup>
import {router} from "@inertiajs/vue3"

/* SWOT matrix of the active context issues */
const props = defineProps({register: Object, extra: Object})

const STYLE = {
    strength: 'border-emerald-300 bg-emerald-50 dark:bg-emerald-900/20',
    weakness: 'border-orange-300 bg-orange-50 dark:bg-orange-900/20',
    opportunity: 'border-sky-300 bg-sky-50 dark:bg-sky-900/20',
    threat: 'border-rose-300 bg-rose-50 dark:bg-rose-900/20',
}
const IMPACT = {high: 'bg-rose-500', medium: 'bg-amber-400', low: 'bg-slate-300'}
const open = (id) => router.visit(route(`${props.register.key}.show`, id))
</script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div v-for="q in extra.swot" :key="q.id" class="rounded-lg border p-3 min-h-28" :class="STYLE[q.id]">
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-semibold text-slate-700 dark:text-slate-200">{{ q.label }}</h3>
                <span class="text-xs text-slate-500">{{ q.items.length }}</span>
            </div>
            <ul class="space-y-1 text-sm">
                <li v-for="item in q.items" :key="item.id" class="flex items-start gap-2 cursor-pointer hover:underline" @click="open(item.id)">
                    <span class="mt-1.5 w-2 h-2 rounded-full shrink-0" :class="IMPACT[item.impact]" :title="item.impact"/>
                    <span>{{ item.title }}</span>
                </li>
                <li v-if="!q.items.length" class="text-slate-400">Kayıt yok</li>
            </ul>
        </div>
    </div>
</template>

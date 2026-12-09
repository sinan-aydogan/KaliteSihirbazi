<script setup>
import {onMounted} from "vue"
import {Head} from "@inertiajs/vue3"
import ReviewInputs from "./Components/ReviewInputs.vue"
import Translates from "./translates"

const {t} = Translates()

const props = defineProps({
    review: Object,
    sections: {type: Array, default: () => []},
    categories: {type: Array, default: () => []},
    decisionStatuses: {type: Array, default: () => []},
    company: {type: String, default: ''},
})

const label = (list, id) => list.find(x => x.id === id)?.label ?? id
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const formatDateTime = (value) => value ? new Date(value).toLocaleString('tr-TR') : '-'

const printNow = () => window.print()
onMounted(() => setTimeout(printNow, 400))
</script>

<template>
    <Head :title="review.code + ' — ' + review.title"/>
    <div class="bg-white text-slate-900 min-h-screen p-8 print:p-0 max-w-5xl mx-auto text-sm">
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-3 mb-4">
            <div>
                <div class="text-xs text-slate-500">{{ company }}</div>
                <h1 class="text-xl font-bold">{{ t('title.indexPage.title') }} Tutanağı</h1>
                <div class="text-base">{{ review.title }}</div>
            </div>
            <div class="text-right text-xs">
                <div class="font-semibold">{{ review.code }}</div>
                <div>{{ t(`term.${review.status}`) }}</div>
                <button type="button" class="mt-2 px-3 py-1 rounded bg-slate-800 text-white print:hidden" @click="printNow">{{ t('action.print') }}</button>
            </div>
        </div>

        <table class="w-full mb-4">
            <tbody>
            <tr><td class="py-1 pr-4 text-slate-500 w-48">{{ t('term.reviewDate') }}</td><td>{{ formatDate(review.review_date) }}</td></tr>
            <tr><td class="py-1 pr-4 text-slate-500">{{ t('term.periodStart') }} – {{ t('term.periodEnd') }}</td><td>{{ formatDate(review.period_start) }} – {{ formatDate(review.period_end) }}</td></tr>
            <tr><td class="py-1 pr-4 text-slate-500">{{ t('term.chair') }}</td><td>{{ review.chair?.name ?? '-' }}</td></tr>
            <tr><td class="py-1 pr-4 text-slate-500">{{ t('term.participants') }}</td><td>{{ review.participants.map(p => p.name).join(', ') || '-' }}</td></tr>
            <tr><td class="py-1 pr-4 text-slate-500">{{ t('term.collectedAt') }}</td><td>{{ formatDateTime(review.inputs_collected_at) }}</td></tr>
            </tbody>
        </table>

        <h2 class="font-bold text-base mb-2">{{ t('term.inputs') }}</h2>
        <review-inputs :inputs="review.inputs ?? {}" :sections="sections" :notes="review.input_notes ?? {}" print/>

        <h2 class="font-bold text-base mt-6 mb-2">{{ t('term.conclusion') }}</h2>
        <p class="whitespace-pre-line">{{ review.conclusion || '-' }}</p>

        <h2 class="font-bold text-base mt-6 mb-2">{{ t('term.outputs') }}</h2>
        <table class="w-full border border-slate-300">
            <thead>
            <tr class="bg-slate-100 text-left text-xs">
                <th class="p-2 border border-slate-300">{{ t('term.category') }}</th>
                <th class="p-2 border border-slate-300">{{ t('term.description') }}</th>
                <th class="p-2 border border-slate-300">{{ t('term.responsible') }}</th>
                <th class="p-2 border border-slate-300">{{ t('term.dueDate') }}</th>
                <th class="p-2 border border-slate-300">{{ t('term.status') }}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="d in review.decisions" :key="d.id" class="break-inside-avoid">
                <td class="p-2 border border-slate-300 text-xs">{{ label(categories, d.category) }}</td>
                <td class="p-2 border border-slate-300">{{ d.description }}<span v-if="d.capa" class="text-xs text-slate-500"> ({{ d.capa.code }})</span></td>
                <td class="p-2 border border-slate-300">{{ d.responsible?.name ?? '-' }}</td>
                <td class="p-2 border border-slate-300 whitespace-nowrap">{{ formatDate(d.due_date) }}</td>
                <td class="p-2 border border-slate-300 text-xs">{{ label(decisionStatuses, d.status) }}</td>
            </tr>
            <tr v-if="!review.decisions.length"><td colspan="5" class="p-2 text-center text-slate-400">{{ t('term.noDecisions') }}</td></tr>
            </tbody>
        </table>

        <div class="grid grid-cols-2 gap-8 mt-10 break-inside-avoid">
            <div v-for="person in [review.chair, ...review.participants.filter(p => p.id !== review.chair?.id)]" :key="person?.id ?? 'chair'" class="border-t border-slate-400 pt-1 text-xs">
                {{ person?.name ?? '' }}
            </div>
        </div>
        <p v-if="review.completed_at" class="text-xs text-slate-500 mt-6">
            {{ t('term.completedBy') }}: {{ review.completed_by?.name ?? '-' }} — {{ formatDateTime(review.completed_at) }}
        </p>
    </div>
</template>

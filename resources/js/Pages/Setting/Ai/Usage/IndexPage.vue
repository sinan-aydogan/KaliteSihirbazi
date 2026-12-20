<script setup>
/**
 * AI usage and cost dashboard: requests, tokens, estimated cost, success rate and answer time over a
 * date range, per day or month, and per agent, service/model and user. Prices come from the service
 * settings (per million tokens); the built-in engine is free, a service without a price is "unpriced".
 */
import {computed, ref} from "vue"
import {router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import {Chart as ChartJS, registerables} from "chart.js"
import {Bar} from "vue-chartjs"
import SettingLayout from "@/Layouts/SettingLayout.vue"
import useSettingMenu from "@/Sources/settingMenu.js"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

ChartJS.register(...registerables)

const {t} = useI18n()
const {links} = useSettingMenu()

const props = defineProps({
    report: {type: Object, required: true},
    filters: {type: Object, required: true},
})

const from = ref(props.filters.from)
const to = ref(props.filters.to)
const group = ref(props.filters.group)

const apply = (extra = {}) => router.get(route('ai-usage.index'), {from: from.value, to: to.value, group: group.value, ...extra}, {preserveState: true, preserveScroll: true})

const preset = (days) => {
    const end = new Date()
    const start = new Date()
    start.setDate(end.getDate() - (days - 1))
    const iso = (d) => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10)
    from.value = iso(start)
    to.value = iso(end)
    apply({from: from.value, to: to.value})
}

const number = (value) => new Intl.NumberFormat().format(value ?? 0)
const money = (value) => `${new Intl.NumberFormat(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 4}).format(value ?? 0)} ${props.report.currency}`
const seconds = (ms) => ms == null ? '-' : `${(ms / 1000).toFixed(1)} ${t('aiUsage.secondsShort')}`
const percent = (value) => value == null ? '-' : `%${value}`

const totals = computed(() => props.report.totals)
const tokens = computed(() => totals.value.prompt_tokens + totals.value.completion_tokens)

const cards = computed(() => [
    {key: 'requests', label: t('aiUsage.requests'), value: number(totals.value.requests), sub: `${number(totals.value.success)} ${t('aiUsage.succeeded')} · ${number(totals.value.errors)} ${t('aiUsage.failed')}`},
    {key: 'rate', label: t('aiUsage.successRate'), value: percent(totals.value.success_rate)},
    {key: 'tokens', label: t('aiUsage.tokens'), value: number(tokens.value), sub: `${number(totals.value.prompt_tokens)} ${t('aiUsage.in')} · ${number(totals.value.completion_tokens)} ${t('aiUsage.out')}`},
    {key: 'cost', label: t('aiUsage.cost'), value: money(totals.value.cost), sub: totals.value.unpriced ? t('aiUsage.unpriced', {count: totals.value.unpriced}) : null},
    {key: 'time', label: t('aiUsage.avgTime'), value: seconds(totals.value.avg_duration_ms)},
])

const chartData = computed(() => ({
    labels: props.report.series.map(row => row.period),
    datasets: [
        {label: t('aiUsage.in'), data: props.report.series.map(row => row.prompt_tokens), backgroundColor: '#6366f1', stack: 'tokens', yAxisID: 'y'},
        {label: t('aiUsage.out'), data: props.report.series.map(row => row.completion_tokens), backgroundColor: '#a855f7', stack: 'tokens', yAxisID: 'y'},
    ],
}))
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {x: {stacked: true}, y: {stacked: true, beginAtZero: true, title: {display: false}}},
    plugins: {legend: {position: 'bottom'}},
}

const tables = computed(() => [
    {key: 'agent', title: t('aiUsage.byAgent'), rows: props.report.by_agent},
    {key: 'model', title: t('aiUsage.byModel'), rows: props.report.by_model},
    {key: 'user', title: t('aiUsage.byUser'), rows: props.report.by_user},
])
</script>

<template>
    <setting-layout :title="t('settingMenu.aiUsage')" :links="links">
        <div class="space-y-6">
            <div class="flex flex-wrap items-end gap-3">
                <label class="text-sm text-slate-500">
                    <span class="mb-1 block" v-text="t('aiUsage.from')"/>
                    <input v-model="from" type="date" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm dark:border-slate-600 dark:bg-slate-800"/>
                </label>
                <label class="text-sm text-slate-500">
                    <span class="mb-1 block" v-text="t('aiUsage.to')"/>
                    <input v-model="to" type="date" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm dark:border-slate-600 dark:bg-slate-800"/>
                </label>
                <label class="text-sm text-slate-500">
                    <span class="mb-1 block" v-text="t('aiUsage.group')"/>
                    <select v-model="group" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm dark:border-slate-600 dark:bg-slate-800" @change="apply()">
                        <option value="day" v-text="t('aiUsage.daily')"/>
                        <option value="month" v-text="t('aiUsage.monthly')"/>
                    </select>
                </label>
                <simple-button color="blue" @click="apply()"><span v-text="t('aiUsage.apply')"/></simple-button>
                <simple-button color="neutral" @click="preset(7)"><span v-text="t('aiUsage.last7')"/></simple-button>
                <simple-button color="neutral" @click="preset(30)"><span v-text="t('aiUsage.last30')"/></simple-button>
                <simple-button color="neutral" @click="preset(90)"><span v-text="t('aiUsage.last90')"/></simple-button>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <div v-for="card in cards" :key="card.key" class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
                    <p class="text-xs uppercase tracking-wide text-slate-400" v-text="card.label"/>
                    <p class="mt-1 text-2xl font-semibold text-slate-800 dark:text-slate-100" v-text="card.value"/>
                    <p v-if="card.sub" class="mt-1 text-xs text-slate-500" v-text="card.sub"/>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800">
                <h3 class="mb-3 text-sm font-semibold text-slate-700 dark:text-slate-200" v-text="t('aiUsage.tokensOverTime')"/>
                <p v-if="!report.series.length" class="py-10 text-center text-sm text-slate-400" v-text="t('aiUsage.empty')"/>
                <div v-else class="h-64">
                    <Bar :data="chartData" :options="chartOptions"/>
                </div>
            </div>

            <div v-for="table in tables" :key="table.key" class="rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
                <h3 class="border-b border-slate-100 p-4 text-sm font-semibold text-slate-700 dark:border-slate-700 dark:text-slate-200" v-text="table.title"/>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase text-slate-400">
                            <tr>
                                <th class="px-4 py-2" v-text="t('aiUsage.name')"/>
                                <th class="px-4 py-2 text-right" v-text="t('aiUsage.requests')"/>
                                <th class="px-4 py-2 text-right" v-text="t('aiUsage.successRate')"/>
                                <th class="px-4 py-2 text-right" v-text="t('aiUsage.tokens')"/>
                                <th class="px-4 py-2 text-right" v-text="t('aiUsage.cost')"/>
                                <th class="px-4 py-2 text-right" v-text="t('aiUsage.avgTime')"/>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="!table.rows.length"><td colspan="6" class="px-4 py-6 text-center text-slate-400" v-text="t('aiUsage.empty')"/></tr>
                            <tr v-for="row in table.rows" :key="row.label" class="border-t border-slate-100 dark:border-slate-700">
                                <td class="px-4 py-2 font-medium text-slate-700 dark:text-slate-200" v-text="row.label"/>
                                <td class="px-4 py-2 text-right" v-text="number(row.requests)"/>
                                <td class="px-4 py-2 text-right" v-text="percent(row.success_rate)"/>
                                <td class="px-4 py-2 text-right" v-text="number(row.prompt_tokens + row.completion_tokens)"/>
                                <td class="px-4 py-2 text-right">
                                    <span v-text="money(row.cost)"/>
                                    <span v-if="row.unpriced" class="ml-1 text-xs text-amber-600" :title="t('aiUsage.unpriced', {count: row.unpriced})">*</span>
                                </td>
                                <td class="px-4 py-2 text-right" v-text="seconds(row.avg_duration_ms)"/>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="text-xs text-slate-400" v-text="t('aiUsage.note')"/>
        </div>
    </setting-layout>
</template>

<script setup>
import Translates from "../translates"

const {t, te} = Translates()

const props = defineProps({
    inputs: {type: Object, default: () => ({})},
    sections: {type: Array, default: () => []},
    // section => comment; edited in place when `editable`
    notes: {type: Object, default: () => ({})},
    editable: Boolean,
    print: Boolean,
})

// context_changes is collected from the context register; older reviews without it show the hint
const MANUAL = ['resources']
const number = (value) => value === null || value === undefined ? t('term.noData') : Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 2})
const metricLabel = (key) => te(`term.metrics.${key}`) ? t(`term.metrics.${key}`) : key
const scalarEntries = (data) => Object.entries(data ?? {}).filter(([k, v]) => k !== 'items' && (v === null || typeof v !== 'object'))
const groupEntries = (data) => Object.entries(data ?? {}).filter(([k, v]) => k !== 'items' && v !== null && typeof v === 'object' && !Array.isArray(v))
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
</script>

<template>
    <div class="space-y-4">
        <section v-for="section in sections" :key="section"
                 :class="print ? 'break-inside-avoid border-b border-slate-300 pb-3' : 'bg-slate-100 dark:bg-slate-600 rounded-lg p-5'">
            <h4 class="font-bold mb-3" v-text="t(`term.sections.${section}`)"/>

            <!-- Inputs written by hand -->
            <p v-if="(MANUAL.includes(section) || (section === 'context_changes' && !inputs.context_changes)) && !print" class="text-xs text-slate-400 mb-2" v-text="t('term.manualInput')"/>

            <!-- Quality objectives -->
            <template v-else-if="section === 'objectives'">
                <table v-if="inputs.objectives?.length" class="w-full text-sm mb-2">
                    <thead>
                    <tr class="text-slate-400 text-left text-xs">
                        <th class="pb-1">{{ t('term.code') }}</th>
                        <th class="pb-1">{{ t('term.title') }}</th>
                        <th class="pb-1">{{ t('term.objectiveCols.target') }}</th>
                        <th class="pb-1">{{ t('term.objectiveCols.latest') }}</th>
                        <th class="pb-1">{{ t('term.objectiveCols.achieved') }}</th>
                        <th class="pb-1">{{ t('term.objectiveCols.status') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="o in inputs.objectives" :key="o.code" class="border-t border-slate-200 dark:border-slate-500">
                        <td class="py-1 pr-2 whitespace-nowrap">{{ o.code }}</td>
                        <td class="py-1 pr-2">{{ o.title }}</td>
                        <td class="py-1 pr-2 whitespace-nowrap">{{ o.direction === 'lower' ? '≤' : '≥' }} {{ o.target }}</td>
                        <td class="py-1 pr-2 whitespace-nowrap">{{ o.latest ?? '-' }}</td>
                        <td class="py-1 pr-2 whitespace-nowrap"
                            :class="o.measured_periods && o.achieved_periods === o.measured_periods ? 'text-emerald-600' : (o.measured_periods ? 'text-rose-600' : '')">
                            {{ o.achieved_periods }} / {{ o.measured_periods }}
                        </td>
                        <td class="py-1 whitespace-nowrap">{{ o.status }}</td>
                    </tr>
                    </tbody>
                </table>
                <p v-else class="text-sm text-slate-400" v-text="t('term.noData')"/>
            </template>

            <!-- Collected figures -->
            <template v-else-if="inputs[section]">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-sm">
                    <div v-for="[key, value] in scalarEntries(inputs[section])" :key="key"
                         :class="print ? '' : 'rounded bg-white dark:bg-slate-700 px-3 py-2'">
                        <div class="text-xs text-slate-400" v-text="metricLabel(key)"/>
                        <div class="font-semibold" v-text="number(value)"/>
                    </div>
                </div>
                <div v-for="[key, group] in groupEntries(inputs[section])" :key="key" class="mt-2 text-sm">
                    <span class="text-xs text-slate-400 mr-2" v-text="metricLabel(key) + ':'"/>
                    <span v-if="!Object.keys(group).length" class="text-slate-400" v-text="t('term.noData')"/>
                    <span v-for="(count, name) in group" :key="name" class="inline-block mr-3">{{ name }}: <b>{{ count }}</b></span>
                </div>
                <table v-if="section === 'previous_actions' && inputs.previous_actions.items?.length" class="w-full text-xs mt-3">
                    <thead>
                    <tr class="text-slate-400 text-left">
                        <th v-for="col in ['review', 'description', 'responsible', 'due_date', 'status']" :key="col" class="pb-1 pr-2" v-text="t(`term.prevCols.${col}`)"/>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(item, i) in inputs.previous_actions.items" :key="i" class="border-t border-slate-200 dark:border-slate-500">
                        <td class="py-1 pr-2">{{ item.review }}</td>
                        <td class="py-1 pr-2">{{ item.description }}</td>
                        <td class="py-1 pr-2">{{ item.responsible ?? '-' }}</td>
                        <td class="py-1 pr-2 whitespace-nowrap">{{ formatDate(item.due_date) }}</td>
                        <td class="py-1">{{ item.status }}</td>
                    </tr>
                    </tbody>
                </table>
            </template>

            <!-- Comment -->
            <div class="mt-3">
                <textarea v-if="editable" v-model="notes[section]" rows="2"
                          class="w-full rounded border-slate-300 dark:bg-slate-700 dark:border-slate-500 text-sm"
                          :placeholder="t('term.comment')"/>
                <p v-else-if="notes?.[section]" class="text-sm whitespace-pre-line"><span class="text-xs text-slate-400 block" v-text="t('term.comment')"/>{{ notes[section] }}</p>
            </div>
        </section>
    </div>
</template>

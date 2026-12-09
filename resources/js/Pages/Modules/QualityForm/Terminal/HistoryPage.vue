<script setup>
import TerminalLayout from "@/Layouts/TerminalLayout.vue";
import {Link} from "@inertiajs/vue3";
import StatusBadge from "../Components/StatusBadge.vue";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

defineProps({
    point: {type: Object, required: true},
    form: {type: Object, required: true},
    tableData: {type: Object, default: () => ({data: [], links: []})},
})

const display = (field, value) => {
    if (value === null || value === undefined || value === '') return '-'
    if (field.type === 'boolean') return value ? tm('term.yes') : tm('term.no')
    if (field.type === 'number') return String(value).replace('.', ',')
    return value
}
const bad = (row, key) => {
    const result = row.evaluations?.[key]?.result
    return result && result !== 'ok'
}
</script>

<template>
    <terminal-layout :title="tm('title.history')" :sub-title="`${point.name} · ${form.name}`"
                     :back-link="route('terminal.form', [point.id, form.id])">
        <div class="rounded-2xl bg-white dark:bg-slate-800 shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-900 text-slate-500 text-left">
                <tr>
                    <th class="px-3 py-2 whitespace-nowrap" v-text="tm('term.date')"/>
                    <th class="px-3 py-2" v-text="tm('term.user')"/>
                    <th v-for="field in form.fields" :key="field.key" class="px-3 py-2 whitespace-nowrap">
                        {{ field.label }} <span v-if="field.unit" class="text-slate-400">({{ field.unit }})</span>
                    </th>
                    <th class="px-3 py-2" v-text="tm('term.status')"/>
                </tr>
                </thead>
                <tbody>
                <tr v-if="!tableData.data.length">
                    <td :colspan="form.fields.length + 3" class="px-3 py-6 text-center text-slate-400" v-text="tm('term.never')"/>
                </tr>
                <tr v-for="row in tableData.data" :key="row.id" class="border-t border-slate-100 dark:border-slate-700">
                    <td class="px-3 py-2 whitespace-nowrap" v-text="format.dateTime(row.measured_at)"/>
                    <td class="px-3 py-2" v-text="row.user ?? '-'"/>
                    <td v-for="field in form.fields" :key="field.key" class="px-3 py-2"
                        :class="bad(row, field.key) ? 'text-rose-600 font-semibold' : ''"
                        v-text="display(field, row.values[field.key])"/>
                    <td class="px-3 py-2">
                        <status-badge :status="row.status" :label="tm(`term.statuses.${row.status}`)"/>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <div v-if="tableData.last_page > 1" class="mt-4 flex flex-wrap gap-2 justify-center">
            <template v-for="link in tableData.links" :key="link.label">
                <Link v-if="link.url" :href="link.url" preserve-scroll
                      class="px-3 py-2 rounded-lg text-sm"
                      :class="link.active ? 'bg-sky-600 text-white' : 'bg-white dark:bg-slate-800'"
                      v-html="link.label"/>
            </template>
        </div>
    </terminal-layout>
</template>

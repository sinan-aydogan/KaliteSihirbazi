<script setup>
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import StatusBadge from "../Components/StatusBadge.vue";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";
import {router} from "@inertiajs/vue3";
import {ref} from "vue";

const {t, tm} = Translates();
const format = useFormat();

const props = defineProps({
    measurement: {type: Object, required: true},
    canOpenProblem: {type: Boolean, default: false},
})

const opening = ref(false)
const openProblem = () => {
    if (props.measurement.problems.length) {
        router.visit(route('problem.show', props.measurement.problems[0].id))
        return
    }
    router.post(route('quality-measurement.problem', props.measurement.id), {}, {
        onStart: () => opening.value = true,
        onFinish: () => opening.value = false,
    })
}

const display = (field) => {
    if (field.value === null || field.value === undefined || field.value === '') return '-'
    if (field.type === 'boolean') return field.value ? tm('term.yes') : tm('term.no')
    if (field.type === 'number') return `${String(field.value).replace('.', ',')} ${field.unit ?? ''}`.trim()
    return field.value
}

const spec = (field) => {
    if (field.type !== 'number') return null
    if (field.spec_min != null && field.spec_max != null) return `${field.spec_min} – ${field.spec_max}`
    if (field.spec_min != null) return `≥ ${field.spec_min}`
    if (field.spec_max != null) return `≤ ${field.spec_max}`
    return null
}

const back = () => window.history.length > 1 ? window.history.back() : null
</script>

<template>
    <app-layout :title="tm('title.measurement')" :sub-title="`${measurement.form.code} · ${measurement.form.name}`">
        <template #actionArea>
            <audit-trail-button v-if="measurement?.id" model="quality-measurement" :id="measurement.id"/>
            <simple-button v-if="canOpenProblem || measurement.problems.length" :color="measurement.problems.length ? 'blue' : 'red'"
                           :loading="opening" @click="openProblem">
                <font-awesome-icon icon="triangle-exclamation" class="mr-2"/>
                <span v-text="measurement.problems.length
                    ? `${tm('action.goToProblem')}: ${measurement.problems[0].code}`
                    : tm('action.openProblem')"/>
            </simple-button>
            <simple-button @click="back">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="rounded-xl bg-white dark:bg-slate-800 shadow-sm p-5 flex flex-col gap-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500" v-text="tm('term.status')"/>
                    <status-badge :status="measurement.status" :label="tm(`term.statuses.${measurement.status}`)"/>
                </div>
                <div class="flex justify-between"><span class="text-slate-500" v-text="tm('term.date')"/><b v-text="format.dateTime(measurement.measured_at)"/></div>
                <div class="flex justify-between"><span class="text-slate-500" v-text="tm('term.point')"/><b v-text="`${measurement.point.code} ${measurement.point.name}`"/></div>
                <div class="flex justify-between"><span class="text-slate-500" v-text="tm('term.user')"/><b v-text="measurement.user ?? '-'"/></div>
                <div class="flex justify-between"><span class="text-slate-500" v-text="tm('term.version')"/><b v-text="`v${measurement.version}`"/></div>
                <div class="flex justify-between">
                    <span class="text-slate-500" v-text="tm('term.document')"/>
                    <b class="text-right" v-text="measurement.document ? `${measurement.document.code}${measurement.document_revision != null ? ` · Rev. ${measurement.document_revision}` : ''}` : '-'"/>
                </div>
                <div v-if="measurement.note">
                    <div class="text-slate-500" v-text="tm('term.note')"/>
                    <p class="whitespace-pre-line" v-text="measurement.note"/>
                </div>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="rounded-xl bg-white dark:bg-slate-800 shadow-sm overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-900 text-slate-500 text-left">
                        <tr>
                            <th class="px-4 py-2" v-text="tm('term.field')"/>
                            <th class="px-4 py-2" v-text="tm('term.value')"/>
                            <th class="px-4 py-2" v-text="tm('term.tolerance')"/>
                            <th class="px-4 py-2"/>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="field in measurement.fields" :key="field.key" class="border-t border-slate-100 dark:border-slate-700"
                            :class="field.evaluation && field.evaluation !== 'ok' ? 'bg-rose-50 dark:bg-rose-900/20' : ''">
                            <td class="px-4 py-2" v-text="field.label"/>
                            <td class="px-4 py-2 font-semibold" v-text="display(field)"/>
                            <td class="px-4 py-2 text-slate-500" v-text="spec(field) ?? '-'"/>
                            <td class="px-4 py-2 text-right">
                                <span v-if="field.evaluation" :class="field.evaluation === 'ok' ? 'text-emerald-600' : 'text-rose-600 font-semibold'"
                                      v-text="tm(`term.evaluations.${field.evaluation}`)"/>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="measurement.triggered_rules.length" class="rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-4">
                    <h3 class="font-semibold text-amber-800 dark:text-amber-300 mb-2">
                        <font-awesome-icon icon="bell" class="mr-2"/>{{ tm('term.triggeredRules') }}
                    </h3>
                    <ul class="text-sm space-y-1 list-disc pl-5">
                        <li v-for="(rule, i) in measurement.triggered_rules" :key="i">
                            <b v-if="rule.name" v-text="`${rule.name}: `"/>
                            {{ rule.condition }}
                            <span v-if="rule.message" class="text-slate-600 dark:text-slate-300" v-text="`— ${rule.message}`"/>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </app-layout>
</template>

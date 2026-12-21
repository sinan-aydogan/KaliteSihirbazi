<script setup>
import TerminalLayout from "@/Layouts/TerminalLayout.vue";
import {Link, useForm} from "@inertiajs/vue3";
import FieldInput from "../Components/FieldInput.vue";
import StatusBadge from "../Components/StatusBadge.vue";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";
import ProcedureViewer from "../Components/ProcedureViewer.vue";
import {ref} from "vue";

const {tm} = Translates();
const format = useFormat();

const props = defineProps({
    point: {type: Object, required: true},
    form: {type: Object, required: true},
    recent: {type: Array, default: () => []},
    canViewHistory: {type: Boolean, default: false},
})

const showProcedures = ref(false)

const empty = () => Object.fromEntries(props.form.fields.map(f => [f.key, null]))
const entry = useForm({values: empty(), note: ''})

const submit = () => entry.post(route('terminal.store', [props.point.id, props.form.id]), {
    preserveScroll: false,
    onSuccess: () => {
        entry.values = empty()
        entry.note = ''
        window.scrollTo({top: 0, behavior: 'smooth'})
    },
})
</script>

<template>
    <terminal-layout :title="form.name" :sub-title="`${point.name} · ${form.code} v${form.version}`"
                     :back-link="route('terminal.point', point.id)">
        <button v-if="form.procedures?.length" type="button" @click="showProcedures = true"
                class="mb-4 w-full flex items-center justify-center rounded-xl bg-white dark:bg-slate-800 shadow py-3 font-semibold">
            <font-awesome-icon icon="book-open" class="mr-2"/>{{ tm('action.procedure') }}
            <span class="ml-2 text-slate-400 font-normal" v-text="form.procedures.map(p => p.locked ? '🔒' : (p.type ?? p.code)).join(' · ')"/>
        </button>

        <form @submit.prevent="submit" class="flex flex-col gap-5">
            <div class="rounded-2xl bg-white dark:bg-slate-800 shadow p-5 flex flex-col gap-6">
                <field-input v-for="field in form.fields" :key="field.key" :field="field" large
                             v-model="entry.values[field.key]" :error="entry.errors[`values.${field.key}`]"/>

                <div class="flex flex-col gap-1.5">
                    <label class="text-lg font-semibold text-slate-700 dark:text-slate-200" v-text="tm('term.note')"/>
                    <textarea v-model="entry.note" rows="2"
                              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-3 text-lg"/>
                </div>
            </div>

            <button type="submit" :disabled="entry.processing"
                    class="rounded-2xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-60 text-white text-2xl font-bold py-5 shadow">
                <font-awesome-icon :icon="entry.processing ? 'spinner' : 'floppy-disk'" :spin="entry.processing" class="mr-3"/>
                {{ tm('action.submit') }}
            </button>
        </form>

        <div class="mt-8 flex items-center justify-between">
            <h2 class="text-lg font-semibold" v-text="tm('term.recentEntries')"/>
            <Link v-if="canViewHistory" :href="route('terminal.history', [point.id, form.id])" class="text-sky-600 font-semibold">
                <font-awesome-icon icon="clock-rotate-left" class="mr-1"/>{{ tm('action.history') }}
            </Link>
        </div>
        <ul class="mt-2 rounded-2xl bg-white dark:bg-slate-800 shadow divide-y divide-slate-100 dark:divide-slate-700">
            <li v-if="!recent.length" class="p-4 text-slate-400" v-text="tm('term.never')"/>
            <li v-for="item in recent" :key="item.id" class="p-4 flex items-center justify-between">
                <span v-text="format.dateTime(item.measured_at)"/>
                <status-badge :status="item.status" :label="tm(`term.statuses.${item.status}`)"/>
            </li>
        </ul>
        <procedure-viewer v-model="showProcedures" :procedures="form.procedures ?? []" :title="`${form.code} · ${form.name}`"/>
    </terminal-layout>
</template>

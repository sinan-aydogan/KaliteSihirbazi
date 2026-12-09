<script setup>
import TerminalLayout from "@/Layouts/TerminalLayout.vue";
import {Link} from "@inertiajs/vue3";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";
import ProcedureViewer from "../Components/ProcedureViewer.vue";
import {ref} from "vue";

const {tm} = Translates();
const format = useFormat();

defineProps({
    point: {type: Object, required: true},
    forms: {type: Array, default: () => []},
    canViewHistory: {type: Boolean, default: false},
    pointCount: {type: Number, default: 1},
})

const viewing = ref(null)
const showProcedures = ref(false)
const openProcedures = (form) => {
    viewing.value = form
    showProcedures.value = true
}
</script>

<template>
    <terminal-layout :title="point.name" :sub-title="point.code"
                     :back-link="pointCount > 1 ? route('terminal.index') : null">
        <p v-if="!forms.length" class="rounded-xl bg-amber-50 text-amber-800 p-6 text-lg" v-text="tm('term.noForms')"/>

        <div class="flex flex-col gap-4">
            <div v-for="form in forms" :key="form.id" class="rounded-2xl bg-white dark:bg-slate-800 shadow p-5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <div class="text-sm text-slate-400" v-text="`${form.code} · v${form.version} · ${form.document.code}`"/>
                        <div class="text-2xl font-bold" v-text="form.name"/>
                        <p v-if="form.description" class="mt-1 text-slate-500" v-text="form.description"/>
                    </div>
                    <div class="text-sm text-slate-500 text-right">
                        <div v-text="tm('term.lastEntry')"/>
                        <b v-text="form.last_at ? format.dateTime(form.last_at) : tm('term.never')"/>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <Link :href="route('terminal.form', [point.id, form.id])"
                          class="sm:col-span-2 flex items-center justify-center rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xl font-semibold py-4">
                        <font-awesome-icon icon="pen-to-square" class="mr-3"/>{{ tm('action.enter') }}
                    </Link>
                    <div class="grid grid-cols-2 sm:grid-cols-1 gap-3">
                        <button v-if="form.procedures.length" type="button" @click="openProcedures(form)"
                                class="flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-700 py-3 font-semibold">
                            <font-awesome-icon icon="book-open" class="mr-2"/>{{ tm('action.procedure') }}
                            <span v-if="form.procedures.length > 1" class="ml-2 rounded-full bg-sky-600 text-white text-xs px-2 py-0.5"
                                  v-text="form.procedures.length"/>
                        </button>
                        <Link v-if="canViewHistory" :href="route('terminal.history', [point.id, form.id])"
                              class="flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-700 py-3 font-semibold">
                            <font-awesome-icon icon="clock-rotate-left" class="mr-2"/>{{ tm('action.history') }}
                        </Link>
                    </div>
                </div>
            </div>
        </div>
        <procedure-viewer v-model="showProcedures" :procedures="viewing?.procedures ?? []"
                          :title="viewing ? `${viewing.code} · ${viewing.name}` : ''"/>
    </terminal-layout>
</template>

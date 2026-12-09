<script setup>
import TerminalLayout from "@/Layouts/TerminalLayout.vue";
import {Link} from "@inertiajs/vue3";
import Translates from "../translates";

const {tm} = Translates();

defineProps({
    points: {type: Array, default: () => []},
})
</script>

<template>
    <terminal-layout :title="tm('title.terminal')" :sub-title="tm('title.terminalSub')">
        <p v-if="!points.length" class="rounded-xl bg-amber-50 text-amber-800 p-6 text-lg" v-text="tm('term.noPoints')"/>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <Link v-for="point in points" :key="point.id" :href="route('terminal.point', point.id)"
                  class="rounded-2xl bg-white dark:bg-slate-800 shadow p-6 hover:ring-2 hover:ring-sky-500 transition">
                <div class="text-sm text-slate-400" v-text="point.code"/>
                <div class="text-2xl font-bold" v-text="point.name"/>
                <p v-if="point.description" class="mt-2 text-slate-500" v-text="point.description"/>
            </Link>
        </div>
    </terminal-layout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue";
import PriorityBadge from "./PriorityBadge.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

const props = defineProps({
    message: {type: Object, required: true},
    stats: {type: Object, required: true},
    recipients: {type: Array, default: () => []},
})

const percent = (n) => props.stats.total ? Math.round(n * 100 / props.stats.total) : 0
const hasResponses = computed(() => props.message.response_options.length > 0)

/* Filter: everyone / not read / not acknowledged / a specific answer */
const filter = ref('all')
const filtered = computed(() => props.recipients.filter(r => {
    if (filter.value === 'unread') return !r.read_at
    if (filter.value === 'pending') return !r.acknowledged_at
    if (filter.value.startsWith('answer:')) return r.response_label === filter.value.slice(7)
    return true
}))

const deliveryClasses = {
    sent: 'text-emerald-600',
    pending: 'text-slate-400',
    failed: 'text-rose-600',
    skipped: 'text-amber-600',
}
</script>

<template>
    <app-layout :title="tm('title.message')" :sub-title="tm('title.messageSub')">
        <div class="grid gap-4 lg:grid-cols-3">
            <!-- Message -->
            <div class="lg:col-span-1 rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-5 space-y-3">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-lg font-semibold" v-text="message.title"/>
                    <priority-badge :priority="message.priority" :label="message.priority_label"/>
                </div>
                <p class="text-xs text-slate-400">
                    <span v-text="message.sender ?? tm('term.system')"/> · <span v-text="format.dateTime(message.created_at)"/>
                    · <span v-text="message.category_label"/>
                </p>
                <p v-if="message.body" class="text-sm whitespace-pre-line" v-text="message.body"/>
                <p v-if="message.response_deadline" class="text-xs text-slate-500"
                   v-text="tm('term.deadline') + ': ' + format.dateTime(message.response_deadline)"/>
            </div>

            <!-- Stats -->
            <div class="lg:col-span-2 grid grid-cols-2 sm:grid-cols-4 gap-3 content-start">
                <div class="rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-4">
                    <p class="text-xs text-slate-500" v-text="tm('term.total')"/>
                    <p class="text-2xl font-semibold" v-text="stats.total"/>
                </div>
                <div class="rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-4">
                    <p class="text-xs text-slate-500" v-text="tm('term.read')"/>
                    <p class="text-2xl font-semibold">{{ stats.read }} <span class="text-sm text-slate-400">%{{ percent(stats.read) }}</span></p>
                </div>
                <div v-if="message.requires_acknowledgement" class="rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-4">
                    <p class="text-xs text-slate-500" v-text="hasResponses ? tm('term.respondedCount') : tm('term.acknowledged')"/>
                    <p class="text-2xl font-semibold">
                        {{ hasResponses ? stats.responded : stats.acknowledged }}
                        <span class="text-sm text-slate-400">%{{ percent(hasResponses ? stats.responded : stats.acknowledged) }}</span>
                    </p>
                </div>
                <div v-for="option in message.response_options" :key="option.key"
                     class="rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-4">
                    <p class="text-xs text-slate-500" v-text="option.label"/>
                    <p class="text-2xl font-semibold" v-text="stats.responses[option.key] ?? 0"/>
                </div>
            </div>
        </div>

        <!-- Recipients -->
        <div class="mt-4 rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700">
            <div class="flex flex-wrap gap-2 p-3 border-b dark:border-slate-600 text-sm">
                <button v-for="f in ['all', 'unread', ...(message.requires_acknowledgement ? ['pending'] : [])]" :key="f"
                        class="px-3 py-1 rounded" :class="filter === f ? 'bg-sky-600 text-white' : 'bg-slate-100 dark:bg-slate-600'"
                        @click="filter = f" v-text="tm(`filter.${f}`)"/>
                <button v-for="option in message.response_options" :key="option.key"
                        class="px-3 py-1 rounded" :class="filter === 'answer:' + option.label ? 'bg-sky-600 text-white' : 'bg-slate-100 dark:bg-slate-600'"
                        @click="filter = 'answer:' + option.label" v-text="option.label"/>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-xs text-slate-500">
                    <tr>
                        <th class="p-3" v-text="tm('term.recipients')"/>
                        <th class="p-3" v-text="tm('term.read')"/>
                        <th v-if="message.requires_acknowledgement" class="p-3"
                            v-text="hasResponses ? tm('term.response') : tm('term.acknowledged')"/>
                        <th class="p-3" v-text="tm('term.delivery')"/>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="r in filtered" :key="r.id" class="border-t dark:border-slate-600">
                        <td class="p-3">
                            <p class="font-medium" v-text="r.name"/>
                            <p class="text-xs text-slate-400" v-text="r.email"/>
                        </td>
                        <td class="p-3">
                            <span v-if="r.read_at" class="text-emerald-600" v-text="format.dateTime(r.read_at)"/>
                            <span v-else class="text-slate-400" v-text="tm('term.unread')"/>
                        </td>
                        <td v-if="message.requires_acknowledgement" class="p-3">
                            <template v-if="hasResponses">
                                <span v-if="r.response_label" class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700" v-text="r.response_label"/>
                                <span v-else class="text-slate-400" v-text="tm('term.noResponse')"/>
                                <p v-if="r.response_note" class="text-xs text-slate-500 mt-1" v-text="r.response_note"/>
                            </template>
                            <template v-else>
                                <span v-if="r.acknowledged_at" class="text-emerald-600" v-text="format.dateTime(r.acknowledged_at)"/>
                                <span v-else class="text-slate-400" v-text="tm('term.notAcknowledged')"/>
                            </template>
                        </td>
                        <td class="p-3 text-xs">
                            <span class="text-slate-500">{{ tm('term.channels') }}: </span>
                            <span v-if="!r.deliveries.length" class="text-emerald-600">Uygulama içi</span>
                            <span v-for="(d, i) in r.deliveries" :key="i" class="mr-2" :class="deliveryClasses[d.status]"
                                  :title="d.error ?? ''" v-text="`${d.channel}: ${d.status_label}`"/>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </app-layout>
</template>

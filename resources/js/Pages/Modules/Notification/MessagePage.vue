<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, onBeforeUnmount, ref, watch} from "vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import PriorityBadge from "./PriorityBadge.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";

const {t, tm} = Translates();
const format = useFormat();

const props = defineProps({
    message: {type: Object, required: true},
    stats: {type: Object, required: true},
    recipients: {type: Array, default: () => []},
    dispatch: {type: Object, default: null},
    canResend: {type: Boolean, default: false},
})

/* While e-mail / SMS are still on the queue, refresh the figures every few seconds */
let poller = null
const stopPolling = () => { clearInterval(poller); poller = null }
watch(() => props.dispatch?.finished, (finished) => {
    stopPolling()
    if (finished === false) {
        poller = setInterval(() => router.reload({only: ['dispatch', 'recipients', 'stats']}), 4000)
    }
}, {immediate: true})
onBeforeUnmount(stopPolling)

const resending = ref(false)
const resend = () => {
    router.post(route('notification.sent.resend', props.message.id), {}, {
        preserveScroll: true,
        onStart: () => resending.value = true,
        onFinish: () => resending.value = false,
    })
}
const counts = computed(() => props.dispatch?.counts ?? {total: 0, channels: {}})
const retryable = computed(() => (counts.value.failed ?? 0) + (counts.value.skipped ?? 0))
const donePercent = computed(() => counts.value.total
    ? Math.round((counts.value.sent + counts.value.failed + counts.value.skipped) * 100 / counts.value.total) : 100)
const dispatchClasses = {
    queued: 'bg-slate-100 text-slate-600',
    processing: 'bg-sky-100 text-sky-700',
    completed: 'bg-emerald-100 text-emerald-700',
    partial: 'bg-amber-100 text-amber-700',
    failed: 'bg-rose-100 text-rose-700',
}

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
    processing: 'text-sky-600',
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
                <dl class="text-xs grid grid-cols-3 gap-x-2 gap-y-1">
                    <dt class="text-slate-400" v-text="tm('term.sender')"/>
                    <dd class="col-span-2" v-text="message.sender ?? tm('term.system')"/>
                    <dt class="text-slate-400" v-text="tm('term.sentAt')"/>
                    <dd class="col-span-2" v-text="format.dateTime(message.created_at)"/>
                    <dt class="text-slate-400" v-text="tm('term.category')"/>
                    <dd class="col-span-2" v-text="message.category_label"/>
                    <template v-if="message.audience_label">
                        <dt class="text-slate-400" v-text="tm('audience.target')"/>
                        <dd class="col-span-2" v-text="message.audience_label"/>
                    </template>
                    <dt class="text-slate-400" v-text="tm('term.channels')"/>
                    <dd class="col-span-2" v-text="message.channels.join(', ')"/>
                </dl>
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

        <!-- Dispatch (queue) status -->
        <div v-if="dispatch" class="mt-4 rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-5">
            <div class="flex flex-wrap items-center gap-3">
                <h3 class="font-semibold" v-text="tm('dispatch.title')"/>
                <span class="px-2 py-0.5 rounded text-xs font-medium" :class="dispatchClasses[dispatch.status]">
                    <font-awesome-icon v-if="!dispatch.finished" icon="spinner" spin class="mr-1"/>
                    {{ dispatch.status_label }}
                </span>
                <div class="ml-auto">
                    <simple-button v-if="canResend && counts.total > 0" color="orange" :loading="resending"
                                   :disabled="!dispatch.finished && retryable === 0" @click="resend">
                        <font-awesome-icon icon="rotate-right" class="mr-1"/>
                        <span v-text="retryable ? t('dispatch.resendFailed', {count: retryable}) : tm('dispatch.resend')"/>
                    </simple-button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400" v-text="tm('dispatch.queuedAt')"/>
                    <p v-text="format.dateTime(dispatch.queued_at)"/>
                </div>
                <div>
                    <p class="text-xs text-slate-400" v-text="tm('dispatch.startedAt')"/>
                    <p v-text="dispatch.started_at ? format.dateTime(dispatch.started_at) : '-'"/>
                </div>
                <div>
                    <p class="text-xs text-slate-400" v-text="tm('dispatch.finishedAt')"/>
                    <p v-text="dispatch.finished_at ? format.dateTime(dispatch.finished_at) : '-'"/>
                </div>
                <div>
                    <p class="text-xs text-slate-400" v-text="tm('dispatch.inApp')"/>
                    <p class="text-emerald-600" v-text="t('dispatch.inAppDone', {count: stats.total})"/>
                </div>
            </div>

            <template v-if="counts.total > 0">
                <div class="mt-4 h-2 rounded-full bg-slate-100 dark:bg-slate-600 overflow-hidden">
                    <div class="h-full bg-sky-500 transition-all" :style="{width: donePercent + '%'}"/>
                </div>
                <table class="w-full text-sm mt-4">
                    <thead class="text-left text-xs text-slate-500">
                    <tr>
                        <th class="py-1" v-text="tm('term.channels')"/>
                        <th class="py-1" v-text="tm('dispatch.total')"/>
                        <th class="py-1" v-text="tm('dispatch.statuses.sent')"/>
                        <th class="py-1" v-text="tm('dispatch.statuses.queued')"/>
                        <th class="py-1" v-text="tm('dispatch.statuses.failed')"/>
                        <th class="py-1" v-text="tm('dispatch.statuses.skipped')"/>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(c, key) in counts.channels" :key="key" class="border-t dark:border-slate-600">
                        <td class="py-1.5 font-medium" v-text="c.label"/>
                        <td class="py-1.5" v-text="c.total"/>
                        <td class="py-1.5 text-emerald-600" v-text="c.sent"/>
                        <td class="py-1.5 text-sky-600" v-text="c.pending + c.processing"/>
                        <td class="py-1.5 text-rose-600" v-text="c.failed"/>
                        <td class="py-1.5 text-amber-600" v-text="c.skipped"/>
                    </tr>
                    </tbody>
                </table>
            </template>
            <p v-else class="text-xs text-slate-400 mt-3" v-text="tm('dispatch.inAppOnly')"/>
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
                            <div v-for="(d, i) in r.deliveries" :key="i" :class="deliveryClasses[d.status]">
                                <span v-text="`${d.channel}: ${d.status_label}`"/>
                                <span v-if="d.sent_at" class="text-slate-400"> · {{ format.dateTime(d.sent_at) }}</span>
                                <span v-else-if="d.failed_at" class="text-slate-400"> · {{ format.dateTime(d.failed_at) }}</span>
                                <span v-if="d.attempts > 1" class="text-slate-400"> · {{ t('dispatch.attempts', {count: d.attempts}) }}</span>
                                <p v-if="d.error" class="text-slate-500" v-text="d.error"/>
                            </div>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </app-layout>
</template>

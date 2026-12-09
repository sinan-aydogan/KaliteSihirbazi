<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {Link, router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import PriorityBadge from "./PriorityBadge.vue";
import ResponseActions from "./ResponseActions.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

defineProps({
    tableData: {type: Object, default: () => ({data: []})},
    filter: {type: String, default: 'all'},
    counts: {type: Object, default: () => ({unread: 0, pending: 0})},
})

const filters = ['all', 'unread', 'pending']
const setFilter = (filter) => router.get(route('notification.index'), {filter}, {preserveState: true, preserveScroll: true})
const markAllRead = () => router.post(route('notification.read-all'), {}, {preserveScroll: true})
</script>

<template>
    <app-layout :title="tm('title.inbox')" :sub-title="tm('title.inboxSub')">
        <template #actionArea>
            <simple-button v-if="counts.unread" color="blue" @click="markAllRead">
                <font-awesome-icon icon="check-double" class="mr-2"/>
                <span v-text="tm('action.markAllRead')"/>
            </simple-button>
        </template>

        <div class="flex flex-wrap gap-2 mb-4">
            <simple-button v-for="f in filters" :key="f" :color="filter === f ? 'blue' : 'neutral'" @click="setFilter(f)">
                <span v-text="tm(`filter.${f}`)"/>
                <span v-if="f === 'unread' && counts.unread" class="ml-2 px-1.5 rounded-full bg-white/30 text-xs" v-text="counts.unread"/>
                <span v-if="f === 'pending' && counts.pending" class="ml-2 px-1.5 rounded-full bg-white/30 text-xs" v-text="counts.pending"/>
            </simple-button>
        </div>

        <div class="space-y-3">
            <div v-if="!tableData.data.length"
                 class="rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-8 text-center text-slate-500"
                 v-text="tm('term.empty')"/>

            <div v-for="n in tableData.data" :key="n.id"
                 class="rounded-lg border bg-white dark:bg-slate-700 p-4 transition"
                 :class="n.read_at ? 'dark:border-slate-600' : 'border-sky-300 dark:border-sky-500 shadow-sm'">
                <div class="flex items-start justify-between gap-4">
                    <Link :href="route('notification.show', n.id)" class="min-w-0 flex-1 group">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span v-if="!n.read_at" class="w-2 h-2 rounded-full bg-sky-500 flex-none"/>
                            <span class="font-semibold group-hover:underline" v-text="n.title"/>
                            <priority-badge v-if="n.priority !== 'normal'" :priority="n.priority" :label="n.priority_label"/>
                            <span class="text-xs px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-600" v-text="n.category_label"/>
                        </div>
                        <p v-if="n.body" class="text-sm text-slate-500 dark:text-slate-300 mt-1 line-clamp-2 whitespace-pre-line" v-text="n.body"/>
                        <p class="text-xs text-slate-400 mt-1">
                            <span v-text="n.sender ?? tm('term.system')"/> · <span v-text="format.dateTime(n.created_at)"/>
                        </p>
                    </Link>
                </div>
                <response-actions v-if="n.requires_acknowledgement" :notification="n" class="mt-3 pt-3 border-t dark:border-slate-600"/>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="tableData.last_page > 1" class="flex justify-between items-center mt-4 text-sm">
            <Link v-if="tableData.prev_page_url" :href="tableData.prev_page_url" preserve-scroll class="text-sky-600">&larr;</Link>
            <span v-else/>
            <span class="text-slate-500" v-text="`${tableData.current_page} / ${tableData.last_page}`"/>
            <Link v-if="tableData.next_page_url" :href="tableData.next_page_url" preserve-scroll class="text-sky-600">&rarr;</Link>
            <span v-else/>
        </div>
    </app-layout>
</template>

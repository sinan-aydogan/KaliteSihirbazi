<script setup>
import {reactive} from "vue";
import {Link, router} from "@inertiajs/vue3";
import {useI18n} from "vue-i18n";

import SettingLayout from "@/Layouts/SettingLayout.vue";
import Menu from "@/Sources/settingMenu";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import AuditTrailChanges from "@/Components/AuditTrail/AuditTrailChanges.vue";

const {t} = useI18n();
const {links} = Menu();

const props = defineProps({
    logs: {type: Object, required: true},
    filters: {type: Object, default: () => ({})},
    models: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
    events: {type: Array, default: () => []},
})

const filter = reactive({
    model: props.filters.model ?? null,
    record_id: props.filters.record_id ?? '',
    user_id: props.filters.user_id ? Number(props.filters.user_id) : null,
    event: props.filters.event ?? null,
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
})

const apply = () => router.get(route('audit-trail.index'),
    Object.fromEntries(Object.entries(filter).filter(([, v]) => v !== null && v !== '')),
    {preserveState: true, preserveScroll: true})
const clear = () => {
    Object.assign(filter, {model: null, record_id: '', user_id: null, event: null, from: '', to: ''})
    apply()
}

const formatDate = (value) => value ? new Date(value).toLocaleString('tr-TR') : '-'
const eventColor = (event) => ({
    created: 'bg-emerald-100 text-emerald-700',
    deleted: 'bg-rose-100 text-rose-700',
    trashed: 'bg-rose-100 text-rose-700',
}[event] ?? 'bg-sky-100 text-sky-700')
</script>

<template>
    <setting-layout :title="t('auditTrail.pageTitle')" :sub-title="t('auditTrail.pageSubTitle')" :links="links">
        <!-- Filters -->
        <div class="grid grid-cols-12 gap-3 rounded-lg bg-white dark:bg-slate-800 p-4 mb-4">
            <input-group class="col-span-12 md:col-span-3" :label="t('auditTrail.recordType')">
                <select-input v-model="filter.model" :options="models" searchable/>
            </input-group>
            <input-group class="col-span-6 md:col-span-2" :label="t('auditTrail.recordId')">
                <text-input v-model="filter.record_id" input-type="number"/>
            </input-group>
            <input-group class="col-span-6 md:col-span-3" :label="t('auditTrail.user')">
                <select-input v-model="filter.user_id" :options="users" searchable/>
            </input-group>
            <input-group class="col-span-12 md:col-span-4" :label="t('auditTrail.event')">
                <select-input v-model="filter.event" :options="events"/>
            </input-group>
            <input-group class="col-span-6 md:col-span-3" :label="t('auditTrail.from')">
                <text-input v-model="filter.from" input-type="date"/>
            </input-group>
            <input-group class="col-span-6 md:col-span-3" :label="t('auditTrail.to')">
                <text-input v-model="filter.to" input-type="date"/>
            </input-group>
            <div class="col-span-12 md:col-span-6 flex items-end justify-end gap-2">
                <simple-button color="neutral" @click="clear"><span v-text="t('auditTrail.clear')"/></simple-button>
                <simple-button color="blue" @click="apply">
                    <font-awesome-icon icon="filter" class="mr-2"/><span v-text="t('auditTrail.filter')"/>
                </simple-button>
            </div>
        </div>

        <!-- Entries -->
        <div class="rounded-lg bg-white dark:bg-slate-800 divide-y divide-slate-100 dark:divide-slate-700">
            <p v-if="!logs.data.length" class="p-6 text-center text-slate-400" v-text="t('auditTrail.empty')"/>
            <div v-for="entry in logs.data" :key="entry.id" class="grid grid-cols-12 gap-3 p-4">
                <div class="col-span-12 md:col-span-3 text-sm">
                    <div class="text-slate-400 text-xs" v-text="formatDate(entry.created_at)"/>
                    <div class="font-semibold" v-text="entry.user ?? '-'"/>
                    <div v-if="entry.ip_address" class="text-xs text-slate-400" v-text="entry.ip_address"/>
                </div>
                <div class="col-span-12 md:col-span-9">
                    <div class="flex flex-wrap items-center gap-2 text-sm mb-1">
                        <span class="rounded px-2 py-0.5 text-xs font-medium" :class="eventColor(entry.event)" v-text="entry.event_label"/>
                        <span class="font-medium" v-text="`${entry.model_label} #${entry.record_id}`"/>
                    </div>
                    <audit-trail-changes :entry="entry" :limit="4"/>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex flex-wrap items-center justify-between gap-2 mt-4 text-sm">
            <span class="text-slate-500" v-text="t('auditTrail.total', {total: logs.total})"/>
            <div class="flex flex-wrap gap-1">
                <template v-for="(link, i) in logs.links" :key="i">
                    <Link v-if="link.url" :href="link.url" preserve-scroll
                          class="px-3 py-1 rounded" :class="link.active ? 'bg-sky-600 text-white' : 'bg-white dark:bg-slate-800'"
                          v-html="link.label"/>
                    <span v-else class="px-3 py-1 text-slate-400" v-html="link.label"/>
                </template>
            </div>
        </div>
    </setting-layout>
</template>

<script setup>
import {useI18n} from "vue-i18n"
import AiMarkdown from "@/Components/Ai/AiMarkdown.vue"

/*
 * An answer that came in fields (the agent has an output schema): each field under its own label, lists as
 * lists, choices as a badge. Fields with no value show a dash rather than disappearing.
 */
const {t} = useI18n()

defineProps({
    entries: {type: Array, default: () => []}
})

const isEmpty = (entry) => entry.value === null || entry.value === '' || (Array.isArray(entry.value) && !entry.value.length)
</script>

<template>
    <dl class="space-y-3">
        <div v-for="entry in entries" :key="entry.key">
            <dt class="mb-0.5 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400" v-text="entry.label"/>
            <dd class="text-sm text-slate-700 dark:text-slate-200">
                <span v-if="isEmpty(entry) && entry.type !== 'boolean'" class="text-slate-400">-</span>
                <ul v-else-if="entry.type === 'list'" class="list-disc space-y-0.5 pl-5">
                    <li v-for="(item, index) in entry.value" :key="index" v-text="item"/>
                </ul>
                <span v-else-if="entry.type === 'enum'" class="inline-block rounded-full bg-purple-100 px-3 py-0.5 text-sm font-medium text-purple-800 dark:bg-purple-900/40 dark:text-purple-200" v-text="entry.value"/>
                <span v-else-if="entry.type === 'boolean'" class="inline-block rounded-full px-3 py-0.5 text-sm font-medium"
                      :class="entry.value ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200'"
                      v-text="entry.value === null ? '-' : (entry.value ? t('aiAgent.schema.yes') : t('aiAgent.schema.no'))"/>
                <AiMarkdown v-else-if="entry.type === 'text'" :text="String(entry.value)"/>
                <span v-else v-text="entry.value"/>
            </dd>
        </div>
    </dl>
</template>

<script setup>
import {useI18n} from "vue-i18n"

/* The document passages an answer was based on, numbered as the answer cites them ([1], [2] ...). */
const {t} = useI18n()

defineProps({
    sources: {type: Array, default: () => []}
})
</script>

<template>
    <div v-if="sources.length" class="mt-3 rounded-lg bg-slate-50 p-3 text-xs text-slate-600 dark:bg-slate-900/40 dark:text-slate-300">
        <p class="mb-1 font-semibold" v-text="t('ai.sources')"/>
        <ol class="space-y-0.5">
            <li v-for="source in sources" :key="source.n">
                <span class="mr-1 font-mono text-slate-400" v-text="`[${source.n}]`"/>
                <span v-text="source.title"/>
                <span v-if="source.heading" class="text-slate-400" v-text="` — ${source.heading}`"/>
            </li>
        </ol>
    </div>
</template>

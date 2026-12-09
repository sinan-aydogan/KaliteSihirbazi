<script setup>
defineProps({
    priority: {type: String, default: 'normal'},
    label: String,
})

const classes = {
    normal: 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-200',
    high: 'bg-amber-100 text-amber-700',
    urgent: 'bg-rose-100 text-rose-700',
}
</script>

<template>
    <span class="px-2 py-0.5 rounded text-xs whitespace-nowrap" :class="classes[priority] ?? classes.normal" v-text="label"/>
</template>

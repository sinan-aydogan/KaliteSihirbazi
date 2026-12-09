<script setup>
defineProps({
    status: {type: String, required: true},
    label: {type: String, default: null},
})
</script>

<template>
    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold"
          :class="status === 'ok'
              ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
              : 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300'"
          v-text="label ?? status"/>
</template>

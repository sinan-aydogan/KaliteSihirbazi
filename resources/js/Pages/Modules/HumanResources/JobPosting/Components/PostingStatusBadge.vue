<script setup>
import Badge from "@/Components/Badge/Badge.vue";

defineProps({
    status: {type: String, required: true},
    label: {type: String, default: null},
})

const colors = {draft: 'neutral', open: 'green', closed: 'orange', cancelled: 'red'}
</script>

<template>
    <badge :color="colors[status] ?? 'neutral'"><slot>{{ label ?? status }}</slot></badge>
</template>

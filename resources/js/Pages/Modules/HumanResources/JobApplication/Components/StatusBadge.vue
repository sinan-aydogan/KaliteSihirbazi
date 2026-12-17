<script setup>
import Badge from "@/Components/Badge/Badge.vue";

defineProps({
    status: {type: String, required: true},
    label: {type: String, default: null},
})

const colors = {
    new: 'blue', in_process: 'orange', hired: 'green', rejected: 'red',
    scheduled: 'blue', completed: 'green', cancelled: 'neutral', no_show: 'red',
    negative: 'red', next_round: 'orange',
}
</script>

<template>
    <badge :color="colors[status] ?? 'neutral'"><slot>{{ label ?? status }}</slot></badge>
</template>

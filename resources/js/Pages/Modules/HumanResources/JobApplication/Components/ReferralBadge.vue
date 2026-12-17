<script setup>
import Badge from "@/Components/Badge/Badge.vue";
import Translates from "../translates";

/** Marks an application that a current employee referred. */
const {t} = Translates();
defineProps({name: {type: String, default: null}})
</script>

<template>
    <badge color="violet" :title="name">
        <font-awesome-icon icon="handshake" class="mr-1"/>{{ t('term.employeeReferral') }}<template v-if="name">: {{ name }}</template>
    </badge>
</template>

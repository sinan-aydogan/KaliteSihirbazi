<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import PriorityBadge from "./PriorityBadge.vue";
import ResponseActions from "./ResponseActions.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

defineProps({
    notification: {type: Object, required: true},
})
</script>

<template>
    <app-layout :title="tm('title.show')" :sub-title="notification.category_label">
        <template #actionArea>
            <simple-button type="route" :link="route('notification.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="tm('action.viewAll')"/>
            </simple-button>
        </template>

        <div class="max-w-3xl rounded-lg border dark:border-slate-600 bg-white dark:bg-slate-700 p-6 space-y-4">
            <div class="flex items-center gap-2 flex-wrap">
                <h2 class="text-xl font-semibold" v-text="notification.title"/>
                <priority-badge :priority="notification.priority" :label="notification.priority_label"/>
            </div>
            <p class="text-xs text-slate-400">
                <span v-text="notification.sender ?? tm('term.system')"/> · <span v-text="format.dateTime(notification.created_at)"/>
            </p>
            <p v-if="notification.body" class="whitespace-pre-line" v-text="notification.body"/>

            <simple-button v-if="notification.action_url" type="route" :link="notification.action_url" color="blue">
                <font-awesome-icon icon="arrow-right" class="mr-2"/>
                <span v-text="tm('action.goToRecord')"/>
            </simple-button>

            <response-actions v-if="notification.requires_acknowledgement" :notification="notification"
                              class="pt-4 border-t dark:border-slate-600"/>
        </div>
    </app-layout>
</template>

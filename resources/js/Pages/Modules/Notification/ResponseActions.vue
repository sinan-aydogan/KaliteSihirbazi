<script setup>
/* Acknowledge / preset-answer buttons for one received notification */
import {ref} from "vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";

const {tm} = Translates();
const format = useFormat();

const props = defineProps({
    notification: {type: Object, required: true},
})

const note = ref(props.notification.response_note ?? '')
const processing = ref(false)

const post = (url, data = {}) => {
    processing.value = true
    router.post(url, data, {preserveScroll: true, onFinish: () => processing.value = false})
}

const acknowledge = () => post(route('notification.acknowledge', props.notification.id))
const respond = (key) => post(route('notification.respond', props.notification.id), {response_key: key, response_note: note.value || null})
</script>

<template>
    <div class="space-y-3">
        <!-- Preset answers -->
        <template v-if="notification.response_options.length">
            <p class="text-sm font-medium" v-if="!notification.responded_at && !notification.response_closed"
               v-text="tm('term.awaitingResponse')"/>
            <p class="text-sm" v-if="notification.responded_at">
                <span class="font-medium" v-text="tm('term.yourResponse') + ': '"/>
                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700" v-text="notification.response_label"/>
                <span class="text-xs text-slate-400 ml-2" v-text="format.dateTime(notification.responded_at)"/>
            </p>
            <p v-if="notification.response_deadline" class="text-xs"
               :class="notification.response_closed ? 'text-rose-500' : 'text-slate-500'">
                <span v-text="(notification.response_closed ? tm('term.deadlinePassed') : tm('term.deadline')) + ': '"/>
                <span v-text="format.dateTime(notification.response_deadline)"/>
            </p>
            <div v-if="!notification.response_closed" class="space-y-2">
                <text-input v-model="note" :placeholder="tm('term.responseNote')"/>
                <div class="flex flex-wrap gap-2">
                    <simple-button v-for="option in notification.response_options" :key="option.key"
                                   :color="notification.response_key === option.key ? 'green' : 'blue'"
                                   :loading="processing"
                                   @click="respond(option.key)">
                        <font-awesome-icon v-if="notification.response_key === option.key" icon="check" class="mr-2"/>
                        <span v-text="option.label"/>
                    </simple-button>
                </div>
            </div>
        </template>

        <!-- Read acknowledgement -->
        <template v-else-if="notification.requires_acknowledgement">
            <p v-if="notification.acknowledged_at" class="text-sm text-emerald-600">
                <font-awesome-icon icon="check-double" class="mr-1"/>
                <span v-text="tm('term.acknowledged') + ' · ' + format.dateTime(notification.acknowledged_at)"/>
            </p>
            <div v-else class="flex items-center gap-3">
                <span class="text-sm font-medium" v-text="tm('term.awaitingYou')"/>
                <simple-button color="green" :loading="processing" @click="acknowledge">
                    <font-awesome-icon icon="check-double" class="mr-2"/>
                    <span v-text="tm('action.acknowledge')"/>
                </simple-button>
            </div>
        </template>
    </div>
</template>

<script setup>
/**
 * Follows an AI request that runs in the background (see AiRun): shows whether it is waiting, running,
 * finished or failed, lets the person cancel it, and tells the host page when it is done.
 * The page can be closed or reloaded meanwhile: on mount the tracker asks the server whether a run is
 * still going on for this record and picks it up again.
 *
 *   <ai-run-tracker ref="tracker" active-route="x.active-run" status-route="x.run" cancel-route="x.cancel"
 *                   :route-params="record.id" @finished="reload"/>
 *   tracker.value.follow(run)   // after the host queued one
 */
import {computed, onBeforeUnmount, onMounted, ref} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

const {t} = useI18n()

const props = defineProps({
    activeRoute: {type: String, required: true},
    statusRoute: {type: String, required: true},
    cancelRoute: {type: String, required: true},
    routeParams: {type: [Number, String], required: true},
    pollSeconds: {type: Number, default: 3},
    // system administrators also get the service's own error text
    showDetail: {type: Boolean, default: false},
})

const emit = defineEmits(['finished'])

const run = ref(null)
const dismissed = ref(false)
const cancelling = ref(false)
let timer = null

const active = computed(() => ['queued', 'running'].includes(run.value?.status))
const visible = computed(() => run.value && !dismissed.value && (active.value || run.value.status === 'failed' || run.value.status === 'cancelled'))
const label = computed(() => {
    if (!run.value) return ''
    if (run.value.cancelling || cancelling.value) return t('aiRun.cancelling')
    return t(`aiRun.status.${run.value.status}`)
})

const stopPolling = () => {
    clearTimeout(timer)
    timer = null
}

const poll = async () => {
    if (!run.value) return
    try {
        const {data} = await axios.get(route(props.statusRoute, [props.routeParams, run.value.id]))
        update(data.run)
    } catch (e) {
        // a missed poll is not an error: try again; a missing run (404) ends the tracking
        if (e.response?.status === 404) {
            run.value = null
            return
        }
        schedule()
    }
}

const schedule = () => {
    stopPolling()
    timer = setTimeout(poll, props.pollSeconds * 1000)
}

const update = (next) => {
    const wasActive = active.value
    run.value = next
    cancelling.value = false
    if (active.value) {
        schedule()
    } else {
        stopPolling()
        if (wasActive || run.value?.status === 'succeeded') emit('finished', next)
    }
}

/** Starts following a run the host just queued. */
const follow = (next) => {
    dismissed.value = false
    update(next)
}

const cancel = async () => {
    cancelling.value = true
    try {
        const {data} = await axios.post(route(props.cancelRoute, [props.routeParams, run.value.id]))
        update(data.run)
    } catch {
        cancelling.value = false
    }
}

onMounted(async () => {
    try {
        const {data} = await axios.get(route(props.activeRoute, props.routeParams))
        if (data.run) follow(data.run)
    } catch {
        // nothing to pick up
    }
})

onBeforeUnmount(stopPolling)

defineExpose({follow})
</script>

<template>
    <div v-if="visible" class="flex flex-wrap items-center gap-3 rounded-lg border px-3 py-2 text-sm"
         :class="run.status === 'failed'
            ? 'border-rose-300 bg-rose-50 text-rose-800 dark:border-rose-700 dark:bg-rose-900/20 dark:text-rose-200'
            : 'border-purple-200 bg-purple-50 text-purple-800 dark:border-purple-800 dark:bg-purple-900/20 dark:text-purple-200'">
        <font-awesome-icon :icon="run.status === 'failed' ? 'triangle-exclamation' : (active ? 'spinner' : 'circle-info')" :spin="active"/>
        <div class="min-w-0 flex-1">
            <p class="font-medium" v-text="label"/>
            <p v-if="run.status === 'queued'" class="text-xs opacity-80" v-text="t('aiRun.queuedHelp')"/>
            <p v-else-if="run.status === 'running'" class="text-xs opacity-80" v-text="t('aiRun.runningHelp')"/>
            <p v-if="run.error" class="text-xs" v-text="run.error"/>
            <p v-if="showDetail && run.error_detail" class="break-words text-xs opacity-80" v-text="run.error_detail"/>
        </div>
        <simple-button v-if="active" color="red" :disabled="cancelling || run.cancelling" @click="cancel">
            <font-awesome-icon icon="stop" class="mr-2"/>
            <span v-text="t('aiRun.cancel')"/>
        </simple-button>
        <simple-button v-else color="neutral" @click="dismissed = true">
            <span v-text="t('aiRun.dismiss')"/>
        </simple-button>
    </div>
</template>

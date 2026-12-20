<script setup>
/**
 * "Was this useful?" for one AI answer: thumbs up / down, and for a thumbs down an optional reason
 * (wrong, incomplete, irrelevant, tone). The answer is rated through its stored suggestion id; a
 * rating can be changed afterwards.
 */
import {ref} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"

const {t} = useI18n()

const props = defineProps({
    suggestionId: {type: Number, required: true},
    feedback: {type: String, default: null},
    reason: {type: String, default: null},
})

const reasons = ['wrong', 'incomplete', 'irrelevant', 'tone', 'other']

const current = ref(props.feedback)
const currentReason = ref(props.reason)
const failed = ref(false)

const send = async (feedback, reason = null) => {
    const previous = {feedback: current.value, reason: currentReason.value}
    current.value = feedback
    currentReason.value = feedback === 'not_useful' ? reason : null
    failed.value = false

    try {
        await axios.patch(route('ai-agent-suggestion.feedback', props.suggestionId), {feedback, reason: currentReason.value})
    } catch (e) {
        console.warn('Feedback could not be saved', e)
        current.value = previous.feedback
        currentReason.value = previous.reason
        failed.value = true
    }
}
</script>

<template>
    <div class="text-sm text-slate-400">
        <div class="flex items-center gap-3">
            <span v-text="t('ai.wasThisUseful')"/>
            <button type="button" class="hover:text-emerald-600" :class="{'text-emerald-600': current === 'useful'}"
                    :title="t('ai.useful')" :aria-pressed="current === 'useful'" @click="send('useful')">
                <font-awesome-icon icon="thumbs-up"/>
            </button>
            <button type="button" class="hover:text-rose-600" :class="{'text-rose-600': current === 'not_useful'}"
                    :title="t('ai.notUseful')" :aria-pressed="current === 'not_useful'" @click="send('not_useful', currentReason)">
                <font-awesome-icon icon="thumbs-down"/>
            </button>
            <span v-if="failed" class="text-xs text-rose-600" v-text="t('ai.feedbackFailed')"/>
        </div>
        <div v-if="current === 'not_useful'" class="mt-2 flex flex-wrap items-center gap-2 text-xs">
            <span v-text="t('ai.feedbackWhy')"/>
            <button v-for="reason in reasons" :key="reason" type="button"
                    class="rounded-full border px-2 py-0.5 transition"
                    :class="currentReason === reason ? 'border-rose-300 bg-rose-50 text-rose-700 dark:bg-rose-900/20' : 'border-slate-200 hover:border-slate-400 dark:border-slate-600'"
                    @click="send('not_useful', currentReason === reason ? null : reason)"
                    v-text="t(`ai.feedbackReasons.${reason}`)"/>
        </div>
    </div>
</template>

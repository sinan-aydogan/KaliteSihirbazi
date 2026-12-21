<script setup>
/*
 * The AI review of the document's latest revision: the scorecard (per-criterion scores with the reason, critical findings,
 * similar documents), what the system decided under the approval rule set and why, and the buttons to score again or
 * take back an approval the system gave. A scorecard still being written is followed until it is done.
 */
import {computed, onBeforeUnmount, ref, watch} from "vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue";
import Translates from "../translates";

const {t} = Translates();

const props = defineProps({ai: {type: Object, required: true}})
const emit = defineEmits(['refresh'])

const card = computed(() => props.ai.scorecard)
const scored = computed(() => card.value?.status === 'scored')
const pending = computed(() => card.value?.status === 'pending')

const decisionColors = {auto_approved: 'emerald', auto_returned: 'red', ai_revoked: 'amber', scored: 'sky', scoring_failed: 'slate'}
const decisionLabel = computed(() => decisionColors[props.ai.decision] ? [t(`aiReview.decision.${props.ai.decision}`), decisionColors[props.ai.decision]] : null)

const colors = {
    emerald: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
    red: 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
    amber: 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
    sky: 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-200',
    slate: 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
}
const barColor = (score) => score >= 80 ? 'bg-emerald-500' : (score >= 60 ? 'bg-amber-500' : 'bg-red-500')

/*A scorecard still being written is followed*/
let timer = null
watch(pending, (value) => {
    clearInterval(timer)
    if (value) timer = setInterval(() => emit('refresh'), 5000)
}, {immediate: true})
onBeforeUnmount(() => clearInterval(timer))

const scoring = ref(false)
const score = () => {
    scoring.value = true
    router.post(route('document-version.ai-score', props.ai.version_id), {}, {
        preserveScroll: true,
        onSuccess: () => emit('refresh'),
        onFinish: () => scoring.value = false,
    })
}

const showRevoke = ref(false)
const revokeReason = ref('')
const revoke = () => {
    router.post(route('document-version.ai-revoke', props.ai.version_id), {reason: revokeReason.value}, {
        preserveScroll: true,
        onSuccess: () => { showRevoke.value = false; revokeReason.value = ''; emit('refresh') },
    })
}

const failedChecks = computed(() => (props.ai.decision_checks ?? []).filter((c) => !c.ok))
</script>

<template>
    <div v-if="card || decisionLabel || ai.can_score" class="mt-4 flex flex-col gap-2 border-t border-slate-200 pt-3 dark:border-slate-700">
        <div class="flex items-center justify-between gap-2">
            <h5 class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-slate-400">
                <font-awesome-icon icon="wand-magic-sparkles"/> {{ t('aiReview.heading') }}
                <FieldInfoButton :title="t('aiReview.infoTitle')" :text="t('aiReview.info')"/>
            </h5>
            <SimpleButton v-if="ai.can_score" size="slim" color="neutral" :loading="scoring || pending" @click="score">
                <span v-text="t(card ? 'aiReview.rescore' : 'aiReview.score')"/>
            </SimpleButton>
        </div>

        <span v-if="decisionLabel" class="w-fit rounded px-2 py-1 text-xs font-medium" :class="colors[decisionLabel[1]]">{{ decisionLabel[0] }}<template v-if="ai.rule_name">{{ t('aiReview.ruleName', {rule: ai.rule_name}) }}</template></span>
        <p v-if="ai.origin" class="text-xs text-slate-500" v-text="t(ai.origin === 'authored' ? 'aiReview.originAuthored' : 'aiReview.originCorrected')"/>

        <p v-if="pending" class="flex items-center gap-2 text-sm text-slate-500">
            <font-awesome-icon icon="spinner" spin/> {{ t('aiReview.pending') }}
        </p>
        <p v-else-if="card?.status === 'failed'" class="rounded bg-slate-100 p-2 text-sm text-slate-600 dark:bg-slate-800" v-text="t('aiReview.failed', {error: card.error})"/>

        <template v-if="scored">
            <div class="flex items-center gap-4">
                <div class="flex size-16 flex-none flex-col items-center justify-center rounded-full border-4 text-lg font-bold"
                     :class="card.passed ? 'border-emerald-500 text-emerald-600' : 'border-red-400 text-red-600'">
                    {{ Math.round(card.total_score) }}
                </div>
                <div class="text-sm">
                    <p class="font-semibold" :class="card.passed ? 'text-emerald-600' : 'text-red-600'">
                        {{ t(card.passed ? 'aiReview.passed' : 'aiReview.notPassed') }} <span class="font-normal text-slate-500">{{ t('aiReview.passInfo', {pass: card.pass_score, version: card.set_version}) }}</span>
                    </p>
                    <p v-if="card.summary" class="text-slate-600 dark:text-slate-300" v-text="card.summary"/>
                </div>
            </div>

            <ul class="flex flex-col gap-2">
                <li v-for="item in card.scores" :key="item.criterion_id" class="text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span>{{ item.name }} <span v-if="item.mandatory" class="text-xs text-slate-400">· {{ t('aiReview.mandatory', {min: item.min_score}) }}</span></span>
                        <span class="font-semibold" :class="item.failed ? 'text-red-600' : ''">{{ item.score ?? '—' }}</span>
                    </div>
                    <div class="mt-1 h-1.5 w-full rounded bg-slate-200 dark:bg-slate-700">
                        <div class="h-1.5 rounded" :class="barColor(item.score ?? 0)" :style="{width: (item.score ?? 0) + '%'}"/>
                    </div>
                    <p v-if="item.note" class="mt-1 text-xs text-slate-500" v-text="item.note"/>
                </li>
            </ul>

            <div v-if="card.critical_findings.length" class="rounded border border-red-200 bg-red-50 p-2 text-sm text-red-800 dark:border-red-900 dark:bg-red-900/20 dark:text-red-200">
                <p class="font-semibold" v-text="t('aiReview.critical')"/>
                <ul class="list-disc pl-5"><li v-for="(finding, i) in card.critical_findings" :key="i" v-text="finding"/></ul>
            </div>
            <div v-if="card.similar_documents.length" class="rounded border border-amber-200 bg-amber-50 p-2 text-sm text-amber-900 dark:border-amber-900 dark:bg-amber-900/20 dark:text-amber-100">
                <p class="font-semibold" v-text="t('aiReview.similar')"/>
                <ul class="list-disc pl-5"><li v-for="s in card.similar_documents" :key="s.document_id">{{ t('aiReview.similarItem', {code: s.code, name: s.name, percent: '%' + s.similarity, method: t(s.method === 'semantic' ? 'aiReview.semantic' : 'aiReview.lexical')}) }}</li></ul>
            </div>
            <p v-if="card.text_truncated" class="text-xs text-amber-700" v-text="t('aiReview.truncated')"/>
            <p v-if="card.change_percent !== null" class="text-xs text-slate-400">{{ t('aiReview.changeRate', {percent: '%' + card.change_percent, provider: card.provider}) }}<template v-if="card.model"> / {{ card.model }}</template></p>
        </template>

        <details v-if="ai.decision_reasons?.length || failedChecks.length" class="text-sm">
            <summary class="cursor-pointer text-xs font-semibold text-slate-500" v-text="t('aiReview.why')"/>
            <ul class="mt-1 list-disc pl-5 text-slate-600 dark:text-slate-300">
                <li v-for="(reason, i) in ai.decision_reasons" :key="i" v-text="reason"/>
            </ul>
            <ul v-if="ai.decision_checks?.length" class="mt-2 text-xs">
                <li v-for="check in ai.decision_checks" :key="check.key" class="flex gap-2">
                    <span :class="check.ok ? 'text-emerald-600' : 'text-red-600'">{{ check.ok ? '✓' : '✗' }}</span>
                    <span>{{ check.label }}: <span class="text-slate-500">{{ check.detail }}</span></span>
                </li>
            </ul>
        </details>

        <p v-if="ai.revoke_reason" class="text-xs text-amber-700" v-text="t('aiReview.revokeReason', {reason: ai.revoke_reason})"/>

        <div v-if="ai.can_revoke" class="flex flex-col gap-2">
            <SimpleButton size="slim" color="red" :label="t('aiReview.revoke')" @click="showRevoke = !showRevoke"/>
            <div v-if="showRevoke" class="flex flex-col gap-2">
                <TextAreaInput v-model="revokeReason" :placeholder="t('aiReview.revokePlaceholder')"/>
                <SimpleButton size="slim" color="red" :label="t('aiReview.revokeConfirm')" :disabled="!revokeReason" @click="revoke"/>
            </div>
        </div>
    </div>
</template>

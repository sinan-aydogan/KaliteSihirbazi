<script setup>
/**
 * The agent test area: run the agent on a sample record or pasted text, optionally with an unsaved
 * draft of its instructions, and see the prompt that was sent (masked), the answer as it is written,
 * and the figures (service, model, tokens, time). Nothing is saved by a test run.
 */
import {computed, onBeforeUnmount, ref} from "vue"
import {router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import TextInput from "@/Components/Form/TextInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import AiMarkdown from "@/Components/Ai/AiMarkdown.vue"
import AiSources from "@/Components/Ai/AiSources.vue"
import {postEventStream} from "@/Functions/streamAi.js"

const {t} = useI18n()

const props = defineProps({
    agent: {type: Object, required: true},
    // sample records of the agent's module: [{id, label}]
    records: {type: Array, default: () => []},
    // the agent's service has to be known to tell whether personal data would leave the premises
    provider: {type: Object, default: null},
    // the agent's evaluation scenarios, and how the current draft did on them (null = not evaluated)
    evalCaseCount: {type: Number, default: 0},
    draftEval: {type: Object, default: null},
})

const recordId = ref('')
const contextText = ref('')
const note = ref('')
/* The draft: instructions and settings tried here, kept apart from the live agent until published */
const draftFields = ['system_instructions', 'model', 'temperature', 'top_p', 'max_tokens']
const draftFrom = (source) => Object.fromEntries(draftFields.map(field => [field, source?.[field] ?? (field === 'system_instructions' ? '' : null)]))
const useDraft = ref(!!props.agent.draft)
const draft = ref(draftFrom(props.agent.draft ?? props.agent))
const savedDraft = computed(() => props.agent.draft ? draftFrom(props.agent.draft) : null)
const draftDirty = computed(() => JSON.stringify(draftFrom(draft.value)) !== JSON.stringify(savedDraft.value))
const draftBusy = ref(false)

// numbers typed into the form arrive as text; an empty field means "not set"
const draftPayload = () => ({
    system_instructions: draft.value.system_instructions,
    model: draft.value.model || null,
    temperature: draft.value.temperature === '' || draft.value.temperature == null ? null : Number(draft.value.temperature),
    top_p: draft.value.top_p === '' || draft.value.top_p == null ? null : Number(draft.value.top_p),
    max_tokens: draft.value.max_tokens === '' || draft.value.max_tokens == null ? null : Number(draft.value.max_tokens),
})

const draftRequest = (method, routeName, data = {}) => {
    draftBusy.value = true
    router[method](route(routeName, props.agent.id), data, {
        preserveScroll: true,
        onFinish: () => { draftBusy.value = false },
        onSuccess: () => { draft.value = draftFrom(props.agent.draft ?? props.agent) },
    })
}
const saveDraft = () => draftRequest('put', 'ai-agent.draft.save', draftPayload())
const discardDraft = () => { if (window.confirm(t('playground.discardConfirm'))) draftRequest('delete', 'ai-agent.draft.discard') }
const evalNote = computed(() => {
    if (!props.evalCaseCount) return ''
    if (!props.draftEval) return `\n\n${t('evaluation.draftNotEvaluated')}`
    const failed = props.draftEval.total - props.draftEval.passed
    return `\n\n${t('evaluation.draftResult', {passed: props.draftEval.passed, total: props.draftEval.total, score: props.draftEval.score})}${failed ? ` ${t('evaluation.draftFailed', {count: failed})}` : ''}`
})
const publishDraft = () => { if (window.confirm(t('playground.publishConfirm') + evalNote.value)) draftRequest('post', 'ai-agent.draft.publish') }
const acknowledged = ref(false)

const running = ref(false)
const error = ref(null)
const status = ref(null)
const prompt = ref(null)
const answer = ref('')
const result = ref(null)
let abortController = null

const recordOptions = computed(() => [{id: '', label: t('playground.noRecord')}, ...props.records])
// personal-data agents on an outside service need the same explicit consent as in the module itself
const needsAcknowledgement = computed(() => props.agent.module_key === 'job_application' && !props.provider?.is_local)
const canRun = computed(() => !running.value
    && (recordId.value !== '' || contextText.value.trim() !== '')
    && (!needsAcknowledgement.value || acknowledged.value)
    && (!useDraft.value || String(draft.value.system_instructions ?? '').trim() !== ''))

const run = async () => {
    running.value = true
    error.value = null
    status.value = null
    prompt.value = null
    answer.value = ''
    result.value = null
    abortController = new AbortController()

    try {
        await postEventStream(route('ai-agent.playground', props.agent.id), {
            record_id: recordId.value === '' ? null : recordId.value,
            context_text: recordId.value === '' ? contextText.value : null,
            instruction_note: note.value || null,
            draft: useDraft.value ? draftPayload() : null,
            acknowledge_remote: needsAcknowledgement.value ? acknowledged.value : undefined,
        }, {
            signal: abortController.signal,
            fallbackMessage: t('playground.failed'),
            onStatus: (data) => {
                status.value = data?.state ?? null
                if (data?.prompt) prompt.value = data.prompt
            },
            onDelta: (piece) => answer.value += piece,
            // an answer in fields arrives complete (and corrected if needed) only at the end: show it as readable text
            onDone: (data) => {
                if (data.structured) answer.value = data.response_text
                result.value = data
            },
        })
    } catch (e) {
        error.value = e.name === 'AbortError' ? t('ai.stopped') : (e.message || t('playground.failed'))
    } finally {
        running.value = false
        status.value = null
        abortController = null
    }
}

const stop = () => abortController?.abort()
onBeforeUnmount(stop)
</script>

<template>
    <div class="space-y-4">
        <p class="text-sm text-slate-500 dark:text-slate-400" v-text="t('playground.description')"/>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div v-if="records.length">
                <label class="mb-1 block text-sm text-slate-500" v-text="t('playground.record')"/>
                <select-input v-model="recordId" :options="recordOptions" searchable/>
            </div>
            <div :class="{'md:col-span-2': !records.length}">
                <label class="mb-1 block text-sm text-slate-500" v-text="t('playground.note')"/>
                <text-area-input v-model="note" rows="2" :placeholder="t('ai.instructionNotePlaceholder')"/>
            </div>
        </div>

        <div v-if="recordId === ''">
            <label class="mb-1 block text-sm text-slate-500" v-text="t('playground.contextText')"/>
            <text-area-input v-model="contextText" rows="5" :placeholder="t('playground.contextPlaceholder')"/>
        </div>

        <div>
            <label class="flex items-center gap-2 text-sm">
                <switch-input v-model="useDraft"/>
                <span v-text="t('playground.useDraft')"/>
                <span v-if="agent.draft" class="rounded bg-amber-100 px-1.5 py-0.5 text-xs text-amber-700" v-text="t('playground.hasDraft')"/>
            </label>
            <div v-if="useDraft" class="mt-2 space-y-3 rounded-lg border border-amber-200 bg-amber-50/40 p-3 dark:border-amber-900/50 dark:bg-amber-900/10">
                <text-area-input v-model="draft.system_instructions" rows="8"/>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                    <div>
                        <label class="mb-1 block text-xs text-slate-500" v-text="t('aiAgent.model')"/>
                        <text-input v-model="draft.model"/>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs text-slate-500" v-text="t('aiAgent.temperature')"/>
                        <text-input v-model="draft.temperature" input-type="number"/>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs text-slate-500" v-text="t('aiAgent.topP')"/>
                        <text-input v-model="draft.top_p" input-type="number"/>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs text-slate-500" v-text="t('aiAgent.maxTokens')"/>
                        <text-input v-model="draft.max_tokens" input-type="number"/>
                    </div>
                </div>
                <p class="text-xs text-slate-500" v-text="t('playground.draftHint')"/>
                <p v-if="agent.draft?.saved_at" class="text-xs text-slate-400"
                   v-text="`${t('playground.draftSavedBy', {name: agent.draft.saved_by ?? '-'})} · ${new Date(agent.draft.saved_at).toLocaleString('tr-TR')}`"/>
                <div class="flex flex-wrap gap-2">
                    <simple-button color="blue" size="sm" :loading="draftBusy" :disabled="!draftDirty || !String(draft.system_instructions ?? '').trim()" @click="saveDraft">
                        <span v-text="t('playground.saveDraft')"/>
                    </simple-button>
                    <simple-button v-if="agent.draft" color="green" size="sm" :loading="draftBusy" :disabled="draftDirty" :title="draftDirty ? t('playground.saveFirst') : undefined" @click="publishDraft">
                        <font-awesome-icon icon="check" class="mr-1"/>
                        <span v-text="t('playground.publishDraft')"/>
                    </simple-button>
                    <simple-button v-if="agent.draft" color="neutral" size="sm" :loading="draftBusy" @click="discardDraft">
                        <span v-text="t('playground.discardDraft')"/>
                    </simple-button>
                </div>
            </div>
        </div>

        <label v-if="needsAcknowledgement" class="flex items-start gap-2 text-sm">
            <switch-input v-model="acknowledged"/>
            <span v-text="t('playground.acknowledge')"/>
        </label>

        <div class="flex items-center gap-3">
            <simple-button color="green" :loading="running" :disabled="!canRun" @click="run">
                <font-awesome-icon icon="play" class="mr-2"/>
                <span v-text="t('playground.run')"/>
            </simple-button>
            <simple-button v-if="running" color="red" @click="stop">
                <font-awesome-icon icon="stop" class="mr-2"/>
                <span v-text="t('ai.stop')"/>
            </simple-button>
            <span v-if="running && !answer" class="text-sm text-slate-400"
                  v-text="status === 'preparing' ? t('ai.preparing') : t('ai.waiting')"/>
        </div>

        <p v-if="error" class="text-sm text-rose-600" v-text="error"/>

        <details v-if="prompt" class="rounded-lg border border-slate-200 p-3 text-sm dark:border-slate-700">
            <summary class="cursor-pointer font-medium" v-text="t('playground.sentPrompt')"/>
            <p class="mt-2 text-xs text-slate-400" v-text="t('playground.maskedNote')"/>
            <div class="mt-2 text-xs font-semibold uppercase text-slate-500" v-text="t('playground.systemPart')"/>
            <pre class="mt-1 max-h-64 overflow-auto whitespace-pre-wrap rounded bg-slate-50 p-2 text-xs dark:bg-slate-900" v-text="prompt.system"/>
            <div class="mt-2 text-xs font-semibold uppercase text-slate-500" v-text="t('playground.userPart')"/>
            <pre class="mt-1 max-h-64 overflow-auto whitespace-pre-wrap rounded bg-slate-50 p-2 text-xs dark:bg-slate-900" v-text="prompt.user"/>
        </details>

        <div v-if="answer" class="border-t border-slate-100 pt-4 dark:border-slate-700">
            <AiMarkdown :text="answer" :copyable="!running"/>
            <span v-if="running" class="mt-1 inline-block h-4 w-1.5 animate-pulse rounded-sm bg-purple-500 align-middle" aria-hidden="true"/>
        </div>

        <dl v-if="result" class="grid grid-cols-2 gap-3 rounded-lg bg-slate-50 p-3 text-sm dark:bg-slate-900 md:grid-cols-4">
            <div>
                <dt class="text-slate-400" v-text="t('playground.service')"/>
                <dd v-text="result.provider"/>
            </div>
            <div>
                <dt class="text-slate-400" v-text="t('aiAgent.model')"/>
                <dd v-text="result.model ?? '-'"/>
            </div>
            <div>
                <dt class="text-slate-400" v-text="t('playground.tokens')"/>
                <dd v-text="`${result.prompt_tokens ?? '-'} → ${result.completion_tokens ?? '-'}`"/>
            </div>
            <div>
                <dt class="text-slate-400" v-text="t('playground.duration')"/>
                <dd v-text="`${(result.duration_ms / 1000).toFixed(1)} s`"/>
            </div>
        </dl>
        <p v-if="result?.failovers?.length" class="flex items-start gap-2 rounded-lg bg-amber-50 p-2 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-200">
            <font-awesome-icon icon="shuffle" class="mt-0.5 shrink-0"/>
            <span v-text="result.failovers.map(item => t('ai.fallbackUsed', {from: item.provider, to: result.provider, reason: t(`ai.fallbackReasons.${item.reason}`)})).join(' ')"/>
        </p>
        <ai-sources :sources="result?.sources ?? []"/>
        <p v-if="result?.tools_skipped" class="flex items-start gap-2 rounded-lg bg-amber-50 p-2 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-200">
            <font-awesome-icon icon="triangle-exclamation" class="mt-0.5 shrink-0"/>
            <span v-text="t('aiAgent.tools.unsupported')"/>
        </p>
        <div v-if="result?.tool_calls?.length" class="rounded-lg border border-slate-200 p-3 text-sm dark:border-slate-700">
            <p class="mb-1 font-medium text-slate-700 dark:text-slate-200" v-text="t('aiAgent.tools.calls', {count: result.tool_calls.length})"/>
            <ul class="space-y-1 text-xs text-slate-600 dark:text-slate-300">
                <li v-for="(call, index) in result.tool_calls" :key="index" class="flex flex-wrap items-center gap-2">
                    <font-awesome-icon :icon="call.ok ? 'check' : 'triangle-exclamation'" :class="call.ok ? 'text-emerald-600' : 'text-amber-600'"/>
                    <code v-text="call.tool"/>
                    <span class="text-slate-400" v-text="Object.values(call.arguments).filter(Boolean).join(' · ')"/>
                    <span class="text-slate-400" v-text="`${call.ms} ms`"/>
                    <span v-if="call.reason" class="text-amber-700" v-text="t(`aiAgent.tools.reasons.${call.reason}`)"/>
                </li>
            </ul>
        </div>
        <p v-if="result" class="text-xs text-slate-400" v-text="t('playground.notSaved')"/>
    </div>
</template>

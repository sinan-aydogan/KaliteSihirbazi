<script setup>
/**
 * "AI'dan öneri al" button: reusable across any module's ShowPage. Always opens a
 * modal first (never calls the AI straight from the click) so the user can add an
 * instruction and pick which of the page's own form fields the suggestion targets.
 * Usage: <ai-suggest-button route-name="capa.ai-suggestion" :route-params="capa.id"
 *          :fields="[{key: 'root_cause', label: t('term.rootCause')}]" @apply="..."/>
 *
 * Optional, for modules that hand personal data to the agent (KVKK):
 *   notice            {type: 'info'|'warning', title, text}  banner shown at the top of the modal
 *   acknowledge-label when set, the request is blocked until the box is ticked and is sent
 *                     as acknowledge_remote (the server enforces it for non-local providers)
 *   button-label / modal-title / submit-label   override the generic wording
 *   extra-payload    extra keys sent with the request (e.g. which job posting to assess against)
 * The "fields" slot adds inputs above the submit button; the "result-meta" slot receives the
 * server's response (e.g. whether the CV could be read). Emits "open" and "done".
 *
 * queue-route-name (optional): adds "Arka planda çalıştır": the request is queued on the server, the
 * modal closes at once and the host follows the run (emits "queued" with the run; see AiRunTracker).
 */
import {computed, onBeforeUnmount, ref} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import AiMarkdown from "@/Components/Ai/AiMarkdown.vue"
import AiStructuredView from "@/Components/Ai/AiStructuredView.vue"
import AiSources from "@/Components/Ai/AiSources.vue"
import AiFeedback from "@/Components/Ai/AiFeedback.vue"
import {postEventStream} from "@/Functions/streamAi.js"

const {t} = useI18n()

const props = defineProps({
    routeName: {type: String, required: true},
    routeParams: {type: [Object, Array, Number, String], default: () => ({})},
    // Form fields on the host page the suggestion can be applied to: [{key, label}]
    fields: {type: Array, default: () => []},
    buttonLabel: {type: String, default: null},
    modalTitle: {type: String, default: null},
    submitLabel: {type: String, default: null},
    notice: {type: Object, default: null},
    acknowledgeLabel: {type: String, default: null},
    extraPayload: {type: Object, default: () => ({})},
    // When set, the button is disabled and this is shown as its tooltip (e.g. no agent/service assigned)
    disabledReason: {type: String, default: null},
    queueRouteName: {type: String, default: null},
})

const emit = defineEmits(['apply', 'open', 'done', 'queued'])

const show = ref(false)
const loading = ref(false)
const error = ref(null)
const instructionNote = ref('')
const selectedFields = ref({})
const responseText = ref(null)
// the answer in fields, when the agent has an output schema
const structured = ref(null)
const suggestionId = ref(null)
const result = ref(null)
// while the answer is being written: the status line, whether it was cut short, and the way to stop it
const status = ref(null)
const incomplete = ref(false)
// set when the agent's own service could not answer and a backup did: {from, reason, to}
const fallback = ref(null)
// a note about this run (e.g. the model could not use the agent's tools)
const runNotice = ref(null)
// the document passages the answer was based on: [{n, title, heading}]
const sources = ref([])
let abortController = null
const acknowledged = ref(false)
const streaming = computed(() => loading.value && responseText.value !== null)
const canSubmit = computed(() => !props.disabledReason && (!props.acknowledgeLabel || acknowledged.value))
const noticeClasses = {
    warning: 'border-amber-300 bg-amber-50 text-amber-800 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-200',
    info: 'border-emerald-300 bg-emerald-50 text-emerald-800 dark:border-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-200',
}

const open = () => {
    show.value = true
    responseText.value = null
    structured.value = null
    suggestionId.value = null
    applying.value = null
    error.value = null
    instructionNote.value = ''
    selectedFields.value = {}
    result.value = null
    status.value = null
    incomplete.value = false
    fallback.value = null
    runNotice.value = null
    sources.value = []
    acknowledged.value = false
    emit('open')
}

const finish = (data) => {
    result.value = data
    if (data.fallback) fallback.value = data.fallback
    runNotice.value = data.notice ?? null
    sources.value = data.sources ?? []
    responseText.value = data.response_text
    structured.value = data.structured ?? null
    suggestionId.value = data.id
    emit('done', data)
}

const stop = () => abortController?.abort()

const queueInBackground = async () => {
    loading.value = true
    error.value = null
    try {
        const {data} = await axios.post(route(props.queueRouteName, props.routeParams), {
            instruction_note: instructionNote.value || null,
            ...props.extraPayload,
            ...(props.acknowledgeLabel ? {acknowledge_remote: acknowledged.value} : {}),
        })
        show.value = false
        emit('queued', data.run)
    } catch (e) {
        error.value = e.response?.data?.message ?? t('ai.suggestionError')
        // a run is already going on: show it instead of leaving the person guessing
        if (e.response?.status === 409 && e.response.data?.run) {
            show.value = false
            emit('queued', e.response.data.run)
        }
    } finally {
        loading.value = false
    }
}

const requestSuggestion = async () => {
    loading.value = true
    error.value = null
    incomplete.value = false
    fallback.value = null
    status.value = null
    applying.value = null
    suggestionId.value = null

    const targetFields = props.fields.filter(field => selectedFields.value[field.key]).map(field => field.key)
    const payload = {
        instruction_note: instructionNote.value || null,
        target_fields: targetFields,
        ...props.extraPayload,
        ...(props.acknowledgeLabel ? {acknowledge_remote: acknowledged.value} : {}),
    }
    const streamRoute = `${props.routeName}.stream`

    try {
        if (route().has(streamRoute)) {
            // written piece by piece: the text shows up while the model is still working
            abortController = new AbortController()
            responseText.value = ''
            await postEventStream(route(streamRoute, props.routeParams), payload, {
                signal: abortController.signal,
                fallbackMessage: t('ai.suggestionError'),
                onStatus: (data) => {
                    status.value = data?.state ?? null
                    if (data?.state === 'fallback') fallback.value = {from: data.from, reason: data.reason, to: null}
                },
                onDelta: (piece) => responseText.value += piece,
                onDone: finish,
            })
        } else {
            const {data} = await axios.post(route(props.routeName, props.routeParams), payload)
            finish(data)
        }
    } catch (e) {
        const stopped = e.name === 'AbortError'
        if (stopped) {
            error.value = t('ai.stopped')
        } else if (e.isAxiosError) {
            error.value = e.response?.data?.message ?? t('ai.suggestionError')
        } else {
            error.value = e.message || t('ai.suggestionError')
        }
        // whatever arrived stays on screen, but it was not saved: say so
        incomplete.value = !stopped && !suggestionId.value && !!responseText.value
        if (!responseText.value) responseText.value = null
    } finally {
        loading.value = false
        status.value = null
        abortController = null
    }
}

onBeforeUnmount(stop)

/* Applying is a two-step: the text is shown first (editable), only "put into the form" changes the form */
const applying = ref(null)
const applyText = ref('')
const applyingLabel = computed(() => props.fields.find(field => field.key === applying.value)?.label ?? '')

const applyTo = (fieldKey) => {
    applying.value = fieldKey
    applyText.value = responseText.value
}

const cancelApply = () => { applying.value = null }

const confirmApply = async () => {
    const field = applying.value
    const edited = applyText.value !== responseText.value
    emit('apply', {field, text: applyText.value, edited, suggestionId: suggestionId.value})
    applying.value = null
    show.value = false
    // the record of what was used is a log: the form already has the text, so a failure here is not shown
    try {
        await axios.patch(route('ai-agent-suggestion.apply', suggestionId.value), {field, edited})
    } catch (e) {
        console.warn('Applied field could not be recorded', e)
    }
}

</script>

<template>
    <simple-button color="purple" :disabled="!!disabledReason" :title="disabledReason ?? undefined" @click="open">
        <font-awesome-icon icon="wand-magic-sparkles" class="mr-2"/>
        <span v-text="buttonLabel ?? t('ai.suggestButton')"/>
    </simple-button>

    <teleport to="body">
        <Modal v-model="show" :header="modalTitle ?? t('ai.suggestModalTitle')" closeable close-button>
            <div class="space-y-4">
                <div v-if="notice" class="flex gap-3 rounded-lg border p-3 text-sm" :class="noticeClasses[notice.type] ?? noticeClasses.info">
                    <font-awesome-icon :icon="notice.type === 'warning' ? 'triangle-exclamation' : 'shield'" class="mt-0.5 shrink-0"/>
                    <div>
                        <p v-if="notice.title" class="font-semibold" v-text="notice.title"/>
                        <p class="whitespace-pre-line" v-text="notice.text"/>
                    </div>
                </div>

                <div>
                    <label class="text-sm text-slate-500 block mb-1" v-text="t('ai.instructionNote')"/>
                    <text-area-input v-model="instructionNote" rows="3" :placeholder="t('ai.instructionNotePlaceholder')"/>
                </div>

                <div v-if="fields.length">
                    <label class="text-sm text-slate-500 block mb-1" v-text="t('ai.targetFields')"/>
                    <div class="flex flex-wrap gap-4">
                        <label v-for="field in fields" :key="field.key" class="flex items-center gap-2 text-sm">
                            <switch-input v-model="selectedFields[field.key]"/>
                            <span v-text="field.label"/>
                        </label>
                    </div>
                </div>

                <slot name="fields"/>

                <label v-if="acknowledgeLabel" class="flex items-start gap-2 text-sm">
                    <switch-input v-model="acknowledged"/>
                    <span v-text="acknowledgeLabel"/>
                </label>

                <div class="flex items-center gap-3">
                    <simple-button color="green" @click="requestSuggestion" :loading="loading" :disabled="!canSubmit">
                        <span v-text="submitLabel ?? t('ai.getSuggestion')"/>
                    </simple-button>
                    <simple-button v-if="queueRouteName && !loading" color="blue" @click="queueInBackground" :disabled="!canSubmit">
                        <font-awesome-icon icon="clock" class="mr-2"/>
                        <span v-text="t('aiRun.runInBackground')"/>
                    </simple-button>
                    <simple-button v-if="loading && responseText !== null" color="red" @click="stop">
                        <font-awesome-icon icon="stop" class="mr-2"/>
                        <span v-text="t('ai.stop')"/>
                    </simple-button>
                    <span v-if="loading && !responseText" class="text-sm text-slate-400" v-text="status === 'preparing' ? t('ai.preparing') : t('ai.waiting')"/>
                </div>

                <p v-if="error" class="text-sm text-rose-600" v-text="error"/>
                <p v-if="incomplete" class="text-sm text-amber-600" v-text="t('ai.notSaved')"/>
                <p v-if="fallback" class="flex items-start gap-2 rounded-lg bg-amber-50 p-2 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-200">
                    <font-awesome-icon icon="shuffle" class="mt-0.5 shrink-0"/>
                    <span v-text="fallback.to
                        ? t('ai.fallbackUsed', {from: fallback.from, to: fallback.to, reason: t(`ai.fallbackReasons.${fallback.reason}`)})
                        : t('ai.fallbackSwitching', {from: fallback.from, reason: t(`ai.fallbackReasons.${fallback.reason}`)})"/>
                </p>

                <p v-if="runNotice" class="flex items-start gap-2 rounded-lg bg-amber-50 p-2 text-sm text-amber-800 dark:bg-amber-900/20 dark:text-amber-200">
                    <font-awesome-icon icon="triangle-exclamation" class="mt-0.5 shrink-0"/>
                    <span v-text="runNotice"/>
                </p>

                <div v-if="responseText" class="border-t border-slate-100 dark:border-slate-700 pt-4">
                    <slot name="result-meta" :result="result"/>
                    <AiStructuredView v-if="structured" :entries="structured"/>
                    <AiMarkdown v-else :text="responseText" :copyable="!streaming"/>
                    <AiSources :sources="sources"/>
                    <span v-if="streaming" class="mt-1 inline-block h-4 w-1.5 animate-pulse rounded-sm bg-purple-500 align-middle" aria-hidden="true"/>

                    <div v-if="fields.length && suggestionId && !applying" class="flex flex-wrap gap-2 mt-3">
                        <simple-button
                            v-for="field in fields"
                            :key="field.key"
                            color="blue"
                            @click="applyTo(field.key)"
                        >
                            <span v-text="`${t('ai.applyTo')}: ${field.label}`"/>
                        </simple-button>
                    </div>

                    <div v-if="applying" class="mt-3 space-y-2 rounded-lg border border-blue-200 bg-blue-50/50 p-3 dark:border-blue-900/50 dark:bg-blue-900/10">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" v-text="t('ai.applyPreview', {field: applyingLabel})"/>
                        <text-area-input v-model="applyText" rows="8"/>
                        <p class="text-xs text-slate-500" v-text="t('ai.applyHint')"/>
                        <div class="flex gap-2">
                            <simple-button color="green" :disabled="!applyText.trim()" @click="confirmApply">
                                <span v-text="t('ai.applyConfirm')"/>
                            </simple-button>
                            <simple-button color="neutral" @click="cancelApply">
                                <span v-text="t('ai.applyCancel')"/>
                            </simple-button>
                        </div>
                    </div>

                    <ai-feedback v-if="suggestionId" :key="suggestionId" class="mt-3" :suggestion-id="suggestionId"/>
                </div>
            </div>
        </Modal>
    </teleport>
</template>

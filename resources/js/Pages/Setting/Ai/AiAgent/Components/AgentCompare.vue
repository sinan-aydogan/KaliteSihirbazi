<script setup>
/**
 * Compare mode of the test area: the same input is run through two setups of the agent (the live one, the
 * draft, an earlier version, each with an optional other model) side by side, with tokens, time and cost.
 * The person can mark the winner; those choices are kept as the agent's preference data. Nothing else is saved.
 */
import {computed, onBeforeUnmount, reactive, ref} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"
import TextInput from "@/Components/Form/TextInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import AiMarkdown from "@/Components/Ai/AiMarkdown.vue"
import {postEventStream} from "@/Functions/streamAi.js"

const {t} = useI18n()

const props = defineProps({
    agent: {type: Object, required: true},
    records: {type: Array, default: () => []},
    versions: {type: Array, default: () => []},
    provider: {type: Object, default: null},
    stats: {type: Object, default: () => ({setups: [], total: 0})},
})

const FIELDS = ['system_instructions', 'model', 'temperature', 'top_p', 'max_tokens']
const pick = (source) => Object.fromEntries(FIELDS.map(field => [field, source?.[field] ?? (field === 'system_instructions' ? '' : null)]))

const recordId = ref('')
const contextText = ref('')
const note = ref('')
const acknowledged = ref(false)
const recordOptions = computed(() => [{id: '', label: t('playground.noRecord')}, ...props.records])
const needsAcknowledgement = computed(() => props.agent.module_key === 'job_application' && !props.provider?.is_local)

/* The setups one can pick from */
const setupOptions = computed(() => [
    {id: 'live', label: t('compare.live')},
    ...(props.agent.draft ? [{id: 'draft', label: t('compare.draft')}] : []),
    ...props.versions.map(version => ({id: `v${version.version}`, label: `v${version.version}${version.change_note ? ` — ${version.change_note}` : ''}`})),
])
const sourceOf = (id) => id === 'live' ? props.agent : id === 'draft' ? props.agent.draft : props.versions.find(version => `v${version.version}` === id)
const sides = reactive({
    a: {setup: 'live', model: '', running: false, answer: '', result: null, error: null},
    b: {setup: props.agent.draft ? 'draft' : (props.versions[1] ? `v${props.versions[1].version}` : 'live'), model: '', running: false, answer: '', result: null, error: null},
})
const describe = (side) => {
    const base = setupOptions.value.find(option => option.id === side.setup)
    const model = side.model.trim()
    return {
        key: side.setup + (model ? ` · ${model}` : ''),
        label: (base?.label.split(' — ')[0] ?? side.setup) + (model ? ` · ${model}` : ''),
        version: /^v\d+$/.test(side.setup) ? Number(side.setup.slice(1)) : null,
    }
}
// the same service, so nothing but the setup differs; the model may be overridden per side
const payloadFor = (side) => {
    const draft = pick(sourceOf(side.setup))
    if (side.model.trim()) draft.model = side.model.trim()
    // a live side without any override runs exactly as the live agent does
    return side.setup === 'live' && !side.model.trim() ? null : {
        ...draft,
        temperature: draft.temperature === '' || draft.temperature == null ? null : Number(draft.temperature),
        top_p: draft.top_p === '' || draft.top_p == null ? null : Number(draft.top_p),
        max_tokens: draft.max_tokens === '' || draft.max_tokens == null ? null : Number(draft.max_tokens),
    }
}

/* Running */
const running = computed(() => sides.a.running || sides.b.running)
const canRun = computed(() => !running.value
    && (recordId.value !== '' || contextText.value.trim() !== '')
    && (!needsAcknowledgement.value || acknowledged.value)
    && (sides.a.setup !== sides.b.setup || sides.a.model.trim() !== sides.b.model.trim()))
const winner = ref(null)
const saved = ref(false)
const localStats = ref(null)
const shownStats = computed(() => localStats.value ?? props.stats)
let abortController = null

const runSide = async (name) => {
    const side = sides[name]
    Object.assign(side, {running: true, answer: '', result: null, error: null})

    try {
        await postEventStream(route('ai-agent.playground', props.agent.id), {
            record_id: recordId.value === '' ? null : recordId.value,
            context_text: recordId.value === '' ? contextText.value : null,
            instruction_note: note.value || null,
            draft: payloadFor(side),
            acknowledge_remote: needsAcknowledgement.value ? acknowledged.value : undefined,
        }, {
            signal: abortController.signal,
            fallbackMessage: t('playground.failed'),
            onDelta: (piece) => side.answer += piece,
            onDone: (data) => {
                if (data.structured) side.answer = data.response_text
                side.result = data
            },
        })
    } catch (e) {
        side.error = e.name === 'AbortError' ? t('ai.stopped') : (e.message || t('playground.failed'))
    } finally {
        side.running = false
    }
}

const run = async () => {
    winner.value = null
    saved.value = false
    abortController = new AbortController()
    // the built-in engine answers one request at a time: both sides at once would only queue behind each other
    if (props.provider?.driver === 'local') {
        await runSide('a')
        await runSide('b')
    } else {
        await Promise.all([runSide('a'), runSide('b')])
    }
    abortController = null
}
const stop = () => abortController?.abort()
onBeforeUnmount(stop)

/* The winner */
const bothDone = computed(() => !running.value && sides.a.result && sides.b.result)
const sideRecord = (side) => ({
    ...describe(side),
    model: side.result.model ?? null,
    provider: side.result.provider ?? null,
    prompt_tokens: side.result.prompt_tokens ?? null,
    completion_tokens: side.result.completion_tokens ?? null,
    duration_ms: side.result.duration_ms ?? null,
    cost: side.result.cost ?? null,
})
const choose = async (value) => {
    winner.value = value
    try {
        const {data} = await axios.post(route('ai-agent.comparison.store', props.agent.id), {
            record_id: recordId.value === '' ? null : recordId.value,
            winner: value,
            side_a: sideRecord(sides.a),
            side_b: sideRecord(sides.b),
        })
        localStats.value = data
        saved.value = true
    } catch {
        winner.value = null
    }
}
const money = (result) => result?.cost == null ? '-' : `${result.cost.toFixed(4)} ${result.currency ?? ''}`
</script>

<template>
    <div class="space-y-4">
        <p class="text-sm text-slate-500 dark:text-slate-400" v-text="t('compare.description')"/>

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
            <text-area-input v-model="contextText" rows="4" :placeholder="t('playground.contextPlaceholder')"/>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div v-for="(side, name) in sides" :key="name" class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
                <p class="mb-2 text-sm font-semibold" v-text="t('compare.side', {name: name.toUpperCase()})"/>
                <label class="mb-1 block text-xs text-slate-500" v-text="t('compare.setup')"/>
                <select-input v-model="side.setup" :options="setupOptions"/>
                <label class="mb-1 mt-2 block text-xs text-slate-500" v-text="t('compare.model')"/>
                <text-input v-model="side.model" :placeholder="t('compare.modelPlaceholder')"/>
            </div>
        </div>
        <p class="text-xs text-slate-400" v-text="t('compare.versionNote')"/>

        <label v-if="needsAcknowledgement" class="flex items-start gap-2 text-sm">
            <switch-input v-model="acknowledged"/>
            <span v-text="t('playground.acknowledge')"/>
        </label>

        <div class="flex items-center gap-3">
            <simple-button color="green" :loading="running" :disabled="!canRun" @click="run">
                <font-awesome-icon icon="play" class="mr-2"/>
                <span v-text="t('compare.run')"/>
            </simple-button>
            <simple-button v-if="running" color="red" @click="stop">
                <font-awesome-icon icon="stop" class="mr-2"/>
                <span v-text="t('ai.stop')"/>
            </simple-button>
        </div>

        <!--Side by side-->
        <div v-if="sides.a.running || sides.b.running || sides.a.answer || sides.b.answer || sides.a.error || sides.b.error" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div v-for="(side, name) in sides" :key="name" class="rounded-lg border p-3 dark:border-slate-700"
                 :class="winner === name ? 'border-emerald-400 bg-emerald-50/40 dark:bg-emerald-900/10' : 'border-slate-200'">
                <div class="mb-2 flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold" v-text="`${name.toUpperCase()} · ${describe(side).label}`"/>
                    <span v-if="winner === name" class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs text-emerald-800" v-text="t('compare.winner')"/>
                </div>
                <p v-if="side.error" class="text-sm text-rose-600" v-text="side.error"/>
                <p v-else-if="side.running && !side.answer" class="text-sm text-slate-400" v-text="t('ai.waiting')"/>
                <AiMarkdown v-if="side.answer" :text="side.answer" :copyable="!side.running"/>
                <dl v-if="side.result" class="mt-3 grid grid-cols-2 gap-2 rounded bg-slate-50 p-2 text-xs dark:bg-slate-900">
                    <div><dt class="text-slate-400" v-text="t('aiAgent.model')"/><dd v-text="side.result.model ?? '-'"/></div>
                    <div><dt class="text-slate-400" v-text="t('playground.tokens')"/><dd v-text="`${side.result.prompt_tokens ?? '-'} → ${side.result.completion_tokens ?? '-'}`"/></div>
                    <div><dt class="text-slate-400" v-text="t('playground.duration')"/><dd v-text="`${(side.result.duration_ms / 1000).toFixed(1)} s`"/></div>
                    <div><dt class="text-slate-400" v-text="t('compare.cost')"/><dd v-text="money(side.result)"/></div>
                </dl>
            </div>
        </div>

        <div v-if="bothDone" class="flex flex-wrap items-center gap-2 rounded-lg bg-slate-50 p-3 dark:bg-slate-900/40">
            <span class="text-sm font-medium" v-text="t('compare.pickWinner')"/>
            <simple-button color="neutral" size="sm" :disabled="saved" @click="choose('a')"><span v-text="t('compare.winnerA')"/></simple-button>
            <simple-button color="neutral" size="sm" :disabled="saved" @click="choose('b')"><span v-text="t('compare.winnerB')"/></simple-button>
            <simple-button color="neutral" size="sm" :disabled="saved" @click="choose('tie')"><span v-text="t('compare.tie')"/></simple-button>
            <span v-if="saved" class="text-xs text-emerald-600" v-text="t('compare.saved')"/>
        </div>

        <!--What people preferred so far-->
        <div v-if="shownStats.setups.length">
            <p class="mb-1 text-sm font-medium text-slate-700 dark:text-slate-200" v-text="t('compare.stats', {count: shownStats.total})"/>
            <ul class="space-y-0.5 text-sm">
                <li v-for="setup in shownStats.setups" :key="setup.key" class="flex justify-between gap-3 border-b border-slate-100 py-0.5 dark:border-slate-700">
                    <span v-text="setup.label"/>
                    <span class="text-slate-500" v-text="t('compare.record', {wins: setup.wins, losses: setup.losses, ties: setup.ties})"/>
                </li>
            </ul>
        </div>
        <p class="text-xs text-slate-400" v-text="t('playground.notSaved')"/>
    </div>
</template>

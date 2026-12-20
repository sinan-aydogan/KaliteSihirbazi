<script setup>
import {computed, onBeforeUnmount, onMounted, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import axios from "axios"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"

/*
 * The scenarios an agent is checked with (an input, phrases its answer must / must not contain, a longest length,
 * and what a model judge may look for) and the runs that score the agent or its draft against them. The list of
 * runs is the trend across agent versions.
 */
const {t} = useI18n()

const props = defineProps({
    agent: {type: Object, required: true},
    cases: {type: Array, default: () => []},
    runs: {type: Array, default: () => []},
    records: {type: Array, default: () => []},
    provider: {type: Object, default: null},
})

/* Scenario form */
const showCase = ref(false)
const editingId = ref(null)
const form = useForm({
    title: '', record_id: '', context_text: '', instruction_note: '', must_include_text: '', must_not_include_text: '', max_chars: '', judge_criteria: '', is_active: true,
})
const lines = (text) => (text ?? '').split('\n').map(line => line.trim()).filter(Boolean)
const recordOptions = computed(() => [{id: '', label: t('evaluation.pastedText')}, ...props.records])

const openCreate = () => {
    form.reset()
    editingId.value = null
    showCase.value = true
}
const openEdit = (item) => {
    form.title = item.title
    form.record_id = item.record_id ?? ''
    form.context_text = item.context_text ?? ''
    form.instruction_note = item.instruction_note ?? ''
    form.must_include_text = (item.must_include ?? []).join('\n')
    form.must_not_include_text = (item.must_not_include ?? []).join('\n')
    form.max_chars = item.max_chars ?? ''
    form.judge_criteria = item.judge_criteria ?? ''
    form.is_active = !!item.is_active
    editingId.value = item.id
    showCase.value = true
}
const saveCase = () => {
    form.transform(data => ({
        title: data.title,
        record_id: data.record_id || null,
        context_text: data.record_id ? null : data.context_text,
        instruction_note: data.instruction_note || null,
        must_include: lines(data.must_include_text),
        must_not_include: lines(data.must_not_include_text),
        max_chars: data.max_chars || null,
        judge_criteria: data.judge_criteria || null,
        is_active: data.is_active,
    }))[editingId.value ? 'put' : 'post'](
        editingId.value ? route('ai-agent-eval-case.update', editingId.value) : route('ai-agent-eval-case.store', props.agent.id),
        {preserveScroll: true, onSuccess: () => { showCase.value = false }},
    )
}
const examplesBusy = ref(false)
const addExamples = () => {
    examplesBusy.value = true
    router.post(route('ai-agent-eval-case.examples', props.agent.id), {}, {preserveScroll: true, onFinish: () => { examplesBusy.value = false }})
}
const removeCase = (item) => {
    if (window.confirm(t('evaluation.deleteConfirm', {title: item.title}))) router.delete(route('ai-agent-eval-case.destroy', item.id), {preserveScroll: true})
}

/* Runs */
const useJudge = ref(false)
const acknowledged = ref(false)
// scenario texts of an agent that handles personal data need consent before they go to an outside service
const needsAcknowledgement = computed(() => props.agent.module_key === 'job_application' && !props.provider?.is_local)
const startForm = useForm({target: 'live', use_judge: false, acknowledge_remote: false})
const start = (target) => {
    startForm.target = target
    startForm.use_judge = useJudge.value
    startForm.acknowledge_remote = acknowledged.value
    startForm.post(route('ai-agent-eval-run.start', props.agent.id), {preserveScroll: true})
}
const active = computed(() => props.runs.some(run => ['queued', 'running'].includes(run.status)))
let timer = null
onMounted(() => {
    timer = setInterval(() => {
        if (active.value) router.reload({only: ['evalRuns', 'draftEval'], preserveScroll: true})
    }, 4000)
})
onBeforeUnmount(() => clearInterval(timer))

const scoreClass = (score) => score >= 80 ? 'bg-emerald-500' : score >= 50 ? 'bg-amber-500' : 'bg-rose-500'
const date = (iso) => new Date(iso).toLocaleString('tr-TR')

/* One run's results */
const showRun = ref(false)
const details = ref(null)
const loadingRun = ref(false)
const open = async (run) => {
    loadingRun.value = true
    showRun.value = true
    details.value = null
    try {
        details.value = (await axios.get(route('ai-agent-eval-run.show', run.id))).data
    } finally {
        loadingRun.value = false
    }
}
</script>

<template>
    <div class="space-y-5">
        <p class="text-sm text-slate-500" v-text="t('evaluation.help')"/>

        <!--How it works-->
        <details class="rounded-lg border border-sky-200 bg-sky-50/50 p-3 text-sm dark:border-sky-900/50 dark:bg-sky-900/10" :open="!cases.length">
            <summary class="cursor-pointer font-medium text-sky-800 dark:text-sky-200">
                <font-awesome-icon icon="circle-info" class="mr-2"/>
                <span v-text="t('evaluation.guide.title')"/>
            </summary>
            <ol class="mt-2 list-decimal space-y-1 pl-5 text-slate-600 dark:text-slate-300">
                <li v-for="step in ['one', 'two', 'three', 'four']" :key="step" v-text="t(`evaluation.guide.${step}`)"/>
            </ol>
            <p class="mt-2 text-xs text-slate-500" v-text="t('evaluation.tip')"/>
        </details>

        <!--Scenarios-->
        <div>
            <div class="mb-2 flex items-center justify-between">
                <span class="text-sm font-medium text-slate-700 dark:text-slate-200" v-text="t('evaluation.cases', {count: cases.length})"/>
                <span class="flex gap-2">
                    <simple-button color="neutral" size="sm" :loading="examplesBusy" @click="addExamples">
                        <font-awesome-icon icon="wand-magic-sparkles" class="mr-1"/>
                        <span v-text="t('evaluation.addExamples')"/>
                    </simple-button>
                    <simple-button color="neutral" size="sm" @click="openCreate">
                        <font-awesome-icon icon="plus" class="mr-1"/>
                        <span v-text="t('evaluation.addCase')"/>
                    </simple-button>
                </span>
            </div>
            <p v-if="!cases.length" class="text-sm text-slate-400" v-text="t('evaluation.noCases')"/>
            <p v-if="!cases.length" class="mb-2 text-xs text-slate-500" v-text="t('evaluation.examplesHint')"/>
            <ul class="space-y-1">
                <li v-for="item in cases" :key="item.id" class="flex flex-wrap items-center justify-between gap-2 rounded border border-slate-200 px-3 py-2 text-sm dark:border-slate-700">
                    <span :class="item.is_active ? '' : 'text-slate-400 line-through'">
                        <span class="font-medium" v-text="item.title"/>
                        <span class="ml-2 text-xs text-slate-400" v-text="t('evaluation.rules', {count: (item.must_include?.length ?? 0) + (item.must_not_include?.length ?? 0) + (item.max_chars ? 1 : 0)})"/>
                    </span>
                    <span class="flex gap-3 text-slate-500">
                        <button type="button" class="hover:text-slate-800" :title="t('action.edit')" @click="openEdit(item)"><font-awesome-icon icon="pen-to-square"/></button>
                        <button type="button" class="text-rose-500 hover:text-rose-700" :title="t('action.delete')" @click="removeCase(item)"><font-awesome-icon icon="trash"/></button>
                    </span>
                </li>
            </ul>
        </div>

        <!--Run-->
        <div class="flex flex-wrap items-center gap-3 rounded-lg bg-slate-50 p-3 dark:bg-slate-900/40">
            <simple-button color="green" :loading="startForm.processing || active" :disabled="!cases.length" @click="start('live')">
                <font-awesome-icon icon="flask" class="mr-2"/>
                <span v-text="t('evaluation.runLive')"/>
            </simple-button>
            <field-info-button :title="t('evaluation.runLive')" :text="t('evaluation.info.run')"/>
            <simple-button v-if="agent.draft" color="neutral" :loading="startForm.processing || active" :disabled="!cases.length" @click="start('draft')">
                <span v-text="t('evaluation.runDraft')"/>
            </simple-button>
            <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                <switch-input v-model="useJudge"/>
                <span v-text="t('evaluation.useJudge')"/>
                <field-info-button :title="t('evaluation.useJudge')" :text="t('evaluation.judgeHelp')"/>
            </label>
            <label v-if="needsAcknowledgement" class="flex w-full items-start gap-2 text-sm text-slate-600 dark:text-slate-300">
                <switch-input v-model="acknowledged"/>
                <span v-text="t('evaluation.acknowledge')"/>
            </label>
            <p v-if="startForm.errors.target" class="w-full text-xs text-rose-600" v-text="startForm.errors.target"/>
        </div>

        <!--Trend-->
        <div v-if="runs.length">
            <p class="mb-2 flex items-center gap-1.5 text-sm font-medium text-slate-700 dark:text-slate-200">
                <span v-text="t('evaluation.runs')"/>
                <field-info-button :title="t('evaluation.runs')" :text="t('evaluation.info.runs')"/>
            </p>
            <ul class="space-y-1.5">
                <li v-for="run in runs" :key="run.id">
                    <button type="button" class="grid w-full grid-cols-12 items-center gap-2 rounded px-2 py-1.5 text-left text-sm hover:bg-slate-50 dark:hover:bg-slate-900/40" @click="open(run)">
                        <span class="col-span-4 text-slate-500 md:col-span-3" v-text="date(run.created_at)"/>
                        <span class="col-span-3 md:col-span-2" v-text="`${run.version ? 'v' + run.version : '-'} · ${t(`evaluation.target.${run.target}`)}${run.use_judge ? ' · ' + t('evaluation.judge') : ''}`"/>
                        <span class="col-span-5 md:col-span-5">
                            <span v-if="run.score !== null" class="flex items-center gap-2">
                                <span class="h-2 flex-1 overflow-hidden rounded bg-slate-200 dark:bg-slate-700"><span class="block h-2 rounded" :class="scoreClass(run.score)" :style="{width: `${run.score}%`}"/></span>
                                <span class="w-10 text-right font-medium" v-text="run.score"/>
                            </span>
                            <span v-else class="text-slate-400" v-text="t(`evaluation.status.${run.status}`)"/>
                        </span>
                        <span class="col-span-12 text-xs text-slate-500 md:col-span-2 md:text-right" v-text="run.status === 'completed' ? t('evaluation.passed', {passed: run.passed, total: run.total}) : (run.error ?? t(`evaluation.status.${run.status}`))"/>
                    </button>
                </li>
            </ul>
        </div>

        <!--Scenario form-->
        <teleport to="body">
            <Modal v-model="showCase" :header="editingId ? t('evaluation.editCase') : t('evaluation.addCase')" closeable close-button size="2xl">
                <div class="space-y-3 text-sm">
                    <div>
                        <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.caseTitle')"/>
                            <field-info-button :title="t('evaluation.caseTitle')" :text="t('evaluation.info.title')"/>
                        </div>
                        <text-input v-model="form.title"/>
                        <p v-if="form.errors.title" class="mt-1 text-xs text-rose-600" v-text="form.errors.title"/>
                    </div>
                    <div>
                        <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.input')"/>
                            <field-info-button :title="t('evaluation.input')" :text="t('evaluation.info.input')"/>
                        </div>
                        <select-input v-if="records.length" v-model="form.record_id" :options="recordOptions"/>
                        <textarea v-if="!form.record_id" v-model="form.context_text" rows="5" class="mt-2 w-full rounded-md border border-slate-300 bg-white p-2 dark:border-slate-600 dark:bg-slate-800"/>
                        <p v-if="form.errors.context_text" class="mt-1 text-xs text-rose-600" v-text="form.errors.context_text"/>
                    </div>
                    <div>
                        <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.note')"/>
                            <field-info-button :title="t('evaluation.note')" :text="t('evaluation.info.note')"/>
                        </div>
                        <text-input v-model="form.instruction_note"/>
                    </div>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div>
                            <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.mustInclude')"/>
                            <field-info-button :title="t('evaluation.mustInclude')" :text="t('evaluation.info.mustInclude')"/>
                        </div>
                            <textarea v-model="form.must_include_text" rows="4" class="w-full rounded-md border border-slate-300 bg-white p-2 dark:border-slate-600 dark:bg-slate-800"/>
                        </div>
                        <div>
                            <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.mustNotInclude')"/>
                            <field-info-button :title="t('evaluation.mustNotInclude')" :text="t('evaluation.info.mustNotInclude')"/>
                        </div>
                            <textarea v-model="form.must_not_include_text" rows="4" class="w-full rounded-md border border-slate-300 bg-white p-2 dark:border-slate-600 dark:bg-slate-800"/>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500" v-text="t('evaluation.phrasesHelp')"/>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div>
                            <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.maxChars')"/>
                            <field-info-button :title="t('evaluation.maxChars')" :text="t('evaluation.info.maxChars')"/>
                        </div>
                            <text-input v-model="form.max_chars" input-type="number" min="1"/>
                        </div>
                        <label class="flex items-center gap-2 pt-6">
                            <switch-input v-model="form.is_active"/>
                            <span v-text="t('evaluation.active')"/>
                            <field-info-button :title="t('evaluation.active')" :text="t('evaluation.info.active')"/>
                        </label>
                    </div>
                    <div>
                        <div class="mb-1 flex items-center gap-1.5 font-medium">
                            <label v-text="t('evaluation.criteria')"/>
                            <field-info-button :title="t('evaluation.criteria')" :text="t('evaluation.info.criteria')"/>
                        </div>
                        <textarea v-model="form.judge_criteria" rows="3" :placeholder="t('evaluation.criteriaPlaceholder')" class="w-full rounded-md border border-slate-300 bg-white p-2 dark:border-slate-600 dark:bg-slate-800"/>
                    </div>
                    <div class="flex justify-end">
                        <simple-button color="green" :loading="form.processing" @click="saveCase"><span v-text="t('action.save')"/></simple-button>
                    </div>
                </div>
            </Modal>
        </teleport>

        <!--One run-->
        <teleport to="body">
            <Modal v-model="showRun" :header="t('evaluation.resultsTitle')" closeable close-button size="2xl">
                <p v-if="loadingRun" class="text-sm text-slate-400" v-text="t('evaluation.loading')"/>
                <div v-else-if="details" class="space-y-3 text-sm">
                    <p v-if="details.run.error" class="text-rose-600" v-text="details.run.error"/>
                    <div v-for="result in details.results" :key="result.id" class="rounded-lg border p-3" :class="result.passed ? 'border-emerald-200' : 'border-rose-200'">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium" v-text="result.case_title"/>
                            <span class="rounded-full px-2 py-0.5 text-xs" :class="result.passed ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'" v-text="`${result.passed ? t('evaluation.pass') : t('evaluation.fail')} · ${result.score}`"/>
                        </div>
                        <p v-if="result.error" class="mt-1 text-xs text-rose-600" v-text="result.error"/>
                        <ul v-if="result.checks?.length" class="mt-2 space-y-0.5 text-xs">
                            <li v-for="(check, index) in result.checks" :key="index" :class="check.ok ? 'text-emerald-700' : 'text-rose-700'">
                                <font-awesome-icon :icon="check.ok ? 'check' : 'triangle-exclamation'" class="mr-1"/>{{ check.label }}
                            </li>
                        </ul>
                        <p v-if="result.judge" class="mt-1 text-xs text-slate-600" v-text="t('evaluation.judgeResult', {score: result.judge.score, reason: result.judge.reason})"/>
                        <details v-if="result.response_text" class="mt-2">
                            <summary class="cursor-pointer text-xs text-slate-500" v-text="t('evaluation.answer')"/>
                            <pre class="mt-1 max-h-60 overflow-auto whitespace-pre-wrap rounded bg-slate-50 p-2 text-xs dark:bg-slate-900" v-text="result.response_text"/>
                        </details>
                    </div>
                </div>
            </Modal>
        </teleport>
    </div>
</template>

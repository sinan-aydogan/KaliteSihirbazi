<script setup>
import {ref, computed, onMounted} from "vue"
import {useForm, router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import AppLayout from "@/Layouts/AppLayout.vue"
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue"

/*Components*/
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import AiMarkdown from "@/Components/Ai/AiMarkdown.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"
import AgentPlayground from "./Components/AgentPlayground.vue"
import AgentVersionHistory from "./Components/AgentVersionHistory.vue"
import AgentDocuments from "./Components/AgentDocuments.vue"
import AgentEvaluation from "./Components/AgentEvaluation.vue"
import AgentCompare from "./Components/AgentCompare.vue"

const {t} = useI18n()

const props = defineProps({
    aiAgent: {type: Object, required: true},
    aiProviders: {type: Array, default: () => []},
    playgroundRecords: {type: Array, default: () => []},
    versions: {type: Array, default: () => []},
    documents: {type: Array, default: () => []},
    evalCases: {type: Array, default: () => []},
    evalRuns: {type: Array, default: () => []},
    draftEval: {type: Object, default: null},
    comparisonStats: {type: Object, default: () => ({setups: [], total: 0})},
    roles: {type: Array, default: () => []},
    ragSettings: {type: Object, default: () => ({mode: 'default', provider_id: null, model: null, top_k: 4})},
    embeddingStatus: {type: Object, default: () => ({model: '', engine_installed: false, model_installed: false, ready: false})},
    feedbackStats: {type: Object, default: () => ({total: 0, rated: 0, useful: 0, not_useful: 0, rate: null, reasons: [], by_version: []})},
})

/* The page's sections: one at a time, the chosen one is kept in the address (#test ...) so a reload or a shared link returns to it */
const sections = computed(() => ([
    {id: 'context', icon: 'brain', label: t('aiAgent.sections.context'), count: (props.aiAgent.memories?.length ?? 0) + (props.aiAgent.knowledgeBase?.length ?? 0)},
    {id: 'documents', icon: 'file-import', label: t('aiAgent.sections.documents'), count: props.documents.length},
    {id: 'test', icon: 'flask', label: t('aiAgent.sections.test'), dot: !!props.aiAgent.draft},
    {id: 'evaluation', icon: 'chart-line', label: t('aiAgent.sections.evaluation'), count: props.evalCases.length},
    {id: 'versions', icon: 'clock-rotate-left', label: t('aiAgent.sections.versions'), count: props.versions.length},
    {id: 'history', icon: 'thumbs-up', label: t('aiAgent.sections.history'), count: props.feedbackStats.total},
]))
const isEmbeddingAgent = computed(() => props.aiAgent.module_key === 'embedding')
const section = ref('context')
const showSection = (id) => {
    section.value = id
    window.history.replaceState(window.history.state, '', `#${id}`)
}
onMounted(() => {
    const wanted = window.location.hash.slice(1)
    if (sections.value.some(item => item.id === wanted)) section.value = wanted
})

const activeTab = ref('memory')
const testMode = ref('single')
const tabs = computed(() => ([
    {id: 'memory', label: t('aiAgent.memory'), items: props.aiAgent.memories ?? []},
    {id: 'knowledge', label: t('aiAgent.knowledge'), items: props.aiAgent.knowledgeBase ?? []},
]))
const activeItems = computed(() => tabs.value.find(tab => tab.id === activeTab.value)?.items ?? [])

/*Memory / knowledge entry form*/
const showModal = ref(false)
const formType = ref('create')
const form = useForm({
    id: null,
    type: 'memory',
    title: '',
    content: '',
    sort_order: 0,
    is_active: true,
})

const openCreate = () => {
    form.reset()
    form.type = activeTab.value
    formType.value = 'create'
    showModal.value = true
}

const openEdit = (item) => {
    form.id = item.id
    form.type = item.type
    form.title = item.title
    form.content = item.content
    form.sort_order = item.sort_order
    form.is_active = item.is_active
    formType.value = 'update'
    showModal.value = true
}

const handleSubmit = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            showModal.value = false
        }
    }

    if (formType.value === 'create') {
        form.post(route('ai-agent-context.store', props.aiAgent.id), options)
    } else {
        form.put(route('ai-agent-context.update', form.id), options)
    }
}

const handleDelete = (id) => {
    router.delete(route('ai-agent-context.destroy', id), {preserveScroll: true})
}

const feedbackLabel = {
    useful: '👍',
    not_useful: '👎',
}
</script>

<template>
    <app-layout :title="aiAgent.name">
        <template #actionArea>
            <audit-trail-button model="ai-agent" :id="aiAgent.id"/>
            <simple-button type="route" :link="route('ai-agent.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('aiAgent.goBack')"/>
            </simple-button>
        </template>

        <div class="grid grid-cols-12 gap-4">
            <!--Summary card-->
            <div class="col-span-12 bg-white dark:bg-slate-800 rounded-lg p-4 shadow-sm">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <h2 class="text-lg font-semibold" v-text="aiAgent.name"/>
                    <span class="text-xs px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700" v-text="aiAgent.code"/>
                    <span v-if="aiAgent.is_default" class="text-xs px-2 py-0.5 rounded bg-emerald-100 text-emerald-700" v-text="t('aiAgent.isDefault')"/>
                    <span v-if="aiAgent.is_protected" class="text-xs px-2 py-0.5 rounded bg-amber-100 text-amber-700" v-text="t('aiAgent.protected')"/>
                    <span v-if="aiAgent.draft" class="text-xs px-2 py-0.5 rounded bg-amber-100 text-amber-700" :title="t('playground.draftHint')" v-text="t('playground.hasDraft')"/>
                    <span v-if="!aiAgent.is_active" class="text-xs px-2 py-0.5 rounded bg-rose-100 text-rose-700" v-text="t('aiAgent.isActive')"/>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-3" v-text="aiAgent.description"/>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.provider')"/>
                        <div v-text="aiAgent.provider?.name ?? '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.model')"/>
                        <div v-text="aiAgent.model || '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.moduleKey')"/>
                        <div v-text="aiAgent.module_key || '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.temperature')"/>
                        <div v-text="aiAgent.temperature ?? '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.topP')"/>
                        <div v-text="aiAgent.top_p ?? '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.maxTokens')"/>
                        <div v-text="aiAgent.max_tokens ?? '-'"/>
                    </div>
                </div>
            </div>

            <!--Sections-->
            <div v-if="isEmbeddingAgent" class="col-span-12 rounded-lg border border-sky-200 bg-sky-50/60 p-4 text-sm text-slate-600 dark:border-sky-900/50 dark:bg-sky-900/10 dark:text-slate-300">
                <p class="mb-1 font-medium text-sky-800 dark:text-sky-200" v-text="t('aiAgent.embedding.title')"/>
                <p class="whitespace-pre-line" v-text="t('aiAgent.embedding.showHelp')"/>
                <p class="mt-2">
                    <span :class="embeddingStatus.ready ? 'text-emerald-700 dark:text-emerald-300' : 'text-amber-700 dark:text-amber-300'"
                          v-text="embeddingStatus.ready ? t('documents.status_ready', {model: embeddingStatus.model}) : t(embeddingStatus.engine_installed ? 'documents.status_missingModel' : 'documents.status_missingEngine', {model: embeddingStatus.model})"/>
                </p>
            </div>

            <nav v-if="!isEmbeddingAgent" class="col-span-12 flex gap-1 overflow-x-auto border-b border-slate-200 dark:border-slate-700" role="tablist">
                <button v-for="item in sections" :key="item.id" type="button" role="tab" :aria-selected="section === item.id"
                        class="relative flex shrink-0 items-center gap-2 px-4 py-2.5 text-sm font-medium"
                        :class="section === item.id ? 'border-b-2 border-purple-600 text-purple-700 dark:text-purple-300' : 'text-slate-500 hover:text-slate-700 dark:hover:text-slate-200'"
                        @click="showSection(item.id)">
                    <font-awesome-icon :icon="item.icon"/>
                    <span v-text="item.label"/>
                    <span v-if="item.count" class="rounded-full bg-slate-100 px-1.5 text-xs text-slate-500 dark:bg-slate-700" v-text="item.count"/>
                    <span v-if="item.dot" class="h-2 w-2 rounded-full bg-amber-500" :title="t('playground.hasDraft')"/>
                </button>
            </nav>

            <!--Memory / knowledge tabs-->
            <div v-show="!isEmbeddingAgent && section === 'context'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm">
                <div class="flex border-b border-slate-200 dark:border-slate-700">
                    <button
                        v-for="tab in tabs" :key="tab.id"
                        class="px-4 py-3 text-sm font-medium"
                        :class="activeTab === tab.id ? 'border-b-2 border-sky-600 text-sky-600' : 'text-slate-500'"
                        @click="activeTab = tab.id"
                        v-text="`${tab.label} (${tab.items.length})`"
                    />
                </div>
                <p class="text-xs text-slate-400 px-4 pt-3" v-text="activeTab === 'memory' ? t('aiAgent.memoryDesc') : t('aiAgent.knowledgeDesc')"/>
                <div class="p-4">
                    <simple-button color="green" class="mb-3" @click="openCreate">
                        <font-awesome-icon icon="plus" class="mr-2"/>
                        <span v-text="t('aiAgent.addContext')"/>
                    </simple-button>

                    <p v-if="!activeItems.length" class="text-sm text-slate-400" v-text="t('aiAgent.noContext')"/>

                    <div v-for="item in activeItems" :key="item.id" class="border border-slate-100 dark:border-slate-700 rounded p-3 mb-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-medium" :class="{'opacity-50': !item.is_active}" v-text="item.title"/>
                            <div class="flex gap-2 shrink-0">
                                <font-awesome-icon icon="pen" class="cursor-pointer text-slate-400 hover:text-sky-600" @click="openEdit(item)"/>
                                <font-awesome-icon icon="trash" class="cursor-pointer text-slate-400 hover:text-rose-600" @click="handleDelete(item.id)"/>
                            </div>
                        </div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 whitespace-pre-line" v-text="item.content"/>
                    </div>
                </div>
            </div>

            <!--Feedback-->
            <div v-show="!isEmbeddingAgent && section === 'history'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <h3 class="font-semibold mb-3">
                    <font-awesome-icon icon="thumbs-up" class="mr-2 text-purple-500"/>
                    <span v-text="t('feedbackStats.title')"/>
                </h3>
                <p v-if="!feedbackStats.rated" class="text-sm text-slate-400" v-text="t('feedbackStats.empty', {total: feedbackStats.total})"/>
                <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <div class="text-3xl font-semibold" :class="feedbackStats.rate >= 70 ? 'text-emerald-600' : feedbackStats.rate >= 40 ? 'text-amber-600' : 'text-rose-600'"
                             v-text="`%${feedbackStats.rate}`"/>
                        <div class="text-sm text-slate-500" v-text="t('feedbackStats.summary', {useful: feedbackStats.useful, rated: feedbackStats.rated, total: feedbackStats.total})"/>
                    </div>
                    <div>
                        <div class="mb-1 text-sm text-slate-400" v-text="t('feedbackStats.reasons')"/>
                        <p v-if="!feedbackStats.reasons.length" class="text-sm text-slate-400" v-text="t('feedbackStats.noReasons')"/>
                        <ul v-else class="space-y-1 text-sm">
                            <li v-for="item in feedbackStats.reasons" :key="item.reason" class="flex justify-between gap-3">
                                <span v-text="t(`ai.feedbackReasons.${item.reason}`)"/>
                                <span class="font-medium" v-text="item.count"/>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <div class="mb-1 text-sm text-slate-400" v-text="t('feedbackStats.byVersion')"/>
                        <ul class="space-y-1 text-sm">
                            <li v-for="item in feedbackStats.by_version" :key="item.version" class="flex justify-between gap-3">
                                <span v-text="`v${item.version}`"/>
                                <span>
                                    <span class="text-emerald-600" v-text="`👍 ${item.useful}`"/>
                                    <span class="ml-2 text-rose-600" v-text="`👎 ${item.not_useful}`"/>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--Documents (RAG)-->
            <div v-show="!isEmbeddingAgent && section === 'documents'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <h3 class="font-semibold mb-3">
                    <font-awesome-icon icon="file-import" class="mr-2 text-purple-500"/>
                    <span v-text="t('documents.title')"/>
                </h3>
                <agent-documents :agent="aiAgent" :documents="documents" :roles="roles" :providers="aiProviders" :settings="ragSettings" :embedding-status="embeddingStatus"/>
            </div>

            <!--Evaluation-->
            <div v-show="!isEmbeddingAgent && section === 'evaluation'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <h3 class="font-semibold mb-3">
                    <font-awesome-icon icon="chart-line" class="mr-2 text-purple-500"/>
                    <span v-text="t('evaluation.title')"/>
                </h3>
                <agent-evaluation :agent="aiAgent" :cases="evalCases" :runs="evalRuns" :records="playgroundRecords"
                                  :provider="aiProviders.find(provider => provider.id === aiAgent.ai_provider_id) ?? null"/>
            </div>

            <!--Test area-->
            <div v-show="!isEmbeddingAgent && section === 'test'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-semibold">
                        <font-awesome-icon icon="flask" class="mr-2 text-purple-500"/>
                        <span v-text="t('playground.title')"/>
                    </h3>
                    <div class="inline-flex overflow-hidden rounded-md border border-slate-200 text-sm dark:border-slate-600">
                        <button v-for="mode in ['single', 'compare']" :key="mode" type="button" class="px-3 py-1"
                                :class="testMode === mode ? 'bg-purple-600 text-white' : 'bg-white text-slate-600 dark:bg-slate-800 dark:text-slate-300'"
                                @click="testMode = mode" v-text="t(`compare.mode.${mode}`)"/>
                    </div>
                </div>
                <agent-compare v-if="testMode === 'compare'" :agent="aiAgent" :records="playgroundRecords" :versions="versions" :stats="comparisonStats"
                               :provider="aiProviders.find(provider => provider.id === aiAgent.ai_provider_id) ?? null"/>
                <agent-playground v-else :agent="aiAgent" :records="playgroundRecords" :eval-case-count="evalCases.length" :draft-eval="draftEval"
                                  :provider="aiProviders.find(provider => provider.id === aiAgent.ai_provider_id) ?? null"/>
            </div>

            <!--Version history-->
            <div v-show="!isEmbeddingAgent && section === 'versions'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <h3 class="font-semibold mb-3">
                    <font-awesome-icon icon="clock-rotate-left" class="mr-2 text-purple-500"/>
                    <span v-text="t('versions.title')"/>
                </h3>
                <agent-version-history :versions="versions" :providers="aiProviders"/>
            </div>

            <!--Suggestion history-->
            <div v-show="!isEmbeddingAgent && section === 'history'" class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <h3 class="font-semibold mb-3" v-text="t('aiAgent.suggestions')"/>
                <p v-if="!aiAgent.suggestions?.length" class="text-sm text-slate-400" v-text="t('aiAgent.noContext')"/>
                <div v-for="suggestion in aiAgent.suggestions ?? []" :key="suggestion.id" class="border-t border-slate-100 dark:border-slate-700 py-2 text-sm">
                    <div class="flex items-center justify-between gap-2 text-slate-400">
                        <span v-text="`${suggestion.requested_by?.name ?? '-'} · ${new Date(suggestion.created_at).toLocaleString('tr-TR')}${suggestion.agent_version ? ` · v${suggestion.agent_version.version}` : ''}`"/>
                        <span v-if="suggestion.feedback" v-text="feedbackLabel[suggestion.feedback] + (suggestion.feedback_reason ? ` ${t(`ai.feedbackReasons.${suggestion.feedback_reason}`)}` : '')"/>
                    </div>
                    <p v-if="suggestion.applied_fields?.length" class="mt-1 text-xs text-emerald-600">
                        <font-awesome-icon icon="circle-check" class="mr-1"/>
                        <span v-text="`${t('ai.appliedTo')}: ` + suggestion.applied_fields.map(entry => t(`ai.fieldLabels.${entry.field}`) + (entry.edited ? ` (${t('ai.appliedEdited')})` : '')).join(', ')"/>
                    </p>
                    <AiMarkdown v-if="suggestion.response_text !== undefined" :text="suggestion.response_text ?? ''"/>
                    <p v-else class="italic text-slate-400" v-text="t('aiAgent.hiddenPersonalData')"/>
                </div>
            </div>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="t('aiAgent.addContext')" closeable close-button>
                <Form full-size>
                    <FormSection bg-less>
                        <div class="col-span-12 rounded-lg border border-sky-200 bg-sky-50/60 p-3 text-xs text-slate-600 dark:border-sky-900/50 dark:bg-sky-900/10 dark:text-slate-300">
                            <p class="mb-1 font-medium text-sky-800 dark:text-sky-200" v-text="t(`aiAgent.contextHelp.${form.type}.title`)"/>
                            <ul class="list-disc space-y-0.5 pl-4">
                                <li v-for="tip in ['one', 'two', 'three', 'four']" :key="tip" v-text="t(`aiAgent.contextHelp.${form.type}.${tip}`)"/>
                            </ul>
                        </div>
                        <input-group class="col-span-12" labelFor="title">
                            <template #label>
                                <span class="inline-flex items-center gap-1">
                                    {{ t('aiAgent.contextTitle') }}
                                    <field-info-button :title="t('aiAgent.contextTitle')" :text="t(`aiAgent.contextHelp.${form.type}.titleInfo`)"/>
                                </span>
                            </template>
                            <text-input v-model="form.title"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="content">
                            <template #label>
                                <span class="inline-flex items-center gap-1">
                                    {{ t('aiAgent.contextContent') }}
                                    <field-info-button :title="t('aiAgent.contextContent')" :text="t(`aiAgent.contextHelp.${form.type}.contentInfo`)"/>
                                </span>
                            </template>
                            <text-area-input v-model="form.content" rows="5"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="is_active">
                            <template #label>
                                <span class="inline-flex items-center gap-1">
                                    {{ t('aiAgent.isActive') }}
                                    <field-info-button :title="t('aiAgent.isActive')" :text="t('aiAgent.contextHelp.activeInfo')"/>
                                </span>
                            </template>
                            <switch-input v-model="form.is_active"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(`action.${formType === 'create' ? 'create' : 'update'}`)" color="green" @click="handleSubmit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

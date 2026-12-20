<script setup>
import {computed, onBeforeUnmount, onMounted, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"

/*
 * The documents an agent draws passages from: upload (PDF, DOCX, TXT, MD, CSV), who may have a document's passages
 * used for them, re-indexing, and how passages are found (embedding service + model, or keywords).
 */
const {t} = useI18n()

const props = defineProps({
    agent: {type: Object, required: true},
    documents: {type: Array, default: () => []},
    roles: {type: Array, default: () => []},
    providers: {type: Array, default: () => []},
    settings: {type: Object, default: () => ({mode: 'default', provider_id: null, model: null, top_k: 4})},
    // is the built-in embedding model usable: {model, engine_installed, model_installed, ready}
    embeddingStatus: {type: Object, default: () => ({model: '', engine_installed: false, model_installed: false, ready: false})},
})

/* The guide: topic -> its paragraphs (keys "ex..." are worked examples) */
const guide = [
    {id: 'parts', items: ['p1', 'p2', 'p3', 'p4']},
    {id: 'types', items: ['p1', 'p2', 'p3', 'p4', 'p5']},
    {id: 'roles', items: ['p1', 'p2', 'ex', 'p3']},
    {id: 'compare', items: ['p1', 'p2', 'p3', 'ex1', 'ex2', 'ex3', 'p4']},
    {id: 'model', items: ['p1', 'p2', 'p3', 'p4', 'p5', 'p6']},
]

const upload = useForm({file: null, title: '', allowed_roles: []})
const fileInput = ref(null)

const submitUpload = () => {
    upload.post(route('ai-agent-document.store', props.agent.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            upload.reset()
            if (fileInput.value) fileInput.value.value = ''
        },
    })
}

const toggleRole = (id) => {
    upload.allowed_roles = upload.allowed_roles.includes(id) ? upload.allowed_roles.filter(r => r !== id) : [...upload.allowed_roles, id]
}

/* Per document: roles, re-index, delete */
const editing = ref(null)
const editForm = useForm({title: '', allowed_roles: []})
const edit = (document) => {
    editing.value = document.id
    editForm.title = document.title
    editForm.allowed_roles = document.allowed_roles ?? []
}
const toggleEditRole = (id) => {
    editForm.allowed_roles = editForm.allowed_roles.includes(id) ? editForm.allowed_roles.filter(r => r !== id) : [...editForm.allowed_roles, id]
}
const saveEdit = (document) => editForm.put(route('ai-agent-document.update', document.id), {preserveScroll: true, onSuccess: () => { editing.value = null }})
const reindex = (document) => router.post(route('ai-agent-document.reindex', document.id), {}, {preserveScroll: true})
const reindexAll = () => router.post(route('ai-agent-document.reindex-all', props.agent.id), {}, {preserveScroll: true})
const remove = (document) => {
    if (window.confirm(t('documents.deleteConfirm', {title: document.title}))) router.delete(route('ai-agent-document.destroy', document.id), {preserveScroll: true})
}

/* Search settings */
const search = useForm({mode: props.settings.mode ?? 'default', provider_id: props.settings.provider_id ?? '', model: props.settings.model ?? '', top_k: props.settings.top_k ?? 4})
const modeOptions = computed(() => [
    {id: 'default', label: t('documents.mode.default')},
    {id: 'keyword', label: t('documents.mode.keyword')},
    {id: 'custom', label: t('documents.mode.custom')},
])
// the built-in engine's own chat models cannot embed: only other services are offered for a custom choice
const providerOptions = computed(() => [
    {id: '', label: t('documents.pickService')},
    ...props.providers.filter(p => p.driver !== 'local').map(p => ({id: p.id, label: p.is_local ? `${p.name} (${t('aiAgent.localSuffix')})` : p.name})),
])
const saveSearch = () => search.transform(data => ({
    mode: data.mode,
    top_k: data.top_k,
    provider_id: data.mode === 'custom' ? (data.provider_id || null) : null,
    model: data.mode === 'custom' ? data.model : null,
})).put(route('ai-agent.rag', props.agent.id), {preserveScroll: true})

const sizeOf = (bytes) => bytes > 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`
const statusClass = {
    ready: 'bg-emerald-100 text-emerald-800',
    pending: 'bg-slate-100 text-slate-700',
    indexing: 'bg-sky-100 text-sky-800',
    failed: 'bg-rose-100 text-rose-800',
}

/* While something is being indexed the list refreshes itself */
let timer = null
const busy = computed(() => props.documents.some(d => ['pending', 'indexing'].includes(d.status)))
onMounted(() => {
    timer = setInterval(() => {
        if (busy.value) router.reload({only: ['documents'], preserveScroll: true})
    }, 4000)
})
onBeforeUnmount(() => clearInterval(timer))
</script>

<template>
    <div class="space-y-4">
        <p class="text-sm text-slate-500" v-text="t('documents.help')"/>

        <!--Guide-->
        <details class="rounded-lg border border-sky-200 bg-sky-50/50 p-3 text-sm dark:border-sky-900/50 dark:bg-sky-900/10" :open="!documents.length">
            <summary class="cursor-pointer font-medium text-sky-800 dark:text-sky-200">
                <font-awesome-icon icon="circle-info" class="mr-2"/>
                <span v-text="t('documents.guide.title')"/>
            </summary>
            <div class="mt-3 space-y-2">
                <details v-for="topic in guide" :key="topic.id" class="rounded-md border border-sky-100 bg-white/70 p-2 dark:border-slate-700 dark:bg-slate-800/50">
                    <summary class="cursor-pointer font-medium text-slate-700 dark:text-slate-200" v-text="t(`documents.guide.${topic.id}.title`)"/>
                    <div class="mt-2 space-y-1.5 text-xs text-slate-600 dark:text-slate-300">
                        <template v-for="item in topic.items" :key="item">
                            <p v-if="item.startsWith('ex')" class="whitespace-pre-line rounded border-l-2 border-sky-400 bg-sky-50 px-2 py-1.5 dark:bg-slate-900/40" v-text="t(`documents.guide.${topic.id}.${item}`)"/>
                            <p v-else class="whitespace-pre-line" v-text="t(`documents.guide.${topic.id}.${item}`)"/>
                        </template>
                    </div>
                </details>
            </div>
        </details>

        <!--Upload-->
        <div class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-5">
                    <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                        <span v-text="t('documents.file')"/>
                        <field-info-button :title="t('documents.file')" :text="t('documents.info.file')"/>
                    </div>
                    <input ref="fileInput" type="file" accept=".pdf,.docx,.txt,.md,.csv" class="w-full text-sm" @change="upload.file = $event.target.files[0] ?? null">
                    <p v-if="upload.errors.file" class="mt-1 text-xs text-rose-600" v-text="upload.errors.file"/>
                </div>
                <div class="md:col-span-5">
                    <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                        <span v-text="t('documents.titleLabel')"/>
                        <field-info-button :title="t('documents.titleLabel')" :text="t('documents.info.title')"/>
                    </div>
                    <text-input v-model="upload.title" :placeholder="t('documents.titlePlaceholder')"/>
                </div>
                <div class="md:col-span-2 md:text-right">
                    <simple-button color="green" :loading="upload.processing" :disabled="!upload.file" @click="submitUpload">
                        <font-awesome-icon icon="file-import" class="mr-2"/>
                        <span v-text="t('documents.upload')"/>
                    </simple-button>
                </div>
            </div>
            <div v-if="roles.length" class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600 dark:text-slate-300">
                <span class="inline-flex items-center gap-1.5 font-medium">
                    <span v-text="t('documents.visibleTo')"/>
                    <field-info-button :title="t('documents.visibleTo')" :text="t('documents.info.roles')"/>
                </span>
                <label v-for="role in roles" :key="role.id" class="flex items-center gap-1.5">
                    <input type="checkbox" class="rounded" :checked="upload.allowed_roles.includes(role.id)" @change="toggleRole(role.id)">
                    <span v-text="role.name"/>
                </label>
                <span class="text-slate-400" v-text="t('documents.visibleToHelp')"/>
            </div>
        </div>

        <!--List-->
        <p v-if="!documents.length" class="text-sm text-slate-400" v-text="t('documents.none')"/>
        <ul v-else class="space-y-2">
            <li v-for="document in documents" :key="document.id" class="rounded-lg border border-slate-200 p-3 text-sm dark:border-slate-700">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="min-w-0">
                        <span class="font-medium" v-text="document.title"/>
                        <span class="ml-2 text-xs text-slate-400" v-text="`${document.file_name ?? ''} · ${sizeOf(document.size)} · ${t('documents.chunks', {count: document.chunk_count})}`"/>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full px-2 py-0.5 text-xs" :class="statusClass[document.status]" v-text="t(`documents.status.${document.status}`)"/>
                        <button type="button" class="text-slate-500 hover:text-slate-800" :title="t('documents.roles')" @click="editing === document.id ? editing = null : edit(document)"><font-awesome-icon icon="user-lock"/></button>
                        <button type="button" class="text-slate-500 hover:text-slate-800" :title="t('documents.reindex')" @click="reindex(document)"><font-awesome-icon icon="rotate-left"/></button>
                        <button type="button" class="text-rose-500 hover:text-rose-700" :title="t('action.delete')" @click="remove(document)"><font-awesome-icon icon="trash"/></button>
                    </div>
                </div>
                <p v-if="document.error" class="mt-1 text-xs" :class="document.status === 'failed' ? 'text-rose-600' : 'text-amber-700'" v-text="document.error"/>
                <p v-if="document.allowed_roles?.length" class="mt-1 text-xs text-slate-500" v-text="`${t('documents.visibleTo')} ${roles.filter(r => document.allowed_roles.includes(r.id)).map(r => r.name).join(', ')}`"/>
                <div v-if="editing === document.id" class="mt-2 space-y-2 rounded bg-slate-50 p-2 dark:bg-slate-900/40">
                    <text-input v-model="editForm.title"/>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs">
                        <label v-for="role in roles" :key="role.id" class="flex items-center gap-1.5">
                            <input type="checkbox" class="rounded" :checked="editForm.allowed_roles.includes(role.id)" @change="toggleEditRole(role.id)">
                            <span v-text="role.name"/>
                        </label>
                    </div>
                    <simple-button color="green" size="sm" :loading="editForm.processing" @click="saveEdit(document)"><span v-text="t('action.save')"/></simple-button>
                </div>
            </li>
        </ul>

        <!--How passages are found-->
        <div class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
            <p class="mb-1 flex items-center gap-1.5 text-sm font-medium text-slate-700 dark:text-slate-200">
                <span v-text="t('documents.searchTitle')"/>
                <field-info-button :title="t('documents.searchTitle')" :text="t('documents.info.search')"/>
            </p>
            <p class="mb-2 text-xs text-slate-500" v-text="t('documents.searchHelp')"/>
            <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                        <span v-text="t('documents.searchMode')"/>
                        <field-info-button :title="t('documents.searchMode')" :text="t('documents.info.mode')"/>
                    </div>
                    <select-input v-model="search.mode" :options="modeOptions"/>
                </div>
                <template v-if="search.mode === 'custom'">
                    <div class="md:col-span-3">
                        <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                            <span v-text="t('documents.embedService')"/>
                            <field-info-button :title="t('documents.embedService')" :text="t('documents.info.service')"/>
                        </div>
                        <select-input v-model="search.provider_id" :options="providerOptions"/>
                    </div>
                    <div class="md:col-span-3">
                        <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                            <span v-text="t('documents.embedModel')"/>
                            <field-info-button :title="t('documents.embedModel')" :text="t('documents.info.model')"/>
                        </div>
                        <text-input v-model="search.model" :placeholder="t('documents.modelPlaceholder')"/>
                    </div>
                </template>
                <div :class="search.mode === 'custom' ? 'md:col-span-2' : 'md:col-span-2 md:col-start-5'">
                    <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-slate-600 dark:text-slate-300">
                        <span v-text="t('documents.topK')"/>
                        <field-info-button :title="t('documents.topK')" :text="t('documents.info.topK')"/>
                    </div>
                    <text-input v-model="search.top_k" input-type="number" min="1" max="10"/>
                </div>
                <div class="flex items-end gap-2 md:col-span-2 md:justify-end">
                    <simple-button color="green" :loading="search.processing" @click="saveSearch"><span v-text="t('action.save')"/></simple-button>
                </div>
            </div>
            <p v-for="(message, key) in search.errors" :key="key" class="mt-1 text-xs text-rose-600" v-text="message"/>
            <!--Built-in embedding model status-->
            <div v-if="search.mode === 'default'" class="mt-2 flex items-start gap-2 rounded-md p-2 text-xs"
                 :class="embeddingStatus.ready ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-200' : 'bg-amber-50 text-amber-800 dark:bg-amber-900/20 dark:text-amber-200'">
                <font-awesome-icon :icon="embeddingStatus.ready ? 'check' : 'triangle-exclamation'" class="mt-0.5 shrink-0"/>
                <span v-if="embeddingStatus.ready" v-text="t('documents.status_ready', {model: embeddingStatus.model})"/>
                <span v-else v-text="t(embeddingStatus.engine_installed ? 'documents.status_missingModel' : 'documents.status_missingEngine', {model: embeddingStatus.model})"/>
            </div>
            <div v-if="documents.length" class="mt-2">
                <simple-button color="neutral" size="sm" @click="reindexAll">
                    <font-awesome-icon icon="rotate-left" class="mr-1"/>
                    <span v-text="t('documents.reindexAll')"/>
                </simple-button>
            </div>
        </div>
    </div>
</template>

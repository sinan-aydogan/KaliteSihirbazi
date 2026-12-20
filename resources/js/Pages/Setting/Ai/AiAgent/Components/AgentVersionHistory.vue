<script setup>
/**
 * The agent's version history: every change to its instructions, model, sampling settings, memory
 * or knowledge base is a version. A version can be compared with another one and rolled back to
 * (a rollback is itself a new version, nothing is rewritten).
 */
import {computed, ref} from "vue"
import {router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import {changedFields, lineDiff} from "@/Functions/lineDiff.js"

const {t} = useI18n()

const props = defineProps({
    // newest first
    versions: {type: Array, default: () => []},
    providers: {type: Array, default: () => []},
})

const fieldLabels = computed(() => ({
    system_instructions: t('aiAgent.systemInstructions'),
    ai_provider_id: t('aiAgent.provider'),
    model: t('aiAgent.model'),
    temperature: t('aiAgent.temperature'),
    top_p: t('aiAgent.topP'),
    max_tokens: t('aiAgent.maxTokens'),
    output_schema: t('aiAgent.schema.title'),
    tools: t('aiAgent.tools.title'),
    contexts: t('versions.memoryAndKnowledge'),
}))

const previousOf = (version) => props.versions.find(candidate => candidate.version < version.version) ?? null
const changesOf = (version) => previousOf(version) ? changedFields(previousOf(version), version) : []

const providerName = (id) => props.providers.find(provider => provider.id === id)?.name ?? (id ? `#${id}` : '-')
const show = (value, key) => {
    if (key === 'ai_provider_id') return providerName(value)
    if (key === 'output_schema') return value?.length ? value.map(field => field.key).join(', ') : t('aiAgent.schema.none')
    if (key === 'tools') return value?.length ? value.join(', ') : '-'
    return value ?? '-'
}

/*Comparison*/
const showDiff = ref(false)
const shown = ref(null)
const comparedWith = ref(null)

const open = (version) => {
    shown.value = version
    comparedWith.value = previousOf(version)?.version ?? null
    showDiff.value = true
}

const base = computed(() => props.versions.find(version => version.version === comparedWith.value) ?? null)
const compareOptions = computed(() => props.versions
    .filter(version => version.version !== shown.value?.version)
    .map(version => ({id: version.version, label: `v${version.version} · ${formatDate(version.created_at)}`})))

const settingChanges = computed(() => changedFields(base.value, shown.value)
    .filter(key => !['system_instructions', 'contexts'].includes(key))
    .map(key => ({key, label: fieldLabels.value[key], before: show(base.value?.[key], key), after: show(shown.value?.[key], key)})))
const instructionDiff = computed(() => shown.value ? lineDiff(base.value?.system_instructions, shown.value.system_instructions) : [])
const instructionsChanged = computed(() => instructionDiff.value.some(line => line.type !== 'same'))

const contextChanges = computed(() => {
    const key = (entry) => `${entry.type}|${entry.title}`
    const before = new Map((base.value?.contexts ?? []).map(entry => [key(entry), entry]))
    const after = new Map((shown.value?.contexts ?? []).map(entry => [key(entry), entry]))
    const changes = []
    after.forEach((entry, id) => {
        if (!before.has(id)) changes.push({kind: 'added', entry})
        else if (JSON.stringify(before.get(id)) !== JSON.stringify(entry)) changes.push({kind: 'changed', entry, previous: before.get(id)})
    })
    before.forEach((entry, id) => { if (!after.has(id)) changes.push({kind: 'removed', entry}) })
    return changes
})

const formatDate = (value) => value ? new Date(value).toLocaleString('tr-TR') : ''

const restore = (version) => {
    if (!window.confirm(t('versions.restoreConfirm', {version: version.version}))) return
    router.post(route('ai-agent-version.restore', version.id), {}, {preserveScroll: true})
}

const lineClasses = {
    same: 'text-slate-500',
    added: 'bg-emerald-50 text-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-200',
    removed: 'bg-rose-50 text-rose-800 line-through dark:bg-rose-900/20 dark:text-rose-200',
}
const linePrefix = {same: ' ', added: '+', removed: '−'}
</script>

<template>
    <div>
        <p class="mb-3 text-sm text-slate-500 dark:text-slate-400" v-text="t('versions.description')"/>
        <p v-if="!versions.length" class="text-sm text-slate-400" v-text="t('versions.empty')"/>

        <ol class="divide-y divide-slate-100 dark:divide-slate-700">
            <li v-for="(version, index) in versions" :key="version.id" class="flex flex-wrap items-center gap-3 py-2 text-sm">
                <span class="w-10 shrink-0 font-semibold text-slate-700 dark:text-slate-100" v-text="`v${version.version}`"/>
                <div class="min-w-0 flex-1">
                    <div class="text-slate-500 dark:text-slate-400">
                        <span v-text="formatDate(version.created_at)"/>
                        <span v-if="version.created_by"> · <span v-text="version.created_by.name"/></span>
                        <span v-if="index === 0" class="ml-2 rounded bg-emerald-100 px-1.5 py-0.5 text-xs text-emerald-700" v-text="t('versions.current')"/>
                    </div>
                    <div class="mt-0.5 flex flex-wrap items-center gap-1 text-xs">
                        <span v-if="version.change_note" class="italic text-slate-500" v-text="version.change_note"/>
                        <span v-for="key in changesOf(version)" :key="key" class="rounded bg-slate-100 px-1.5 py-0.5 dark:bg-slate-700" v-text="fieldLabels[key]"/>
                    </div>
                </div>
                <div class="flex shrink-0 gap-2">
                    <simple-button color="neutral" size="sm" @click="open(version)">
                        <font-awesome-icon icon="eye" class="mr-1"/>
                        <span v-text="t('versions.compare')"/>
                    </simple-button>
                    <simple-button v-if="index > 0" color="blue" size="sm" @click="restore(version)">
                        <font-awesome-icon icon="rotate-left" class="mr-1"/>
                        <span v-text="t('versions.restore')"/>
                    </simple-button>
                </div>
            </li>
        </ol>

        <teleport to="body">
            <Modal v-model="showDiff" :header="shown ? `v${shown.version}` : ''" closeable close-button max-width="4xl">
                <div v-if="shown" class="space-y-4 text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-slate-500" v-text="t('versions.comparedWith')"/>
                        <div class="w-64"><select-input v-model="comparedWith" :options="compareOptions"/></div>
                    </div>

                    <div v-if="settingChanges.length">
                        <h4 class="mb-1 font-semibold" v-text="t('versions.settings')"/>
                        <table class="w-full text-left text-xs">
                            <tr v-for="change in settingChanges" :key="change.key" class="border-t border-slate-100 dark:border-slate-700">
                                <td class="py-1 pr-3 text-slate-500" v-text="change.label"/>
                                <td class="py-1 pr-3 text-rose-700 line-through dark:text-rose-300" v-text="change.before"/>
                                <td class="py-1 text-emerald-700 dark:text-emerald-300" v-text="change.after"/>
                            </tr>
                        </table>
                    </div>

                    <div>
                        <h4 class="mb-1 font-semibold" v-text="fieldLabels.system_instructions"/>
                        <p v-if="!instructionsChanged" class="text-xs text-slate-400" v-text="t('versions.noInstructionChange')"/>
                        <pre class="max-h-80 overflow-auto rounded border border-slate-200 text-xs dark:border-slate-700"><code
                            v-for="(line, i) in instructionDiff" :key="i" class="block whitespace-pre-wrap px-2" :class="lineClasses[line.type]"
                            v-text="`${linePrefix[line.type]} ${line.text}`"/></pre>
                    </div>

                    <div v-if="contextChanges.length">
                        <h4 class="mb-1 font-semibold" v-text="fieldLabels.contexts"/>
                        <ul class="space-y-2">
                            <li v-for="(change, i) in contextChanges" :key="i" class="rounded border border-slate-200 p-2 text-xs dark:border-slate-700">
                                <span class="mr-2 rounded px-1.5 py-0.5"
                                      :class="{'bg-emerald-100 text-emerald-700': change.kind === 'added', 'bg-rose-100 text-rose-700': change.kind === 'removed', 'bg-amber-100 text-amber-700': change.kind === 'changed'}"
                                      v-text="t(`versions.${change.kind}`)"/>
                                <span class="text-slate-400" v-text="`${t(`aiAgent.${change.entry.type === 'memory' ? 'memory' : 'knowledge'}`)} · `"/>
                                <span class="font-medium" v-text="change.entry.title"/>
                                <p class="mt-1 whitespace-pre-line text-slate-500" v-text="change.entry.content"/>
                            </li>
                        </ul>
                    </div>
                </div>
            </Modal>
        </teleport>
    </div>
</template>

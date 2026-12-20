<script setup>
/**
 * AI audit trail: who ran which agent on which record, what was applied to a form, and every change to
 * agents, services and limits. Filter by person, agent, module, event and date; export the list as CSV.
 * When request texts are being stored, a system administrator can open the text of a run.
 */
import {computed, ref} from "vue"
import {router} from "@inertiajs/vue3"
import axios from "axios"
import {useI18n} from "vue-i18n"
import SettingLayout from "@/Layouts/SettingLayout.vue"
import useSettingMenu from "@/Sources/settingMenu.js"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"

const {t} = useI18n()
const {links} = useSettingMenu()

const props = defineProps({
    entries: {type: Object, required: true},
    filters: {type: Object, required: true},
    users: {type: Array, default: () => []},
    agents: {type: Array, default: () => []},
    events: {type: Array, default: () => []},
    promptsStored: {type: Boolean, default: false},
    retentionDays: {type: Number, default: 90},
})

const form = ref({...props.filters})
const clean = () => Object.fromEntries(Object.entries(form.value).filter(([, value]) => value !== null && value !== ''))
const apply = () => router.get(route('ai-audit.index'), clean(), {preserveState: true, preserveScroll: true})
const reset = () => {
    form.value = {user_id: null, agent_id: null, module: null, event: null, from: null, to: null}
    apply()
}
const exportUrl = computed(() => route('ai-audit.export', clean()))

const modules = [
    {id: 'App\\Models\\Capa', label: 'DÖF'},
    {id: 'App\\Models\\Problem', label: 'Uygunsuzluk'},
    {id: 'App\\Models\\HumanResources\\JobApplication\\JobApplication', label: 'İş Başvurusu'},
]

const promptModal = ref(false)
const promptText = ref('')
const promptLoading = ref(false)
const showPrompt = async (row) => {
    promptModal.value = true
    promptLoading.value = true
    promptText.value = ''
    try {
        const {data} = await axios.get(route('ai-audit.prompt', row.id))
        promptText.value = data.prompt ?? t('aiAudit.promptGone')
    } catch {
        promptText.value = t('aiAudit.promptGone')
    } finally {
        promptLoading.value = false
    }
}

const selectClass = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm dark:border-slate-600 dark:bg-slate-800'
</script>

<template>
    <setting-layout :title="t('settingMenu.aiAudit')" :links="links">
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-6">
                <label class="text-xs text-slate-500">{{ t('aiAudit.user') }}
                    <select v-model="form.user_id" :class="selectClass"><option :value="null">—</option><option v-for="u in users" :key="u.id" :value="u.id" v-text="u.name"/></select>
                </label>
                <label class="text-xs text-slate-500">{{ t('aiAudit.agent') }}
                    <select v-model="form.agent_id" :class="selectClass"><option :value="null">—</option><option v-for="a in agents" :key="a.id" :value="a.id" v-text="a.name"/></select>
                </label>
                <label class="text-xs text-slate-500">{{ t('aiAudit.module') }}
                    <select v-model="form.module" :class="selectClass"><option :value="null">—</option><option v-for="m in modules" :key="m.id" :value="m.id" v-text="m.label"/></select>
                </label>
                <label class="text-xs text-slate-500">{{ t('aiAudit.event') }}
                    <select v-model="form.event" :class="selectClass"><option :value="null">—</option><option v-for="e in events" :key="e.id" :value="e.id" v-text="e.label"/></select>
                </label>
                <label class="text-xs text-slate-500">{{ t('aiAudit.from') }}<input v-model="form.from" type="date" :class="selectClass"/></label>
                <label class="text-xs text-slate-500">{{ t('aiAudit.to') }}<input v-model="form.to" type="date" :class="selectClass"/></label>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <simple-button color="blue" @click="apply"><span v-text="t('aiAudit.apply')"/></simple-button>
                <simple-button color="neutral" @click="reset"><span v-text="t('aiAudit.reset')"/></simple-button>
                <a :href="exportUrl" class="ml-auto"><simple-button color="neutral"><font-awesome-icon icon="download" class="mr-2"/><span v-text="t('aiAudit.export')"/></simple-button></a>
            </div>

            <p class="text-xs text-slate-400" v-text="promptsStored ? t('aiAudit.promptsOn', {days: retentionDays}) : t('aiAudit.promptsOff')"/>

            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-slate-400">
                        <tr>
                            <th class="px-4 py-2" v-text="t('aiAudit.when')"/>
                            <th class="px-4 py-2" v-text="t('aiAudit.user')"/>
                            <th class="px-4 py-2" v-text="t('aiAudit.event')"/>
                            <th class="px-4 py-2" v-text="t('aiAudit.agent')"/>
                            <th class="px-4 py-2" v-text="t('aiAudit.record')"/>
                            <th class="px-4 py-2" v-text="t('aiAudit.service')"/>
                            <th class="px-4 py-2" v-text="t('aiAudit.detail')"/>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="!entries.data.length"><td colspan="7" class="px-4 py-8 text-center text-slate-400" v-text="t('aiAudit.empty')"/></tr>
                        <tr v-for="row in entries.data" :key="row.id" class="border-t border-slate-100 align-top dark:border-slate-700">
                            <td class="whitespace-nowrap px-4 py-2" v-text="row.at"/>
                            <td class="px-4 py-2" v-text="row.user"/>
                            <td class="px-4 py-2 font-medium text-slate-700 dark:text-slate-200" v-text="row.event_label"/>
                            <td class="px-4 py-2" v-text="row.agent ?? '-'"/>
                            <td class="px-4 py-2" v-text="row.record || '-'"/>
                            <td class="px-4 py-2" v-text="[row.provider, row.model].filter(Boolean).join(' · ') || '-'"/>
                            <td class="px-4 py-2 text-slate-500">
                                <span v-text="row.detail"/>
                                <button v-if="row.has_prompt" type="button" class="ml-2 text-xs text-blue-600 underline" @click="showPrompt(row)" v-text="t('aiAudit.showPrompt')"/>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="entries.links?.length > 3" class="flex flex-wrap gap-1">
                <template v-for="link in entries.links" :key="link.label">
                    <button v-if="link.url" type="button" class="rounded px-3 py-1 text-sm" :class="link.active ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-200'" @click="router.get(link.url, {}, {preserveState: true, preserveScroll: true})" v-html="link.label"/>
                </template>
            </div>
        </div>

        <teleport to="body">
            <Modal v-model="promptModal" :header="t('aiAudit.showPrompt')" closeable close-button>
                <p v-if="promptLoading" class="text-sm text-slate-400" v-text="t('aiAudit.loading')"/>
                <pre v-else class="max-h-[60vh] overflow-auto whitespace-pre-wrap rounded-lg bg-slate-50 p-3 text-xs text-slate-700 dark:bg-slate-900 dark:text-slate-200" v-text="promptText"/>
            </Modal>
        </teleport>
    </setting-layout>
</template>

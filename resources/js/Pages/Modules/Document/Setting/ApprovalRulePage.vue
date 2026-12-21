<script setup>
import {computed, ref} from "vue"
import {useForm, router} from "@inertiajs/vue3";
import SettingLayout from "@/Layouts/SettingLayout.vue";
import Menu from "./menu";
import Translates from "../translates";

import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"

/*
 * Rule sets that decide what happens to a document version once the AI review agent has scored it. Two modes:
 * "suggest" only shows the score to the reviewer; "auto_approve" lets the system approve it when EVERY condition holds.
 * Whatever is not clearly fine goes to the people, exactly as without AI.
 */
const props = defineProps({
    rules: {type: Array, default: () => []},
    criteriaSets: {type: Array, default: () => []},
    documentTypes: {type: Array, default: () => []},
    switches: {type: Object, required: true},
    stats: {type: Object, required: true},
})
const {links} = Menu()
const {t} = Translates();

/*Read when shown, so the texts follow the language the layout switches to after this page is set up*/
const info = computed(() => Object.fromEntries(['mode', 'min', 'ret', 'critical', 'mandatory', 'revisions', 'change', 'history', 'priority'].map((key) => [key, t(`approvalRule.info.${key}`)])))

const typeOptions = computed(() => [{id: 0, name: t('approvalRule.allTypes')}, ...props.documentTypes])
const modeOptions = computed(() => [{id: 'suggest', name: t('approvalRule.modeSuggestOption')}, {id: 'auto_approve', name: t('approvalRule.modeAuto')}])
const modeLabel = (mode) => t(mode === 'auto_approve' ? 'approvalRule.modeAuto' : 'approvalRule.modeSuggest')

const showModal = ref(false)
const editingId = ref(null)
const defaults = () => ({
    name: '', description: '', document_type_id: 0, document_criteria_set_id: props.criteriaSets[0]?.id ?? null,
    mode: 'suggest', min_score: 90, return_below: null, max_critical_findings: 0, require_mandatory: true, only_revisions: true,
    max_change_percent: null, min_human_approvals: 0, priority: 0, is_active: true,
})
const form = useForm(defaults())

const openCreate = () => {
    editingId.value = null
    form.defaults(defaults()).reset()
    form.clearErrors()
    showModal.value = true
}
const openEdit = (rule) => {
    editingId.value = rule.id
    form.clearErrors()
    Object.assign(form, defaults(), {...rule, document_type_id: rule.document_type_id ?? 0})
    showModal.value = true
}
const submit = () => {
    form.transform((data) => ({
        ...data,
        document_type_id: data.document_type_id || null,
        return_below: data.return_below === '' ? null : data.return_below,
        max_change_percent: data.max_change_percent === '' ? null : data.max_change_percent,
    }))
    const options = {preserveScroll: true, onSuccess: () => showModal.value = false}
    editingId.value ? form.put(route('document-approval-rule.update', editingId.value), options) : form.post(route('document-approval-rule.store'), options)
}
const remove = (rule) => {
    if (confirm(t('approvalRule.confirmDelete', {name: rule.name}))) router.delete(route('document-approval-rule.destroy', rule.id), {preserveScroll: true})
}

const setSwitch = (key, value) => {
    const warning = key === 'auto_approval' && value ? t('approvalRule.confirmSwitchOn') : null
    if (warning && !confirm(warning)) return
    router.post(route('document-approval-rule.switches'), {[key]: value}, {preserveScroll: true})
}

const errorOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []
const inputClass = "w-full h-10 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"
</script>

<template>
    <SettingLayout :title="t('approvalRule.title')" :sub-title="t('approvalRule.subTitle')" :links="links">
        <template #actionArea>
            <simple-button type="route" :link="route('document.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/><span v-text="t('approvalRule.back')"/>
            </simple-button>
            <simple-button color="green" :disabled="!criteriaSets.length" @click="openCreate">
                <font-awesome-icon icon="plus" class="mr-2"/><span v-text="t('approvalRule.new')"/>
            </simple-button>
        </template>

        <!--Switches: the emergency stop-->
        <div class="rounded-lg border p-4 dark:border-slate-600 dark:bg-slate-700"
             :class="switches.auto_approval ? 'border-amber-300 bg-amber-50' : 'bg-white'">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="font-semibold">
                        {{ t('approvalRule.switchLabel') }} <span :class="switches.auto_approval ? 'text-amber-700' : 'text-slate-500'">{{ t(switches.auto_approval ? 'approvalRule.on' : 'approvalRule.off') }}</span>
                        <FieldInfoButton :title="t('approvalRule.switchInfoTitle')" :text="t('approvalRule.switchInfo')"/>
                    </p>
                    <p class="text-xs text-slate-500" v-text="t('approvalRule.switchHelp')"/>
                </div>
                <simple-button :color="switches.auto_approval ? 'red' : 'green'" @click="setSwitch('auto_approval', !switches.auto_approval)">
                    <span>{{ t(switches.auto_approval ? 'approvalRule.stopAuto' : 'approvalRule.startAuto') }}</span>
                </simple-button>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-4 border-t pt-3 dark:border-slate-600">
                <div>
                    <p class="font-semibold">
                        {{ t('approvalRule.scoringLabel') }} <span :class="switches.scoring ? 'text-emerald-700' : 'text-slate-500'">{{ t(switches.scoring ? 'approvalRule.on' : 'approvalRule.off') }}</span>
                    </p>
                    <p class="text-xs text-slate-500" v-text="t('approvalRule.scoringHelp')"/>
                </div>
                <simple-button color="neutral" @click="setSwitch('scoring', !switches.scoring)"><span>{{ t(switches.scoring ? 'approvalRule.stopScoring' : 'approvalRule.startScoring') }}</span></simple-button>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                {{ t('approvalRule.statsToday') }} <strong>{{ stats.auto_approved_today }}</strong><template v-if="stats.daily_limit"> {{ t('approvalRule.statsLimit', {limit: stats.daily_limit}) }}</template>
                · {{ t('approvalRule.statsTotal') }} <strong>{{ stats.auto_approved_total }}</strong>
                · {{ t('approvalRule.statsReturned') }} <strong>{{ stats.auto_returned_total }}</strong>
                · {{ t('approvalRule.statsRevoked') }} <strong>{{ stats.revoked_total }}</strong>
            </p>
        </div>

        <div class="mt-4 rounded-lg border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900 dark:border-sky-800 dark:bg-sky-900/20 dark:text-sky-100">
            <p class="font-semibold" v-text="t('approvalRule.frameTitle')"/>
            <ul class="mt-1 list-disc space-y-1 pl-5">
                <li v-text="t('approvalRule.frame1')"/>
                <li v-text="t('approvalRule.frame2')"/>
                <li v-text="t('approvalRule.frame3')"/>
                <li v-text="t('approvalRule.frame4')"/>
            </ul>
        </div>

        <div v-if="!criteriaSets.length" class="mt-6 rounded-lg border border-dashed p-8 text-center text-sm text-slate-500">
            {{ t('approvalRule.needSetBefore') }} <a :href="route('document-criteria.index')" class="text-sky-600 underline">{{ t('approvalRule.needSetLink') }}</a> {{ t('approvalRule.needSetAfter') }}
        </div>
        <div v-else-if="!rules.length" class="mt-6 rounded-lg border border-dashed p-8 text-center text-sm text-slate-500">
            {{ t('approvalRule.noRules') }}
        </div>

        <div v-for="rule in rules" :key="rule.id" class="mt-4 rounded-lg border bg-white p-5 dark:border-slate-600 dark:bg-slate-700">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold">
                        {{ rule.name }}
                        <span class="ml-2 rounded px-2 py-0.5 text-xs" :class="rule.mode === 'auto_approve' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600'">{{ modeLabel(rule.mode) }}</span>
                        <span v-if="!rule.is_active" class="ml-1 rounded bg-slate-200 px-2 py-0.5 text-xs text-slate-600">{{ t('approvalRule.inactive') }}</span>
                    </h3>
                    <p class="text-xs text-slate-500">
                        {{ rule.document_type ? `${rule.document_type.code} — ${rule.document_type.name}` : t('approvalRule.allTypes') }}
                        · {{ t('approvalRule.criteriaSet') }}: {{ rule.criteria_set?.name }} · {{ t('approvalRule.priorityLabel') }} {{ rule.priority }}
                    </p>
                    <p v-if="rule.description" class="mt-1 text-sm text-slate-600 dark:text-slate-300" v-text="rule.description"/>
                </div>
                <div class="flex gap-2">
                    <simple-button color="blue" @click="openEdit(rule)"><span v-text="t('approvalRule.edit')"/></simple-button>
                    <simple-button color="red" @click="remove(rule)"><span v-text="t('approvalRule.delete')"/></simple-button>
                </div>
            </div>
            <ul class="mt-3 grid gap-x-6 gap-y-1 text-sm sm:grid-cols-2">
                <li>{{ t('approvalRule.minScoreLine') }} <strong>{{ rule.min_score }}</strong></li>
                <li>{{ t('approvalRule.maxCriticalLine') }} <strong>{{ rule.max_critical_findings }}</strong></li>
                <li v-if="rule.require_mandatory" v-text="t('approvalRule.mandatoryLine')"/>
                <li v-if="rule.only_revisions" v-text="t('approvalRule.onlyRevisionsLine')"/>
                <li v-if="rule.max_change_percent" v-text="t('approvalRule.maxChangeLine', {percent: '%' + rule.max_change_percent})"/>
                <li v-if="rule.min_human_approvals" v-text="t('approvalRule.minHumanLine', {count: rule.min_human_approvals})"/>
                <li v-if="rule.return_below" v-text="t('approvalRule.returnBelowLine', {score: rule.return_below})"/>
            </ul>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="t(editingId ? 'approvalRule.editHeader' : 'approvalRule.newHeader')" :sub-header="t('approvalRule.modalSub')" closeable close-button size="xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-8" labelFor="name" :label="t('approvalRule.fName')" :errors="errorOf('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-4" :label="t('approvalRule.fStatus')">
                            <label class="flex h-10 items-center gap-2 text-sm"><input type="checkbox" v-model="form.is_active" class="rounded"/> {{ t('approvalRule.fActive') }}</label>
                        </input-group>
                        <input-group class="col-span-6" :label="t('approvalRule.fType')" :errors="errorOf('document_type_id')">
                            <select-input v-model="form.document_type_id" :options="typeOptions" optionLabel="name"/>
                        </input-group>
                        <input-group class="col-span-6" :label="t('approvalRule.fCriteriaSet')" :errors="errorOf('document_criteria_set_id')">
                            <select-input v-model="form.document_criteria_set_id" :options="criteriaSets" optionLabel="name"/>
                        </input-group>
                        <input-group class="col-span-12" :errors="errorOf('mode')">
                            <template #label><span>{{ t('approvalRule.fMode') }}</span><FieldInfoButton :title="t('approvalRule.fMode')" :text="info.mode"/></template>
                            <select-input v-model="form.mode" :options="modeOptions" optionLabel="name"/>
                        </input-group>

                        <input-group class="col-span-4" :errors="errorOf('min_score')">
                            <template #label><span>{{ t('approvalRule.fMinScore') }}</span><FieldInfoButton :title="t('approvalRule.fMinScoreTitle')" :text="info.min"/></template>
                            <input v-model.number="form.min_score" type="number" min="1" max="100" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('return_below')">
                            <template #label><span>{{ t('approvalRule.fReturn') }}</span><FieldInfoButton :title="t('approvalRule.fReturnTitle')" :text="info.ret"/></template>
                            <input v-model.number="form.return_below" type="number" min="1" max="99" :placeholder="t('approvalRule.fReturnPlaceholder')" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('max_critical_findings')">
                            <template #label><span>{{ t('approvalRule.fCritical') }}</span><FieldInfoButton :title="t('approvalRule.fCriticalTitle')" :text="info.critical"/></template>
                            <input v-model.number="form.max_critical_findings" type="number" min="0" max="20" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('max_change_percent')">
                            <template #label><span>{{ t('approvalRule.fChange') }}</span><FieldInfoButton :title="t('approvalRule.fChangeTitle')" :text="info.change"/></template>
                            <input v-model.number="form.max_change_percent" type="number" min="1" max="100" :placeholder="t('approvalRule.fChangePlaceholder')" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('min_human_approvals')">
                            <template #label><span>{{ t('approvalRule.fHistory') }}</span><FieldInfoButton :title="t('approvalRule.fHistoryTitle')" :text="info.history"/></template>
                            <input v-model.number="form.min_human_approvals" type="number" min="0" max="100" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('priority')">
                            <template #label><span>{{ t('approvalRule.fPriority') }}</span><FieldInfoButton :title="t('approvalRule.fPriority')" :text="info.priority"/></template>
                            <input v-model.number="form.priority" type="number" min="0" max="1000" :class="inputClass"/>
                        </input-group>
                        <div class="col-span-6 flex items-center gap-2 text-sm">
                            <label class="flex items-center gap-2"><input type="checkbox" v-model="form.require_mandatory" class="rounded"/> {{ t('approvalRule.fMandatory') }}</label>
                            <FieldInfoButton :title="t('approvalRule.fMandatoryTitle')" :text="info.mandatory"/>
                        </div>
                        <div class="col-span-6 flex items-center gap-2 text-sm">
                            <label class="flex items-center gap-2"><input type="checkbox" v-model="form.only_revisions" class="rounded"/> {{ t('approvalRule.fOnlyRevisions') }}</label>
                            <FieldInfoButton :title="t('approvalRule.fOnlyRevisionsTitle')" :text="info.revisions"/>
                        </div>
                        <input-group class="col-span-12" :label="t('approvalRule.fDescription')" :errors="errorOf('description')">
                            <textarea v-model="form.description" rows="2" class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(editingId ? 'approvalRule.update' : 'approvalRule.create')" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </SettingLayout>
</template>

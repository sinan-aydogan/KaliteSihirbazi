<script setup>
import {computed, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import AppLayout from "@/Layouts/AppLayout.vue"
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"
import Translates from "./translates"

const {t} = Translates()

const props = defineProps({
    supplier: Object,
    metrics: {type: Object, default: () => ({})},
    criteria: {type: Array, default: () => []},
    approvalStatuses: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
})

const approvalColor = {
    pending: 'bg-slate-100 text-slate-700',
    approved: 'bg-emerald-100 text-emerald-700',
    conditional: 'bg-amber-100 text-amber-700',
    rejected: 'bg-rose-100 text-rose-700',
}
const gradeColor = {A: 'text-emerald-600', B: 'text-sky-600', C: 'text-amber-600', D: 'text-rose-600'}
const approvalLabel = (status) => props.approvalStatuses.find(s => s.id === status)?.label ?? status
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const formatScore = (value) => value === null || value === undefined ? '-' : Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 2})
const isDue = computed(() => props.supplier.next_evaluation_date && new Date(props.supplier.next_evaluation_date) <= new Date(Date.now() + 30 * 86400000))
const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const problemOptions = computed(() => props.supplier.problems.map(p => ({id: p.id, label: `${p.code} — ${p.title}`})))
const errorsOf = (form, key) => form.errors[key] ? [{$message: form.errors[key]}] : []
const today = () => new Date().toISOString().slice(0, 10)
const yearAgo = () => {
    const d = new Date()
    d.setFullYear(d.getFullYear() - 1)
    return d.toISOString().slice(0, 10)
}

const metricTiles = computed(() => [
    {key: 'nonconformities', value: props.metrics.nonconformities},
    {key: 'returns', value: props.metrics.returns, alert: true},
    {key: 'complaints', value: props.metrics.complaints},
    {key: 'scarsTotal', value: props.metrics.scars_total},
    {key: 'scarsOpen', value: props.metrics.scars_open, alert: true},
])

/* ---------- Evaluation ---------- */
const scoreOptions = [1, 2, 3, 4, 5].map(n => ({id: n, label: String(n)}))
const showEvaluation = ref(false)
const evaluationForm = useForm({
    period_start: yearAgo(),
    period_end: today(),
    evaluated_at: today(),
    scores: [],
    decision: null,
    notes: '',
})
const openEvaluation = () => {
    evaluationForm.reset()
    evaluationForm.clearErrors()
    evaluationForm.period_start = props.supplier.evaluations[0]?.period_end?.slice(0, 10) ?? yearAgo()
    evaluationForm.period_end = today()
    evaluationForm.evaluated_at = today()
    evaluationForm.scores = props.criteria.map(c => ({criterion_id: c.id, score: 3, note: ''}))
    showEvaluation.value = true
}
const liveTotal = computed(() => {
    const weights = Object.fromEntries(props.criteria.map(c => [c.id, c.weight]))
    const sum = evaluationForm.scores.reduce((a, s) => a + (weights[s.criterion_id] ?? 0), 0)
    if (!sum) return 0
    return Math.round(evaluationForm.scores.reduce((a, s) => a + (weights[s.criterion_id] ?? 0) * Number(s.score), 0) / sum * 20 * 100) / 100
})
const liveGrade = computed(() => liveTotal.value >= 85 ? 'A' : liveTotal.value >= 70 ? 'B' : liveTotal.value >= 50 ? 'C' : 'D')
const suggestedDecision = computed(() => ({A: 'approved', B: 'approved', C: 'conditional', D: 'rejected'})[liveGrade.value])
const decisionOptions = computed(() => [
    {id: null, label: `${t('term.autoDecision')} (${approvalLabel(suggestedDecision.value)})`},
    ...props.approvalStatuses.filter(s => s.id !== 'pending'),
])
const criterionOf = (id) => props.criteria.find(c => c.id === id)
const submitEvaluation = () => {
    evaluationForm.post(route('supplier-evaluation.store', props.supplier.id), {
        preserveScroll: true,
        onSuccess: () => showEvaluation.value = false,
    })
}
const expanded = ref(null)

/* ---------- Approval ---------- */
const showApproval = ref(false)
const approvalForm = useForm({
    approval_status: props.supplier.approval_status,
    approval_note: '',
    evaluation_period_months: props.supplier.evaluation_period_months,
    next_evaluation_date: props.supplier.next_evaluation_date?.slice(0, 10) ?? '',
})
const openApproval = () => {
    approvalForm.approval_status = props.supplier.approval_status
    approvalForm.approval_note = ''
    approvalForm.evaluation_period_months = props.supplier.evaluation_period_months
    approvalForm.next_evaluation_date = props.supplier.next_evaluation_date?.slice(0, 10) ?? ''
    approvalForm.clearErrors()
    showApproval.value = true
}
const submitApproval = () => {
    approvalForm.post(route('supplier-evaluation.approval', props.supplier.id), {
        preserveScroll: true,
        onSuccess: () => showApproval.value = false,
    })
}

/* ---------- SCAR ---------- */
const showScar = ref(false)
const scarForm = useForm({title: '', description: '', responsible_id: null, due_date: '', problem_id: null})
const openScar = (problem = null) => {
    scarForm.reset()
    scarForm.clearErrors()
    if (problem) {
        scarForm.problem_id = problem.id
        scarForm.title = `${problem.code} — ${problem.title}`
    }
    showScar.value = true
}
const submitScar = () => {
    scarForm.post(route('supplier-evaluation.scar', props.supplier.id), {
        preserveScroll: true,
        onSuccess: () => showScar.value = false,
    })
}

const capaStatusLabels = {
    open: 'Açık', action_plan: 'Aksiyon Planlandı', in_progress: 'Devam Ediyor',
    pending_verification: 'Doğrulama Bekliyor', closed_effective: 'Kapatıldı (Etkili)', closed_ineffective: 'Kapatıldı (Etkisiz)',
}
const problemStatusLabels = {
    open: 'Açık', under_review: 'İnceleniyor', capa_raised: 'DÖF Açıldı', closed_without_capa: 'DÖF Gerektirmeden Kapatıldı', closed: 'Kapatıldı',
}
</script>

<template>
    <app-layout :title="supplier.code + ' — ' + supplier.name" :sub-title="t('term.evaluationTitle')">
        <template #actionArea>
            <audit-trail-button model="supplier" :id="supplier.id"/>
            <help-button title="Tedarikçi Değerlendirme — Nasıl Çalışır?" subtitle="ISO 9001 8.4: dış kaynaklı ürün ve hizmetlerin kontrolü">
                <p><strong>Onaylı tedarikçi listesi:</strong> Her tedarikçinin bir onay durumu vardır (Değerlendirme Bekliyor, Onaylı, Şartlı Onaylı, Onaysız). Tedarikçiler listesinde duruma göre filtreleyebilirsiniz.</p>
                <p><strong>Periyodik değerlendirme:</strong> Tedarikçi, ağırlıklı kriterlere göre 1-5 arası puanlanır; toplam 100 üzerinden hesaplanır. {{ t('term.gradeHint') }} Karar değerlendirmede değiştirilebilir. Sonraki değerlendirme tarihi periyoda göre kendiliğinden belirlenir ve yaklaşınca Kalite Yöneticisi'ne bildirim gider.</p>
                <p><strong>SCAR:</strong> Tedarikçi kaynaklı bir uygunsuzlukta tedarikçiden düzeltici faaliyet talep edilir. Açılan kayıt bir DÖF'tür; DÖF modülünde aksiyon ve etkinlik doğrulamasıyla takip edilir.</p>
            </help-button>
            <simple-button type="route" :link="route('supplier.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <!-- Header -->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold">{{ supplier.name }}</h2>
                    <div class="flex gap-2 mt-2 items-center flex-wrap">
                        <span class="px-2 py-0.5 rounded text-xs font-medium" :class="approvalColor[supplier.approval_status]" v-text="approvalLabel(supplier.approval_status)"/>
                        <span v-if="!supplier.is_active" class="px-2 py-0.5 rounded text-xs bg-slate-200 text-slate-600">Pasif</span>
                        <span class="text-xs text-slate-400">{{ supplier.code }}</span>
                    </div>
                    <p v-if="supplier.approval_note" class="text-xs text-slate-500 dark:text-slate-300 mt-2">
                        {{ supplier.approval_note }}
                        <span v-if="supplier.approval_changed_by"> — {{ supplier.approval_changed_by.name }}, {{ formatDate(supplier.approval_changed_at) }}</span>
                    </p>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <simple-button color="green" @click="openEvaluation" :disabled="!criteria.length">
                        <font-awesome-icon icon="star-half-stroke" class="mr-2"/>
                        <span v-text="t('action.evaluate')"/>
                    </simple-button>
                    <simple-button color="blue" @click="openApproval">
                        <font-awesome-icon icon="circle-check" class="mr-2"/>
                        <span v-text="t('action.changeApproval')"/>
                    </simple-button>
                    <simple-button color="red" @click="openScar()">
                        <font-awesome-icon icon="triangle-exclamation" class="mr-2"/>
                        <span v-text="t('action.requestScar')"/>
                    </simple-button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-4 text-sm">
                <div>
                    <span class="text-slate-400 block" v-text="t('term.lastScore')"/>
                    <span v-if="supplier.last_score !== null" class="text-lg font-bold">
                        {{ formatScore(supplier.last_score) }} <span :class="gradeColor[supplier.last_grade]">({{ supplier.last_grade }})</span>
                    </span>
                    <span v-else>-</span>
                </div>
                <div>
                    <span class="text-slate-400 block" v-text="t('term.nextEvaluation')"/>
                    <span :class="isDue ? 'text-rose-600 font-semibold' : ''">{{ formatDate(supplier.next_evaluation_date) }}</span>
                </div>
                <div><span class="text-slate-400 block" v-text="t('term.evaluationPeriod')"/>{{ supplier.evaluation_period_months }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.types')"/>{{ supplier.types.map(x => x.name).join(', ') || '-' }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.tags')"/>{{ supplier.tags.map(x => x.name).join(', ') || '-' }}</div>
            </div>
        </div>

        <!-- Performance -->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <h3 class="font-bold mb-4" v-text="t('term.performance')"/>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div v-for="tile in metricTiles" :key="tile.key" class="rounded bg-white dark:bg-slate-700 p-3">
                    <div class="text-2xl font-bold" :class="!tile.value ? 'text-slate-400' : (tile.alert ? 'text-rose-600' : '')">{{ tile.value ?? 0 }}</div>
                    <div class="text-xs text-slate-400" v-text="t(`term.${tile.key}`)"/>
                </div>
            </div>
        </div>

        <!-- Evaluations -->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <h3 class="font-bold mb-4" v-text="t('term.evaluations')"/>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2">Kod</th>
                    <th class="px-2 pb-2" v-text="t('term.evaluatedAt')"/>
                    <th class="px-2 pb-2">Dönem</th>
                    <th class="px-2 pb-2" v-text="t('term.totalScore')"/>
                    <th class="px-2 pb-2" v-text="t('term.decision')"/>
                    <th class="px-2 pb-2" v-text="t('term.evaluator')"/>
                    <th class="px-2 pb-2"></th>
                </tr>
                </thead>
                <tbody>
                <template v-for="evaluation in supplier.evaluations" :key="evaluation.id">
                    <tr class="border-t border-slate-200 dark:border-slate-500">
                        <td class="px-2 py-2">{{ evaluation.code }}</td>
                        <td class="px-2 py-2">{{ formatDate(evaluation.evaluated_at) }}</td>
                        <td class="px-2 py-2">{{ formatDate(evaluation.period_start) }} – {{ formatDate(evaluation.period_end) }}</td>
                        <td class="px-2 py-2 font-semibold">{{ formatScore(evaluation.total_score) }} <span :class="gradeColor[evaluation.grade]">({{ evaluation.grade }})</span></td>
                        <td class="px-2 py-2"><span class="px-2 py-0.5 rounded text-xs" :class="approvalColor[evaluation.decision]" v-text="approvalLabel(evaluation.decision)"/></td>
                        <td class="px-2 py-2">{{ evaluation.evaluator?.name ?? '-' }}</td>
                        <td class="px-2 py-2 text-right">
                            <font-awesome-icon :icon="expanded === evaluation.id ? 'chevron-up' : 'chevron-down'" class="cursor-pointer text-sky-600"
                                               @click="expanded = expanded === evaluation.id ? null : evaluation.id"/>
                        </td>
                    </tr>
                    <tr v-if="expanded === evaluation.id">
                        <td colspan="7" class="px-2 pb-3">
                            <div class="rounded bg-white dark:bg-slate-700 p-3 grid md:grid-cols-2 gap-4">
                                <table class="w-full text-xs">
                                    <thead>
                                    <tr class="text-slate-400 text-left"><th class="pb-1" v-text="t('term.criterion')"/><th v-text="t('term.weight')"/><th v-text="t('term.score')"/><th v-text="t('term.note')"/></tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="score in evaluation.scores" :key="score.id" class="border-t border-slate-100 dark:border-slate-600">
                                        <td class="py-1">{{ score.criterion_name }}</td><td>{{ score.weight }}</td><td class="font-semibold">{{ score.score }}</td><td>{{ score.note ?? '' }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="text-xs">
                                    <div class="text-slate-400 mb-1" v-text="t('term.metricsAtEvaluation')"/>
                                    <div v-if="evaluation.metrics" class="flex flex-wrap gap-3">
                                        <span>{{ t('term.nonconformities') }}: <b>{{ evaluation.metrics.nonconformities }}</b></span>
                                        <span>{{ t('term.returns') }}: <b>{{ evaluation.metrics.returns }}</b></span>
                                        <span>{{ t('term.complaints') }}: <b>{{ evaluation.metrics.complaints }}</b></span>
                                        <span>{{ t('term.scarsTotal') }}: <b>{{ evaluation.metrics.scars_total }}</b></span>
                                        <span>{{ t('term.scarsOpen') }}: <b>{{ evaluation.metrics.scars_open }}</b></span>
                                    </div>
                                    <p v-if="evaluation.notes" class="mt-2 whitespace-pre-line">{{ evaluation.notes }}</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                </template>
                <tr v-if="!supplier.evaluations.length">
                    <td colspan="7" class="text-center py-4 text-slate-400" v-text="t('term.noEvaluation')"/>
                </tr>
                </tbody>
            </table>
        </div>

        <div class="grid xl:grid-cols-2 gap-6">
            <!-- Nonconformities -->
            <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
                <h3 class="font-bold mb-4" v-text="t('term.problems')"/>
                <table class="w-full text-sm">
                    <tbody>
                    <tr v-for="problem in supplier.problems" :key="problem.id" class="border-t border-slate-200 dark:border-slate-500">
                        <td class="px-2 py-2 whitespace-nowrap">
                            <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('problem.show', problem.id))">{{ problem.code }}</span>
                        </td>
                        <td class="px-2 py-2">{{ problem.title }}</td>
                        <td class="px-2 py-2 text-xs">{{ problemStatusLabels[problem.status] ?? problem.status }}</td>
                        <td class="px-2 py-2 text-right">
                            <span class="text-xs text-rose-600 cursor-pointer hover:underline whitespace-nowrap" @click="openScar(problem)" v-text="t('action.requestScar')"/>
                        </td>
                    </tr>
                    <tr v-if="!supplier.problems.length"><td class="text-center py-4 text-slate-400" v-text="t('term.noRecords')"/></tr>
                    </tbody>
                </table>
            </div>

            <!-- SCARs -->
            <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
                <h3 class="font-bold mb-4" v-text="t('term.scars')"/>
                <table class="w-full text-sm">
                    <tbody>
                    <tr v-for="capa in supplier.capas" :key="capa.id" class="border-t border-slate-200 dark:border-slate-500">
                        <td class="px-2 py-2 whitespace-nowrap">
                            <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('capa.show', capa.id))">{{ capa.code }}</span>
                        </td>
                        <td class="px-2 py-2">{{ capa.title }}</td>
                        <td class="px-2 py-2 text-xs">{{ capa.responsible?.name ?? '-' }}</td>
                        <td class="px-2 py-2 text-xs">{{ formatDate(capa.due_date) }}</td>
                        <td class="px-2 py-2 text-xs">{{ capaStatusLabels[capa.status] ?? capa.status }}</td>
                    </tr>
                    <tr v-if="!supplier.capas.length"><td class="text-center py-4 text-slate-400" v-text="t('term.noRecords')"/></tr>
                    </tbody>
                </table>
            </div>

            <!-- Complaints -->
            <div v-if="supplier.complaints.length" class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
                <h3 class="font-bold mb-4" v-text="t('term.customerComplaints')"/>
                <table class="w-full text-sm">
                    <tbody>
                    <tr v-for="complaint in supplier.complaints" :key="complaint.id" class="border-t border-slate-200 dark:border-slate-500">
                        <td class="px-2 py-2 whitespace-nowrap">
                            <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('customer-complaint.show', complaint.id))">{{ complaint.code }}</span>
                        </td>
                        <td class="px-2 py-2">{{ complaint.title }}</td>
                        <td class="px-2 py-2 text-xs">{{ formatDate(complaint.received_date) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Evaluation modal -->
        <teleport to="body">
            <Modal v-model="showEvaluation" :header="t('action.evaluate')" :sub-header="supplier.name" closeable close-button max-width="4xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-4" labelFor="period_start" :label="t('term.periodStart')" :errors="errorsOf(evaluationForm, 'period_start')">
                            <text-input input-type="date" v-model="evaluationForm.period_start"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="period_end" :label="t('term.periodEnd')" :errors="errorsOf(evaluationForm, 'period_end')">
                            <text-input input-type="date" v-model="evaluationForm.period_end"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="evaluated_at" :label="t('term.evaluatedAt')" :errors="errorsOf(evaluationForm, 'evaluated_at')">
                            <text-input input-type="date" v-model="evaluationForm.evaluated_at"/>
                        </input-group>

                        <div class="col-span-12">
                            <table class="w-full text-sm">
                                <thead>
                                <tr class="text-slate-400 text-left">
                                    <th class="pb-2" v-text="t('term.criterion')"/>
                                    <th class="pb-2 w-16" v-text="t('term.weight')"/>
                                    <th class="pb-2 w-28" v-text="t('term.score')"/>
                                    <th class="pb-2" v-text="t('term.note')"/>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="row in evaluationForm.scores" :key="row.criterion_id" class="border-t border-slate-200 dark:border-slate-600 align-top">
                                    <td class="py-2 pr-2">
                                        <div class="font-medium">{{ criterionOf(row.criterion_id)?.name }}</div>
                                        <div class="text-xs text-slate-400">{{ criterionOf(row.criterion_id)?.description }}</div>
                                    </td>
                                    <td class="py-2">{{ criterionOf(row.criterion_id)?.weight }}</td>
                                    <td class="py-2 pr-2"><select-input v-model="row.score" :options="scoreOptions"/></td>
                                    <td class="py-2"><text-input v-model="row.note"/></td>
                                </tr>
                                </tbody>
                            </table>
                            <div v-if="evaluationForm.errors.scores" class="text-rose-600 text-xs mt-1">{{ evaluationForm.errors.scores }}</div>
                        </div>

                        <div class="col-span-12 rounded bg-slate-50 dark:bg-slate-700 p-3 text-sm flex flex-wrap gap-6 items-center">
                            <span>{{ t('term.totalScore') }}: <b class="text-lg">{{ formatScore(liveTotal) }}</b> <b :class="gradeColor[liveGrade]">({{ liveGrade }})</b></span>
                            <span>{{ t('term.suggestedDecision') }}: <b>{{ approvalLabel(suggestedDecision) }}</b></span>
                            <span class="text-xs text-slate-400" v-text="t('term.gradeHint')"/>
                        </div>

                        <input-group class="col-span-6" labelFor="decision" :label="t('term.decision')" :errors="errorsOf(evaluationForm, 'decision')">
                            <select-input v-model="evaluationForm.decision" :options="decisionOptions"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="notes" :label="t('term.notes')">
                            <text-area-input v-model="evaluationForm.notes"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.evaluate')" color="green" @click="submitEvaluation" :loading="evaluationForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!-- Approval modal -->
        <teleport to="body">
            <Modal v-model="showApproval" :header="t('action.changeApproval')" :sub-header="supplier.name" closeable close-button max-width="xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="approval_status" :label="t('term.approvalStatus')" :errors="errorsOf(approvalForm, 'approval_status')">
                            <select-input v-model="approvalForm.approval_status" :options="approvalStatuses"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="evaluation_period_months" :label="t('term.evaluationPeriod')" :errors="errorsOf(approvalForm, 'evaluation_period_months')">
                            <text-input input-type="number" v-model="approvalForm.evaluation_period_months"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="next_evaluation_date" :label="t('term.nextEvaluation')" :errors="errorsOf(approvalForm, 'next_evaluation_date')">
                            <text-input input-type="date" v-model="approvalForm.next_evaluation_date"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="approval_note" :label="t('term.approvalNote')">
                            <text-area-input v-model="approvalForm.approval_note"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.changeApproval')" color="green" @click="submitApproval" :loading="approvalForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!-- SCAR modal -->
        <teleport to="body">
            <Modal v-model="showScar" :header="t('action.requestScar')" :sub-header="supplier.name" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="problem_id" :label="t('term.relatedProblem')" :errors="errorsOf(scarForm, 'problem_id')">
                            <select-input v-model="scarForm.problem_id" :options="problemOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="title" :label="t('term.title')" :errors="errorsOf(scarForm, 'title')">
                            <text-input v-model="scarForm.title"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" :label="t('term.description')" :errors="errorsOf(scarForm, 'description')">
                            <text-area-input v-model="scarForm.description"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="responsible_id" :label="t('term.responsible')" :errors="errorsOf(scarForm, 'responsible_id')">
                            <select-input v-model="scarForm.responsible_id" :options="userOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="due_date" :label="t('term.dueDate')" :errors="errorsOf(scarForm, 'due_date')">
                            <text-input input-type="date" v-model="scarForm.due_date"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.requestScar')" color="red" @click="submitScar" :loading="scarForm.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

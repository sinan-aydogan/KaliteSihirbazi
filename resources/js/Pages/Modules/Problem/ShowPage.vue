<script setup>
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue"
import {useForm, router} from "@inertiajs/vue3";

/*Components*/
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"
import AiSuggestButton from "@/Components/Ai/AiSuggestButton.vue"

// Multi-lang
import Translates from "./translates"

/*Validation*/
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";

const {t, tm} = Translates();

const props = defineProps({
    problem: Object,
    // false: the AI agent is limited to roles this person does not hold
    aiAllowed: {type: Boolean, default: true},
    users: {
        type: Array,
        default: () => []
    },
    educationPlans: {
        type: Array,
        default: () => []
    },
    dispositions: {
        type: Array,
        default: () => []
    },
    suppliers: {
        type: Array,
        default: () => []
    }
})

const supplierOptions = computed(() => props.suppliers.map(s => ({id: s.id, label: `${s.code} — ${s.name}`})))

const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const educationPlanOptions = computed(() => props.educationPlans.map(p => ({id: p.id, label: p.name})))

const capaTypeOptions = computed(() => [
    {id: 'corrective', label: 'Düzeltici'},
    {id: 'preventive', label: 'Önleyici'},
])

const statusColorClasses = {
    open: 'bg-slate-100 text-slate-700',
    under_review: 'bg-sky-100 text-sky-700',
    capa_raised: 'bg-amber-100 text-amber-700',
    closed_without_capa: 'bg-emerald-100 text-emerald-700',
    closed: 'bg-emerald-100 text-emerald-700',
}

const severityColorClasses = {
    low: 'bg-slate-100 text-slate-700',
    medium: 'bg-sky-100 text-sky-700',
    high: 'bg-amber-100 text-amber-700',
    critical: 'bg-rose-100 text-rose-700',
}

const capaStatusColorClasses = {
    open: 'bg-slate-100 text-slate-700',
    action_plan: 'bg-sky-100 text-sky-700',
    in_progress: 'bg-amber-100 text-amber-700',
    pending_verification: 'bg-violet-100 text-violet-700',
    closed_effective: 'bg-emerald-100 text-emerald-700',
    closed_ineffective: 'bg-rose-100 text-rose-700',
}

const capaStatusLabels = {
    open: 'Açık',
    action_plan: 'Aksiyon Planlandı',
    in_progress: 'Devam Ediyor',
    pending_verification: 'Doğrulama Bekliyor',
    closed_effective: 'Kapatıldı (Etkili)',
    closed_ineffective: 'Kapatıldı (Etkisiz)',
}

const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const formatDateTime = (value) => value ? new Date(value).toLocaleString('tr-TR') : '-'

/* ---------- Immediate Action ---------- */
const showImmediateActionModal = ref(false)
const immediateActionForm = useForm({
    immediate_action: props.problem.immediate_action ?? "",
})
const immediateActionRules = ref({
    immediate_action: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const immediateActionV$ = useVuelidate(immediateActionRules, immediateActionForm)

const openImmediateAction = () => {
    immediateActionForm.immediate_action = props.problem.immediate_action ?? "";
    immediateActionV$.value.$reset();
    showImmediateActionModal.value = true;
}

const submitImmediateAction = async () => {
    const isValidated = await immediateActionV$.value.$validate()
    if (!isValidated) return

    immediateActionForm.post(route('problem.immediate-action', props.problem.id), {
        onSuccess: () => showImmediateActionModal.value = false,
        preserveScroll: true,
    })
}

/* ---------- Product nonconformity: disposition ---------- */
const hasProduct = computed(() => !!(props.problem.product_name || props.problem.lot_number || props.problem.quantity || props.problem.quality_measurement))
const dispositionLabel = computed(() => props.dispositions.find(d => d.id === props.problem.disposition)?.label)
const showDispositionModal = ref(false)
const dispositionForm = useForm({
    disposition: props.problem.disposition ?? null,
    disposition_note: props.problem.disposition_note ?? '',
    supplier_id: props.problem.supplier_id ?? null,
})
const openDisposition = () => {
    dispositionForm.disposition = props.problem.disposition ?? null
    dispositionForm.disposition_note = props.problem.disposition_note ?? ''
    dispositionForm.supplier_id = props.problem.supplier_id ?? null
    dispositionForm.clearErrors()
    showDispositionModal.value = true
}
const submitDisposition = () => {
    dispositionForm.post(route('problem.disposition', props.problem.id), {
        onSuccess: () => showDispositionModal.value = false,
        preserveScroll: true,
    })
}
const formatQuantity = (value) => value === null || value === undefined ? '-' : Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 3})

/* ---------- Workflow ---------- */
const markUnderReview = () => {
    router.post(route('problem.mark-under-review', props.problem.id), {}, {preserveScroll: true})
}

const closeWithoutCapa = () => {
    router.post(route('problem.close-without-capa', props.problem.id), {}, {preserveScroll: true})
}

const closeProblem = () => {
    router.post(route('problem.close', props.problem.id), {}, {preserveScroll: true})
}

/* ---------- Raise CAPA ---------- */
const showRaiseCapaModal = ref(false)
const capaForm = useForm({
    problem_id: props.problem.id,
    title: "",
    type: "corrective",
    description: props.problem.description,
    responsible_id: null,
    due_date: "",
})
const capaRules = ref({
    title: {required: helpers.withMessage(t('message.validation.required'), required)},
    type: {required: helpers.withMessage(t('message.validation.required'), required)},
    description: {required: helpers.withMessage(t('message.validation.required'), required)},
    responsible_id: {required: helpers.withMessage(t('message.validation.required'), required)},
    due_date: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const capaV$ = useVuelidate(capaRules, capaForm)

const openRaiseCapa = () => {
    capaForm.reset();
    capaForm.problem_id = props.problem.id;
    capaForm.description = props.problem.description;
    capaV$.value.$reset();
    showRaiseCapaModal.value = true;
}

const submitRaiseCapa = async () => {
    const isValidated = await capaV$.value.$validate()
    if (!isValidated) return

    capaForm.post(route('capa.store'), {
        onSuccess: () => showRaiseCapaModal.value = false,
    })
}

/* ---------- Raise Training (Education) ---------- */
const showRaiseTrainingModal = ref(false)
const trainingForm = useForm({
    problem_id: props.problem.id,
    education_plan_id: null,
    name: "",
    planned_date: "",
    duration: 60,
    is_completed: false,
    is_cancelled: false,
})
const trainingRules = ref({
    education_plan_id: {required: helpers.withMessage(t('message.validation.required'), required)},
    name: {required: helpers.withMessage(t('message.validation.required'), required)},
    planned_date: {required: helpers.withMessage(t('message.validation.required'), required)},
    duration: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const trainingV$ = useVuelidate(trainingRules, trainingForm)

const openRaiseTraining = () => {
    trainingForm.reset();
    trainingForm.problem_id = props.problem.id;
    trainingV$.value.$reset();
    showRaiseTrainingModal.value = true;
}

const submitRaiseTraining = async () => {
    const isValidated = await trainingV$.value.$validate()
    if (!isValidated) return

    trainingForm.post(route('education.store'), {
        onSuccess: () => showRaiseTrainingModal.value = false,
    })
}
</script>

<template>
    <app-layout :title="tm('title.showPage.title') + ' — ' + problem.code" :sub-title="tm('title.showPage.subTitle')">
        <template #actionArea>
            <audit-trail-button v-if="problem?.id" model="problem" :id="problem.id"/>
            <help-button title="Uygunsuzluk Detayı — Nasıl Çalışır?" subtitle="Anlık aksiyon, DÖF ilişkisi ve durum akışını buradan yönetin">
                <p><strong>Anlık Aksiyon (Düzeltme):</strong> Uygunsuzluk tespit edildiği anda, kök neden araştırması beklenmeden alınan ilk müdahaledir (örn. "etkilenen parti karantinaya alındı"). Bu, kök nedeni ortadan kaldırmaya yönelik DÖF'ten (Düzeltici/Önleyici Faaliyet) farklıdır ve durum akışından bağımsız olarak her an kaydedilebilir/güncellenebilir.</p>
                <p><strong>Durum akışı:</strong> Açık → (İncelemeye Al) → İnceleniyor → (DÖF Aç) → DÖF Açıldı → (tüm bağlı DÖF'ler kapandığında Kapat) → Kapatıldı. Kök neden araştırması gerekmiyorsa "DÖF Gerektirmeden Kapat" ile doğrudan kapatılabilir.</p>
            </help-button>
            <simple-button type="route" :link="route('problem.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <!--Header Card-->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold">{{ problem.title }}</h2>
                    <div class="flex gap-2 mt-2">
                        <span class="px-2 py-0.5 rounded text-xs"
                              :class="statusColorClasses[problem.status] ?? 'bg-slate-100 text-slate-700'"
                              v-text="tm(`term.problemStatus.${problem.status}`)"/>
                        <span class="px-2 py-0.5 rounded text-xs"
                              :class="severityColorClasses[problem.severity] ?? 'bg-slate-100 text-slate-700'"
                              v-text="tm(`term.problemSeverity.${problem.severity}`)"/>
                    </div>
                    <div v-if="problem.audit" class="mt-2 text-xs text-slate-400">
                        Denetim:
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('audit.show', problem.audit.id))">
                            {{ problem.audit.code }} — {{ problem.audit.title }}
                        </span>
                        <span v-if="problem.checklist_answer">— Soru: "{{ problem.checklist_answer.question.question }}"</span>
                    </div>
                    <div v-if="problem.risk" class="mt-2 text-xs text-slate-400">
                        Risk:
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('risk.show', problem.risk.id))">
                            {{ problem.risk.code }} — {{ problem.risk.title }}
                        </span>
                    </div>
                    <div v-if="problem.quality_measurement" class="mt-2 text-xs text-slate-400">
                        {{ tm('term.measurement') }}:
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('quality-measurement.show', problem.quality_measurement.id))">
                            #{{ problem.quality_measurement.id }} — {{ problem.quality_measurement.form?.code }} {{ problem.quality_measurement.form?.name }}
                            · {{ problem.quality_measurement.quality_point?.name }} · {{ formatDateTime(problem.quality_measurement.measured_at) }}
                        </span>
                    </div>
                    <div v-if="problem.supplier" class="mt-2 text-xs text-slate-400">
                        {{ tm('term.supplier') }}:
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('supplier.show', problem.supplier.id))">
                            {{ problem.supplier.code }} — {{ problem.supplier.name }}
                        </span>
                    </div>
                    <div v-if="problem.customer_complaint" class="mt-2 text-xs text-slate-400">
                        Müşteri Şikayeti:
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('customer-complaint.show', problem.customer_complaint.id))">
                            {{ problem.customer_complaint.code }} — {{ problem.customer_complaint.title }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <simple-button color="red" @click="openImmediateAction">
                        <font-awesome-icon icon="bolt" class="mr-2"/>
                        <span v-text="problem.immediate_action ? tm('action.editImmediateAction') : tm('action.recordImmediateAction')"/>
                    </simple-button>
                    <simple-button v-if="problem.status === 'open'" color="blue" @click="markUnderReview">
                        <span v-text="tm('action.markUnderReview')"/>
                    </simple-button>
                    <simple-button v-if="['open', 'under_review'].includes(problem.status)" color="green" @click="openRaiseCapa">
                        <span v-text="tm('action.raiseCapa')"/>
                    </simple-button>
                    <simple-button v-if="['open', 'under_review'].includes(problem.status)" color="neutral" @click="closeWithoutCapa">
                        <span v-text="tm('action.closeWithoutCapa')"/>
                    </simple-button>
                    <simple-button v-if="problem.status === 'capa_raised'" color="green" @click="openRaiseCapa">
                        <span v-text="tm('action.raiseCapa')"/>
                    </simple-button>
                    <simple-button v-if="problem.status === 'capa_raised'" color="orange" @click="closeProblem">
                        <span v-text="tm('action.close')"/>
                    </simple-button>
                    <simple-button color="orange" @click="openDisposition">
                        <font-awesome-icon icon="boxes-stacked" class="mr-2"/>
                        <span v-text="problem.disposition ? tm('action.editDisposition') : tm('action.recordDisposition')"/>
                    </simple-button>
                    <simple-button color="blue" @click="openRaiseTraining">
                        <font-awesome-icon icon="chalkboard-user" class="mr-2"/>
                        <span v-text="tm('action.raiseTraining')"/>
                    </simple-button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-sm">
                <div><span class="text-slate-400 block" v-text="tm('term.sourceType')"/>{{ problem.problem_source_type?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.detectedBy')"/>{{ problem.detected_by?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.department')"/>{{ problem.department?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.detectedDate')"/>{{ formatDate(problem.detected_date) }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.closedAt')"/>{{ formatDate(problem.closed_at) }}</div>
            </div>

            <div class="mt-4 text-sm">
                <span class="text-slate-400 block" v-text="tm('term.description')"/>
                <p class="whitespace-pre-line">{{ problem.description }}</p>
            </div>

            <!-- Product nonconformity -->
            <div v-if="hasProduct || problem.disposition" class="mt-4 rounded border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950 p-3 text-sm">
                <span class="text-amber-600 font-medium block mb-2" v-text="tm('term.productNonconformity')"/>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div><span class="text-slate-400 block text-xs" v-text="tm('term.productName')"/>{{ problem.product_name ?? '-' }}</div>
                    <div><span class="text-slate-400 block text-xs" v-text="tm('term.lotNumber')"/>{{ problem.lot_number ?? '-' }}</div>
                    <div><span class="text-slate-400 block text-xs" v-text="tm('term.quantity')"/>{{ formatQuantity(problem.quantity) }} {{ problem.unit ?? '' }}</div>
                    <div>
                        <span class="text-slate-400 block text-xs" v-text="tm('term.disposition')"/>
                        <span v-if="dispositionLabel" class="font-semibold" v-text="dispositionLabel"/>
                        <span v-else class="text-amber-600" v-text="tm('term.dispositionPending')"/>
                    </div>
                </div>
                <p v-if="problem.disposition_note" class="mt-2" v-text="problem.disposition_note"/>
                <p v-if="problem.disposition_at" class="text-xs text-slate-400 mt-1">{{ problem.disposition_by?.name ?? '-' }} — {{ formatDateTime(problem.disposition_at) }}</p>
            </div>

            <div v-if="problem.immediate_action" class="mt-4 text-sm bg-rose-50 dark:bg-rose-950 rounded p-3">
                <span class="text-rose-500 block" v-text="tm('term.immediateAction')"/>
                <p>{{ problem.immediate_action }}</p>
                <p class="text-xs text-slate-400 mt-1">{{ problem.immediate_action_by?.name ?? '-' }} — {{ formatDateTime(problem.immediate_action_at) }}</p>
            </div>
        </div>

        <!--Linked CAPAs-->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
            <h3 class="font-bold mb-4" v-text="tm('term.capaCount')"/>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2">Kod</th>
                    <th class="px-2 pb-2">Başlık</th>
                    <th class="px-2 pb-2">Sorumlu</th>
                    <th class="px-2 pb-2">Durum</th>
                    <th class="px-2 pb-2"></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="capa in problem.capas" :key="capa.id" class="border-t border-slate-200 dark:border-slate-500">
                    <td class="px-2 py-2">{{ capa.code }}</td>
                    <td class="px-2 py-2">{{ capa.title }}</td>
                    <td class="px-2 py-2">{{ capa.responsible?.name ?? '-' }}</td>
                    <td class="px-2 py-2">
                        <span class="px-2 py-0.5 rounded text-xs"
                              :class="capaStatusColorClasses[capa.status] ?? 'bg-slate-100 text-slate-700'"
                              v-text="capaStatusLabels[capa.status] ?? capa.status"/>
                    </td>
                    <td class="px-2 py-2 text-right">
                        <font-awesome-icon icon="list-check" class="cursor-pointer text-sky-600 hover:scale-110 transition"
                                            @click="router.visit(route('capa.show', capa.id))"/>
                    </td>
                </tr>
                <tr v-if="problem.capas.length === 0">
                    <td colspan="5" class="text-center py-4 text-slate-400" v-text="t('message.feedback.noResults')"/>
                </tr>
                </tbody>
            </table>
        </div>

        <!--Linked Trainings-->
        <div v-if="problem.trainings?.length" class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mt-6">
            <h3 class="font-bold mb-4" v-text="tm('term.trainings')"/>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2">Ad</th>
                    <th class="px-2 pb-2">Plan</th>
                    <th class="px-2 pb-2">Durum</th>
                    <th class="px-2 pb-2"></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="training in problem.trainings" :key="training.id" class="border-t border-slate-200 dark:border-slate-500">
                    <td class="px-2 py-2">{{ training.name }}</td>
                    <td class="px-2 py-2">{{ training.education_plan?.name ?? '-' }}</td>
                    <td class="px-2 py-2">{{ training.is_completed ? 'Tamamlandı' : 'Planlandı' }}</td>
                    <td class="px-2 py-2 text-right">
                        <font-awesome-icon icon="chalkboard-user" class="cursor-pointer text-sky-600 hover:scale-110 transition"
                                            @click="router.visit(route('education.show', training.id))"/>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <!--Immediate Action Modal-->
        <teleport to="body">
            <Modal v-model="showImmediateActionModal" :header="tm('action.recordImmediateAction')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="immediate_action" :label="tm('term.immediateAction')" :errors="immediateActionV$.immediate_action.$errors">
                            <text-area-input v-model="immediateActionForm.immediate_action"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="tm('action.recordImmediateAction')" color="red" @click="submitImmediateAction" :loading="immediateActionForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!--Raise CAPA Modal-->
        <teleport to="body">
            <Modal v-model="showRaiseCapaModal" :header="tm('title.raiseCapaPage.title')" :subHeader="tm('title.raiseCapaPage.subTitle')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="title" :label="tm('term.title')" :errors="capaV$.title.$errors">
                            <text-input v-model="capaForm.title"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="type" label="Tip" :errors="capaV$.type.$errors">
                            <select-input v-model="capaForm.type" :options="capaTypeOptions"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="responsible_id" label="Sorumlu" :errors="capaV$.responsible_id.$errors">
                            <select-input v-model="capaForm.responsible_id" :options="userOptions" searchable/>
                        </input-group>

                        <input-group class="col-span-6" labelFor="description" :label="tm('term.description')" :errors="capaV$.description.$errors">
                            <text-area-input v-model="capaForm.description"/>
                            <ai-suggest-button
                                v-if="aiAllowed"
                                class="mt-2"
                                route-name="problem.ai-suggestion"
                                :route-params="problem.id"
                                :fields="[{key: 'description', label: tm('term.description')}]"
                                @apply="capaForm.description = $event.text"
                            />
                        </input-group>

                        <input-group class="col-span-3" labelFor="due_date" label="Termin Tarihi" :errors="capaV$.due_date.$errors">
                            <text-input input-type="date" v-model="capaForm.due_date"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="tm('action.raiseCapa')" color="green" @click="submitRaiseCapa" :loading="capaForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!--Raise Training Modal-->
        <teleport to="body">
            <Modal v-model="showRaiseTrainingModal" :header="tm('action.raiseTraining')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="education_plan_id" :label="tm('term.educationPlan')" :errors="trainingV$.education_plan_id.$errors">
                            <select-input v-model="trainingForm.education_plan_id" :options="educationPlanOptions" searchable/>
                        </input-group>

                        <input-group class="col-span-6" labelFor="name" :label="tm('term.title')" :errors="trainingV$.name.$errors">
                            <text-input v-model="trainingForm.name"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="planned_date" label="Planlanan Tarih" :errors="trainingV$.planned_date.$errors">
                            <text-input input-type="date" v-model="trainingForm.planned_date"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="duration" label="Süre (dk)" :errors="trainingV$.duration.$errors">
                            <text-input input-type="number" v-model="trainingForm.duration"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="tm('action.raiseTraining')" color="green" @click="submitRaiseTraining" :loading="trainingForm.processing"/>
                </template>
            </Modal>
        </teleport>
        <!-- Disposition modal -->
        <teleport to="body">
            <Modal v-model="showDispositionModal" :header="tm('title.disposition')" :sub-header="tm('title.dispositionSub')"
                   closeable close-button max-width="xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="disposition" :label="tm('term.disposition')"
                                     :errors="dispositionForm.errors.disposition ? [{$message: dispositionForm.errors.disposition}] : []">
                            <select-input v-model="dispositionForm.disposition" :options="dispositions"/>
                        </input-group>
                        <input-group v-if="dispositionForm.disposition === 'return_to_supplier'" class="col-span-12" labelFor="supplier_id" :label="tm('term.supplier')"
                                     :errors="dispositionForm.errors.supplier_id ? [{$message: dispositionForm.errors.supplier_id}] : []">
                            <select-input v-model="dispositionForm.supplier_id" :options="supplierOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="disposition_note" :label="tm('term.dispositionNote')">
                            <text-area-input v-model="dispositionForm.disposition_note" :placeholder="tm('term.dispositionNotePlaceholder')"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.update')" color="green" @click="submitDisposition" :loading="dispositionForm.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

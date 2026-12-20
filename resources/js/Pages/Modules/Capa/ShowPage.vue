<script setup>
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue"
import {useForm, router, usePage} from "@inertiajs/vue3";

/*Components*/
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"
import RootCauseAnalysis from "./Components/RootCauseAnalysis.vue"
import AiSuggestButton from "@/Components/Ai/AiSuggestButton.vue"

// Multi-lang
import Translates from "./translates"

/*Validation*/
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";

const {t, tm} = Translates();

const props = defineProps({
    capa: Object,
    // false: the AI agent is limited to roles this person does not hold
    aiAllowed: {type: Boolean, default: true},
    users: {
        type: Array,
        default: () => []
    },
    capaSourceTypes: {
        type: Array,
        default: () => []
    },
    educationPlans: {
        type: Array,
        default: () => []
    },
    requiresSignature: {type: Boolean, default: false},
    signatures: {type: Array, default: () => []},
})

// A closed CAPA can be kept as a lesson learned (ISO 9001 7.1.6)
const canKeepLesson = computed(() => String(props.capa?.status ?? '').startsWith('closed')
    && (usePage().props.auth?.permissions ?? []).includes('knowledge.create'))
const keepLesson = () => router.visit(route('knowledge.index', {
    new: 1,
    title: props.capa.title,
    category: props.capa.status === 'closed_effective' ? 'lesson_learned' : 'failure',
    summary: props.capa.root_cause ? `Kök neden: ${props.capa.root_cause}` : (props.capa.description ?? ''),
    source_type: 'capa',
    source_ref: props.capa.code,
}))

const educationPlanOptions = computed(() => props.educationPlans.map(p => ({id: p.id, label: p.name})))

const typeOptions = computed(() => [
    {id: 'corrective', label: tm('term.capaType.corrective')},
    {id: 'preventive', label: tm('term.capaType.preventive')},
])

const sourceTypeOptions = computed(() => props.capaSourceTypes.map(t => ({id: t.id, label: t.name})))

const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))

const statusColorClasses = {
    open: 'bg-slate-100 text-slate-700',
    action_plan: 'bg-sky-100 text-sky-700',
    in_progress: 'bg-amber-100 text-amber-700',
    pending_verification: 'bg-violet-100 text-violet-700',
    closed_effective: 'bg-emerald-100 text-emerald-700',
    closed_ineffective: 'bg-rose-100 text-rose-700',
}

const actionStatusColorClasses = {
    pending: 'bg-slate-100 text-slate-700',
    in_progress: 'bg-amber-100 text-amber-700',
    done: 'bg-emerald-100 text-emerald-700',
}

const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'

/* ---------- Edit CAPA ---------- */
const showEditModal = ref(false)
const editForm = useForm({
    title: props.capa.title,
    type: props.capa.type,
    description: props.capa.description,
    capa_source_type_id: props.capa.capa_source_type_id,
    root_cause: props.capa.root_cause,
    responsible_id: props.capa.responsible_id,
    due_date: props.capa.due_date?.substring(0, 10),
})
const editRules = ref({
    title: {required: helpers.withMessage(t('message.validation.required'), required)},
    type: {required: helpers.withMessage(t('message.validation.required'), required)},
    description: {required: helpers.withMessage(t('message.validation.required'), required)},
    capa_source_type_id: {},
    root_cause: {},
    responsible_id: {required: helpers.withMessage(t('message.validation.required'), required)},
    due_date: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const editV$ = useVuelidate(editRules, editForm)

const openEdit = () => {
    editForm.title = props.capa.title;
    editForm.type = props.capa.type;
    editForm.description = props.capa.description;
    editForm.capa_source_type_id = props.capa.capa_source_type_id;
    editForm.root_cause = props.capa.root_cause;
    editForm.responsible_id = props.capa.responsible_id;
    editForm.due_date = props.capa.due_date?.substring(0, 10);
    showEditModal.value = true;
}

const submitEdit = async () => {
    const isValidated = await editV$.value.$validate()
    if (!isValidated) return

    editForm.put(route('capa.update', props.capa.id), {
        onSuccess: () => showEditModal.value = false,
    })
}

/* ---------- Actions ---------- */
const showActionModal = ref(false)
const actionFormType = ref('create')
const actionForm = useForm({
    id: null,
    description: "",
    responsible_id: null,
    due_date: "",
})
const actionRules = ref({
    description: {required: helpers.withMessage(t('message.validation.required'), required)},
    responsible_id: {required: helpers.withMessage(t('message.validation.required'), required)},
    due_date: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const actionV$ = useVuelidate(actionRules, actionForm)

const openCreateAction = () => {
    actionForm.reset();
    actionV$.value.$reset();
    actionFormType.value = 'create';
    showActionModal.value = true;
}

const openEditAction = (action) => {
    actionForm.id = action.id;
    actionForm.description = action.description;
    actionForm.responsible_id = action.responsible_id;
    actionForm.due_date = action.due_date?.substring(0, 10);
    actionFormType.value = 'update';
    showActionModal.value = true;
}

const submitAction = async () => {
    const isValidated = await actionV$.value.$validate()
    if (!isValidated) return

    if (actionFormType.value === 'create') {
        actionForm.post(route('capa-action.store', props.capa.id), {
            onSuccess: () => {
                actionForm.reset();
                actionV$.value.$reset();
                showActionModal.value = false;
            }
        })
    } else {
        actionForm.put(route('capa-action.update', actionForm.id), {
            onSuccess: () => {
                actionForm.reset();
                actionV$.value.$reset();
                showActionModal.value = false;
            }
        })
    }
}

const deleteAction = (id) => {
    router.delete(route('capa-action.destroy', id), {preserveScroll: true})
}

const startAction = (id) => {
    router.post(route('capa-action.start', id), {}, {preserveScroll: true})
}

const completeAction = (id) => {
    router.post(route('capa-action.complete', id), {}, {preserveScroll: true})
}

/* ---------- Workflow ---------- */
const submitForVerification = () => {
    router.post(route('capa.submit-for-verification', props.capa.id), {}, {preserveScroll: true})
}

const reopen = () => {
    router.post(route('capa.reopen', props.capa.id), {}, {preserveScroll: true})
}

const showVerifyModal = ref(false)
const verifyForm = useForm({
    is_effective: true,
    notes: "",
    password: "",
})

const openVerify = () => {
    verifyForm.reset();
    showVerifyModal.value = true;
}

const submitVerify = () => {
    verifyForm.transform(data => props.requiresSignature ? data : {is_effective: data.is_effective, notes: data.notes})
        .post(route('capa.verify', props.capa.id), {
            onSuccess: () => showVerifyModal.value = false,
            onFinish: () => verifyForm.reset('password'),
        })
}

/* ---------- Raise Training (Education) ---------- */
const showRaiseTrainingModal = ref(false)
const trainingForm = useForm({
    capa_id: props.capa.id,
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
    trainingForm.capa_id = props.capa.id;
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
    <app-layout :title="tm('title.showPage.title') + ' — ' + capa.code" :sub-title="tm('title.showPage.subTitle')">
        <template #actionArea>
            <audit-trail-button v-if="capa?.id" model="capa" :id="capa.id"/>
            <simple-button v-if="canKeepLesson" color="green" @click="keepLesson">
                <font-awesome-icon icon="book-open" class="mr-2"/>
                <span>Alınan Ders Olarak Kaydet</span>
            </simple-button>
            <help-button title="DÖF Detayı — Nasıl Çalışır?" subtitle="Aksiyon planı, doğrulama ve durum akışını buradan yönetin">
                <p><strong>Aksiyon Planı:</strong> Bir DÖF, kök nedeni ortadan kaldırmak için bir veya birden çok aksiyondan oluşur. İlk aksiyon eklendiğinde DÖF otomatik olarak "Aksiyon Planlandı" durumuna, ilk aksiyon başlatıldığında ise "Devam Ediyor" durumuna geçer.</p>
                <p><strong>Doğrulamaya Gönder:</strong> Tüm aksiyonlar tamamlanmadan DÖF doğrulamaya gönderilemez. Doğrulama, aksiyonların kök nedeni gerçekten ortadan kaldırıp kaldırmadığını (etkinliğini) kontrol eden ayrı bir adımdır.</p>
                <p><strong>Etkisiz kapanış bir çıkmaz değildir:</strong> Doğrulama "etkisiz" bulunursa DÖF "Kapatıldı (Etkisiz)" durumuna geçer; buradan "Yeniden Aç" ile tekrar "Devam Ediyor" durumuna alınıp yeni bir aksiyon döngüsü başlatılabilir — yeni bir DÖF kaydı açmaya gerek yoktur.</p>
                <p><strong>Kök Neden:</strong> Aksiyon planından ayrı, kök neden analizinin sonucunu belgeleyen serbest metin alanıdır.</p>
            </help-button>
            <simple-button type="route" :link="route('capa.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <!--Header Card-->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold">{{ capa.title }}</h2>
                    <span class="px-2 py-0.5 rounded text-xs mt-2 inline-block"
                          :class="statusColorClasses[capa.status] ?? 'bg-slate-100 text-slate-700'"
                          v-text="tm(`term.capaStatus.${capa.status}`)"/>
                    <div v-if="capa.problem" class="mt-2 text-xs text-slate-400">
                        Uygunsuzluk:
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('problem.show', capa.problem.id))">
                            {{ capa.problem.code }} — {{ capa.problem.title }}
                        </span>
                    </div>
                    <div v-if="capa.supplier" class="mt-2 text-xs text-slate-400">
                        Tedarikçi (SCAR):
                        <span class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('supplier.show', capa.supplier.id))">
                            {{ capa.supplier.code }} — {{ capa.supplier.name }}
                        </span>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <simple-button v-if="capa.status === 'in_progress'" color="green" @click="submitForVerification">
                        <span v-text="tm('action.submitForVerification')"/>
                    </simple-button>
                    <simple-button v-if="capa.status === 'pending_verification'" color="blue" @click="openVerify">
                        <span v-text="tm('action.verify')"/>
                    </simple-button>
                    <simple-button v-if="capa.status === 'closed_ineffective'" color="orange" @click="reopen">
                        <span v-text="tm('action.reopen')"/>
                    </simple-button>
                    <simple-button color="neutral" @click="openEdit">
                        <font-awesome-icon icon="edit" class="mr-2"/>
                        <span v-text="t('action.update')"/>
                    </simple-button>
                    <simple-button color="blue" @click="openRaiseTraining">
                        <font-awesome-icon icon="chalkboard-user" class="mr-2"/>
                        <span v-text="tm('action.raiseTraining')"/>
                    </simple-button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-sm">
                <div><span class="text-slate-400 block" v-text="tm('term.type')"/>{{ tm(`term.capaType.${capa.type}`) }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.sourceType')"/>{{ capa.capa_source_type?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.responsible')"/>{{ capa.responsible?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.openedBy')"/>{{ capa.opened_by?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.dueDate')"/>{{ formatDate(capa.due_date) }}</div>
                <div><span class="text-slate-400 block" v-text="tm('term.closedAt')"/>{{ formatDate(capa.closed_at) }}</div>
            </div>

            <div class="mt-4 text-sm">
                <span class="text-slate-400 block" v-text="tm('term.description')"/>
                <p>{{ capa.description }}</p>
            </div>
            <div v-if="capa.root_cause" class="mt-4 text-sm">
                <span class="text-slate-400 block" v-text="tm('term.rootCause')"/>
                <p>{{ capa.root_cause }}</p>
            </div>
            <div v-if="signatures.length" class="mt-4 text-sm">
                <span class="text-slate-400 block">Elektronik imzalar</span>
                <div v-for="sig in signatures" :key="sig.id" class="flex flex-wrap items-center gap-2">
                    <font-awesome-icon :icon="sig.intact ? 'signature' : 'triangle-exclamation'" :class="sig.intact ? 'text-emerald-600' : 'text-red-600'"/>
                    <span class="font-semibold">{{ sig.signer }}</span>
                    <span>{{ sig.meaning }}</span>
                    <span class="text-slate-400">{{ new Date(sig.signed_at).toLocaleString('tr-TR') }}</span>
                    <span v-if="!sig.intact" class="text-xs text-red-600">bütünlük doğrulanamadı</span>
                </div>
            </div>
        </div>

        <!--Root cause analysis: 5 Whys / fishbone-->
        <RootCauseAnalysis :capa="capa"/>

        <!--Actions-->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold" v-text="tm('title.createActionPage.title')"/>
                <simple-button color="green" @click="openCreateAction">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="tm('action.addAction')"/>
                </simple-button>
            </div>

            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2" v-text="tm('term.action')"/>
                    <th class="px-2 pb-2" v-text="tm('term.actionResponsible')"/>
                    <th class="px-2 pb-2" v-text="tm('term.actionDueDate')"/>
                    <th class="px-2 pb-2" v-text="tm('term.status')"/>
                    <th class="px-2 pb-2 text-right" v-text="t('table.actions')"/>
                </tr>
                </thead>
                <tbody>
                <tr v-for="action in capa.actions" :key="action.id" class="border-t border-slate-200 dark:border-slate-500">
                    <td class="px-2 py-2">{{ action.description }}</td>
                    <td class="px-2 py-2">{{ action.responsible?.name ?? '-' }}</td>
                    <td class="px-2 py-2">{{ formatDate(action.due_date) }}</td>
                    <td class="px-2 py-2">
                        <span class="px-2 py-0.5 rounded text-xs"
                              :class="actionStatusColorClasses[action.status] ?? 'bg-slate-100 text-slate-700'"
                              v-text="tm(`term.actionStatus.${action.status}`)"/>
                    </td>
                    <td class="px-2 py-2">
                        <div class="flex justify-end items-center gap-3">
                            <font-awesome-icon v-if="action.status === 'pending'" icon="play" title="start"
                                                class="action-button text-emerald-500 cursor-pointer" @click="startAction(action.id)"/>
                            <font-awesome-icon v-if="action.status !== 'done'" icon="circle-check" title="complete"
                                                class="action-button text-sky-600 cursor-pointer" @click="completeAction(action.id)"/>
                            <font-awesome-icon icon="edit" class="action-button text-sky-600 cursor-pointer" @click="openEditAction(action)"/>
                            <font-awesome-icon icon="trash" class="action-button text-rose-500 cursor-pointer" @click="deleteAction(action.id)"/>
                        </div>
                    </td>
                </tr>
                <tr v-if="capa.actions.length === 0">
                    <td colspan="5" class="text-center py-4 text-slate-400" v-text="t('message.feedback.noResults')"/>
                </tr>
                </tbody>
            </table>
        </div>

        <!--Linked Trainings-->
        <div v-if="capa.trainings?.length" class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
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
                <tr v-for="training in capa.trainings" :key="training.id" class="border-t border-slate-200 dark:border-slate-500">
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

        <!--Verifications-->
        <div v-if="capa.verifications.length > 0" class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
            <h3 class="font-bold mb-4" v-text="tm('title.verifyPage.title')"/>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2" v-text="tm('term.verificationDate')"/>
                    <th class="px-2 pb-2" v-text="tm('term.verifiedBy')"/>
                    <th class="px-2 pb-2" v-text="tm('term.isEffective')"/>
                    <th class="px-2 pb-2" v-text="tm('term.notes')"/>
                </tr>
                </thead>
                <tbody>
                <tr v-for="verification in capa.verifications" :key="verification.id" class="border-t border-slate-200 dark:border-slate-500">
                    <td class="px-2 py-2">{{ formatDate(verification.verification_date) }}</td>
                    <td class="px-2 py-2">{{ verification.verified_by?.name ?? '-' }}</td>
                    <td class="px-2 py-2">
                        <span class="px-2 py-0.5 rounded text-xs"
                              :class="verification.is_effective ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                              v-text="verification.is_effective ? tm('action.effective') : tm('action.ineffective')"/>
                    </td>
                    <td class="px-2 py-2">{{ verification.notes ?? '-' }}</td>
                </tr>
                </tbody>
            </table>
        </div>

        <!--Edit CAPA Modal-->
        <teleport to="body">
            <Modal v-model="showEditModal" :header="capa.code" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="title" :label="tm('term.title')" :errors="editV$.title.$errors">
                            <text-input v-model="editForm.title"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="type" :label="tm('term.type')" :errors="editV$.type.$errors">
                            <select-input v-model="editForm.type" :options="typeOptions"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="capa_source_type_id" :label="tm('term.sourceType')">
                            <select-input v-model="editForm.capa_source_type_id" :options="sourceTypeOptions" searchable/>
                        </input-group>

                        <input-group class="col-span-6" labelFor="description" :label="tm('term.description')" :errors="editV$.description.$errors">
                            <text-area-input v-model="editForm.description"/>
                        </input-group>

                        <input-group class="col-span-6" labelFor="root_cause" :label="tm('term.rootCause')">
                            <text-area-input v-model="editForm.root_cause"/>
                            <ai-suggest-button
                                v-if="aiAllowed"
                                class="mt-2"
                                route-name="capa.ai-suggestion"
                                :route-params="capa.id"
                                :fields="[{key: 'root_cause', label: tm('term.rootCause')}]"
                                @apply="editForm.root_cause = $event.text"
                            />
                        </input-group>

                        <input-group class="col-span-3" labelFor="responsible_id" :label="tm('term.responsible')" :errors="editV$.responsible_id.$errors">
                            <select-input v-model="editForm.responsible_id" :options="userOptions" searchable/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="due_date" :label="tm('term.dueDate')" :errors="editV$.due_date.$errors">
                            <text-input input-type="date" v-model="editForm.due_date"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.update')" color="green" @click="submitEdit" :loading="editForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!--Action Modal-->
        <teleport to="body">
            <Modal v-model="showActionModal" :header="tm('title.createActionPage.title')" :subHeader="tm('title.createActionPage.subTitle')" closeable close-button>
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="description" :label="tm('term.action')" :errors="actionV$.description.$errors">
                            <text-area-input v-model="actionForm.description"/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="responsible_id" :label="tm('term.actionResponsible')" :errors="actionV$.responsible_id.$errors">
                            <select-input v-model="actionForm.responsible_id" :options="userOptions" searchable/>
                        </input-group>

                        <input-group class="col-span-3" labelFor="due_date" :label="tm('term.actionDueDate')" :errors="actionV$.due_date.$errors">
                            <text-input input-type="date" v-model="actionForm.due_date"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(`action.${actionFormType === 'create' ? 'create' : 'update'}`)" color="green" @click="submitAction" :loading="actionForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!--Verify Modal-->
        <teleport to="body">
            <Modal v-model="showVerifyModal" :header="tm('title.verifyPage.title')" :subHeader="tm('title.verifyPage.subTitle')" closeable close-button>
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-6" labelFor="is_effective" :label="tm('term.isEffective')">
                            <switch-input v-model="verifyForm.is_effective"/>
                        </input-group>

                        <input-group class="col-span-6" labelFor="notes" :label="tm('term.notes')">
                            <text-area-input v-model="verifyForm.notes"/>
                        </input-group>

                        <input-group v-if="requiresSignature" class="col-span-6" labelFor="signature_password" label="Elektronik imza: şifreniz"
                                     :errors="verifyForm.errors.password ? [{$message: verifyForm.errors.password}] : []">
                            <input id="signature_password" v-model="verifyForm.password" type="password" autocomplete="current-password"
                                   class="w-full h-10 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="tm('action.verify')" color="green" @click="submitVerify" :loading="verifyForm.processing"/>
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
    </app-layout>
</template>

<style scoped>
.action-button {
    @apply hover:scale-110 active:scale-90 transition;
}
</style>

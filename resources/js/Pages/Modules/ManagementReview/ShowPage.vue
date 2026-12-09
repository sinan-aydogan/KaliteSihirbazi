<script setup>
import {computed, reactive, ref} from "vue"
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
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"
import ReviewInputs from "./Components/ReviewInputs.vue"
import Translates from "./translates"

const {t} = Translates()

const props = defineProps({
    review: Object,
    sections: {type: Array, default: () => []},
    categories: {type: Array, default: () => []},
    decisionStatuses: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
})

const draft = computed(() => props.review.status === 'draft')
const label = (list, id) => list.find(x => x.id === id)?.label ?? id
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const formatDateTime = (value) => value ? new Date(value).toLocaleString('tr-TR') : '-'
const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const errorsOf = (form, key) => form.errors[key] ? [{$message: form.errors[key]}] : []

/* Notes and conclusion */
const notesForm = useForm({
    input_notes: reactive({...(props.review.input_notes ?? {})}),
    conclusion: props.review.conclusion ?? '',
})
const saveNotes = (then) => notesForm.post(route('management-review.notes', props.review.id), {preserveScroll: true, onSuccess: () => typeof then === 'function' && then()})
const collect = () => router.post(route('management-review.collect', props.review.id), {}, {preserveScroll: true})
const complete = () => {
    if (!confirm('Gözden geçirme tamamlanınca girdiler, yorumlar ve sonuç kilitlenir. Devam edilsin mi?')) return
    // Save what is on screen first, so nothing typed is lost
    saveNotes(() => router.post(route('management-review.complete', props.review.id), {}, {preserveScroll: true}))
}
const print = () => window.open(route('management-review.print', props.review.id), '_blank')

/* Edit meeting details */
const showEdit = ref(false)
const editValues = () => ({
    title: props.review.title,
    review_date: props.review.review_date?.slice(0, 10),
    period_start: props.review.period_start?.slice(0, 10),
    period_end: props.review.period_end?.slice(0, 10),
    chair_id: props.review.chair_id,
    participants: props.review.participants.map(p => p.id),
})
const editForm = useForm(editValues())
const openEdit = () => {
    Object.assign(editForm, editValues())
    editForm.clearErrors()
    showEdit.value = true
}
const submitEdit = () => editForm.put(route('management-review.update', props.review.id), {preserveScroll: true, onSuccess: () => showEdit.value = false})

/* Decisions */
const showDecision = ref(false)
const decisionForm = useForm({id: null, category: 'improvement', description: '', responsible_id: null, due_date: '', status: 'open', result: ''})
const openDecision = (decision = null) => {
    decisionForm.reset()
    decisionForm.clearErrors()
    if (decision) {
        Object.assign(decisionForm, {
            id: decision.id, category: decision.category, description: decision.description, responsible_id: decision.responsible_id,
            due_date: decision.due_date?.slice(0, 10) ?? '', status: decision.status, result: decision.result ?? '',
        })
    }
    showDecision.value = true
}
const submitDecision = () => {
    const options = {preserveScroll: true, onSuccess: () => showDecision.value = false}
    decisionForm.id
        ? decisionForm.put(route('management-review.decision.update', decisionForm.id), options)
        : decisionForm.post(route('management-review.decision.store', props.review.id), options)
}
const removeDecision = (decision) => {
    if (confirm('Karar silinsin mi?')) router.delete(route('management-review.decision.destroy', decision.id), {preserveScroll: true})
}
const showCapa = ref(false)
const capaDecision = ref(null)
const capaForm = useForm({title: '', due_date: ''})
const openCapa = (decision) => {
    capaDecision.value = decision
    capaForm.reset()
    capaForm.clearErrors()
    capaForm.title = decision.description.slice(0, 200)
    capaForm.due_date = decision.due_date?.slice(0, 10) ?? ''
    showCapa.value = true
}
const submitCapa = () => capaForm.post(route('management-review.decision.capa', capaDecision.value.id), {preserveScroll: true, onSuccess: () => showCapa.value = false})
const decisionStatusColor = {open: 'bg-amber-100 text-amber-700', completed: 'bg-emerald-100 text-emerald-700', cancelled: 'bg-slate-100 text-slate-600'}
</script>

<template>
    <app-layout :title="review.code + ' — ' + review.title" :sub-title="t('title.indexPage.subTitle')">
        <template #actionArea>
            <audit-trail-button model="management-review" :id="review.id"/>
            <help-button title="Yönetimin Gözden Geçirmesi — Nasıl Çalışır?" subtitle="ISO 9001 9.3">
                <p><strong>Girdiler:</strong> Standardın 9.3.2 maddesindeki girdiler seçilen dönem için sistemden toplanır: önceki kararların durumu, müşteri şikâyetleri, kalite hedefleri, ürün uygunluğu, uygunsuzluk ve DÖF'ler, kalibrasyon, denetimler, tedarikçi performansı, riskler, iyileştirme ve eğitim. Dış/iç hususlardaki değişiklikler ve kaynak yeterliliği toplantıda yazılır.</p>
                <p><strong>Hazırlık:</strong> Taslak aşamasında girdiler yeniden toplanabilir, her girdiye yorum yazılabilir. Toplantının sonucu (KYS'nin uygunluğu, yeterliliği ve etkinliği) yazılmadan tamamlanamaz.</p>
                <p><strong>Çıktılar:</strong> İyileştirme fırsatları, KYS değişiklik ihtiyaçları ve kaynak ihtiyaçları karar olarak kaydedilir; sorumlu ve termin verilir, gerekirse DÖF'e dönüştürülür. Tamamlandıktan sonra tutanak kilitlenir, kararların durumu takip edilmeye devam eder ve bir sonraki gözden geçirmeye girdi olur.</p>
            </help-button>
            <simple-button type="route" :link="route('management-review.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <!-- Header -->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold">{{ review.title }}</h2>
                    <div class="flex gap-2 mt-2 items-center flex-wrap">
                        <span class="px-2 py-0.5 rounded text-xs" :class="draft ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'" v-text="t(`term.${review.status}`)"/>
                        <span class="text-xs text-slate-400">{{ review.code }}</span>
                    </div>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <simple-button v-if="draft" color="orange" @click="openEdit">
                        <font-awesome-icon icon="pen-to-square" class="mr-2"/>
                        <span v-text="t('action.edit')"/>
                    </simple-button>
                    <simple-button v-if="draft" color="blue" @click="collect">
                        <font-awesome-icon icon="arrows-rotate" class="mr-2"/>
                        <span v-text="t('action.collect')"/>
                    </simple-button>
                    <simple-button color="neutral" @click="print">
                        <font-awesome-icon icon="print" class="mr-2"/>
                        <span v-text="t('action.print')"/>
                    </simple-button>
                    <simple-button v-if="draft" color="green" @click="complete">
                        <font-awesome-icon icon="lock" class="mr-2"/>
                        <span v-text="t('action.complete')"/>
                    </simple-button>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 text-sm">
                <div><span class="text-slate-400 block" v-text="t('term.reviewDate')"/>{{ formatDate(review.review_date) }}</div>
                <div><span class="text-slate-400 block">{{ t('term.periodStart') }} – {{ t('term.periodEnd') }}</span>{{ formatDate(review.period_start) }} – {{ formatDate(review.period_end) }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.chair')"/>{{ review.chair?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.collectedAt')"/>{{ formatDateTime(review.inputs_collected_at) }}</div>
                <div class="col-span-2 md:col-span-4"><span class="text-slate-400 block" v-text="t('term.participants')"/>{{ review.participants.map(p => p.name).join(', ') || '-' }}</div>
                <div v-if="!draft" class="col-span-2 md:col-span-4 text-xs text-slate-500">
                    {{ t('term.completedBy') }}: {{ review.completed_by?.name ?? '-' }} — {{ formatDateTime(review.completed_at) }}. {{ t('term.lockedHint') }}
                </div>
            </div>
        </div>

        <!-- Inputs -->
        <h3 class="font-bold text-lg mb-3" v-text="t('term.inputs')"/>
        <review-inputs :inputs="review.inputs ?? {}" :sections="sections" :notes="draft ? notesForm.input_notes : (review.input_notes ?? {})" :editable="draft"/>

        <!-- Conclusion -->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-5 mt-6">
            <h4 class="font-bold mb-2" v-text="t('term.conclusion')"/>
            <textarea v-if="draft" v-model="notesForm.conclusion" rows="4" class="w-full rounded border-slate-300 dark:bg-slate-700 dark:border-slate-500 text-sm"/>
            <p v-else class="text-sm whitespace-pre-line">{{ review.conclusion }}</p>
            <div v-if="draft" class="flex justify-end mt-3">
                <simple-button color="green" @click="saveNotes" :loading="notesForm.processing">
                    <span v-text="t('action.saveNotes')"/>
                </simple-button>
            </div>
        </div>

        <!-- Decisions -->
        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-5 mt-6">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-bold text-lg" v-text="t('term.outputs')"/>
                <simple-button v-if="draft" color="green" @click="openDecision()">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="t('action.addDecision')"/>
                </simple-button>
            </div>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2" v-text="t('term.category')"/>
                    <th class="px-2 pb-2" v-text="t('term.description')"/>
                    <th class="px-2 pb-2" v-text="t('term.responsible')"/>
                    <th class="px-2 pb-2" v-text="t('term.dueDate')"/>
                    <th class="px-2 pb-2" v-text="t('term.status')"/>
                    <th class="px-2 pb-2" v-text="t('term.capa')"/>
                    <th class="px-2 pb-2"></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="decision in review.decisions" :key="decision.id" class="border-t border-slate-200 dark:border-slate-500 align-top">
                    <td class="px-2 py-2 text-xs whitespace-nowrap">{{ label(categories, decision.category) }}</td>
                    <td class="px-2 py-2">
                        {{ decision.description }}
                        <div v-if="decision.result" class="text-xs text-slate-500 mt-1">{{ t('term.result') }}: {{ decision.result }}</div>
                    </td>
                    <td class="px-2 py-2">{{ decision.responsible?.name ?? '-' }}</td>
                    <td class="px-2 py-2 whitespace-nowrap">{{ formatDate(decision.due_date) }}</td>
                    <td class="px-2 py-2"><span class="px-2 py-0.5 rounded text-xs" :class="decisionStatusColor[decision.status]" v-text="label(decisionStatuses, decision.status)"/></td>
                    <td class="px-2 py-2 text-xs">
                        <span v-if="decision.capa" class="text-sky-600 cursor-pointer hover:underline" @click="router.visit(route('capa.show', decision.capa.id))">{{ decision.capa.code }}</span>
                        <span v-else-if="decision.status === 'open'" class="text-rose-600 cursor-pointer hover:underline whitespace-nowrap" @click="openCapa(decision)" v-text="t('action.raiseCapa')"/>
                    </td>
                    <td class="px-2 py-2 text-right whitespace-nowrap">
                        <font-awesome-icon icon="pen-to-square" class="cursor-pointer text-sky-600 mr-3" @click="openDecision(decision)"/>
                        <font-awesome-icon v-if="draft" icon="trash-can" class="cursor-pointer text-rose-600" @click="removeDecision(decision)"/>
                    </td>
                </tr>
                <tr v-if="!review.decisions.length">
                    <td colspan="7" class="text-center py-4 text-slate-400" v-text="t('term.noDecisions')"/>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Edit meeting -->
        <teleport to="body">
            <Modal v-model="showEdit" :header="t('title.updatePage.title')" :sub-header="t('title.updatePage.subTitle')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="title" :label="t('term.title')" :errors="errorsOf(editForm, 'title')">
                            <text-input v-model="editForm.title"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="review_date" :label="t('term.reviewDate')" :errors="errorsOf(editForm, 'review_date')">
                            <text-input input-type="date" v-model="editForm.review_date"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="period_start" :label="t('term.periodStart')" :errors="errorsOf(editForm, 'period_start')">
                            <text-input input-type="date" v-model="editForm.period_start"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="period_end" :label="t('term.periodEnd')" :errors="errorsOf(editForm, 'period_end')">
                            <text-input input-type="date" v-model="editForm.period_end"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="chair_id" :label="t('term.chair')">
                            <select-input v-model="editForm.chair_id" :options="userOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="participants" :label="t('term.participants')">
                            <multi-select-input v-model="editForm.participants" :options="userOptions" searchable/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.save')" color="green" @click="submitEdit" :loading="editForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!-- Decision -->
        <teleport to="body">
            <Modal v-model="showDecision" :header="t('action.addDecision')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <template v-if="draft">
                            <input-group class="col-span-12" labelFor="category" :label="t('term.category')" :errors="errorsOf(decisionForm, 'category')">
                                <select-input v-model="decisionForm.category" :options="categories"/>
                            </input-group>
                            <input-group class="col-span-12" labelFor="description" :label="t('term.description')" :errors="errorsOf(decisionForm, 'description')">
                                <text-area-input v-model="decisionForm.description"/>
                            </input-group>
                            <input-group class="col-span-6" labelFor="responsible_id" :label="t('term.responsible')">
                                <select-input v-model="decisionForm.responsible_id" :options="userOptions" searchable/>
                            </input-group>
                            <input-group class="col-span-6" labelFor="due_date" :label="t('term.dueDate')" :errors="errorsOf(decisionForm, 'due_date')">
                                <text-input input-type="date" v-model="decisionForm.due_date"/>
                            </input-group>
                        </template>
                        <p v-else class="col-span-12 text-sm">{{ decisionForm.description }}</p>
                        <template v-if="decisionForm.id">
                            <input-group class="col-span-6" labelFor="status" :label="t('term.status')" :errors="errorsOf(decisionForm, 'status')">
                                <select-input v-model="decisionForm.status" :options="decisionStatuses"/>
                            </input-group>
                            <input-group class="col-span-12" labelFor="result" :label="t('term.result')">
                                <text-area-input v-model="decisionForm.result"/>
                            </input-group>
                        </template>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.save')" color="green" @click="submitDecision" :loading="decisionForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <!-- Decision to CAPA -->
        <teleport to="body">
            <Modal v-model="showCapa" :header="t('action.raiseCapa')" closeable close-button max-width="xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="title" :label="t('term.capaTitle')" :errors="errorsOf(capaForm, 'title')">
                            <text-input v-model="capaForm.title"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="due_date" :label="t('term.dueDate')" :errors="errorsOf(capaForm, 'due_date')">
                            <text-input input-type="date" v-model="capaForm.due_date"/>
                        </input-group>
                        <p class="col-span-12 text-xs text-slate-400">{{ t('term.responsible') }}: {{ capaDecision?.responsible?.name ?? '-' }}</p>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.raiseCapa')" color="red" @click="submitCapa" :loading="capaForm.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

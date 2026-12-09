<script setup>
import {computed, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import {Chart as ChartJS, registerables} from "chart.js"
import {Line} from "vue-chartjs"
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
import ObjectiveForm from "./Components/ObjectiveForm.vue"
import Translates from "./translates"

ChartJS.register(...registerables)
const {t} = Translates()

const props = defineProps({
    objective: Object,
    periods: {type: Array, default: () => []},
    indicators: {type: Array, default: () => []},
    frequencies: {type: Array, default: () => []},
    statuses: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
})

const statusColor = {
    active: 'bg-sky-100 text-sky-700',
    achieved: 'bg-emerald-100 text-emerald-700',
    not_achieved: 'bg-rose-100 text-rose-700',
    cancelled: 'bg-slate-100 text-slate-600',
}
const label = (list, id) => list.find(x => x.id === id)?.label ?? id
const number = (value) => value === null || value === undefined ? '-' : Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 3})
const withUnit = (value) => value === null || value === undefined ? '-' : `${number(value)} ${props.objective.unit ?? ''}`.trim()
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const periodLabel = (p) => `${formatDate(p.start)} – ${formatDate(p.end)}`
const meets = (value) => props.objective.direction === 'lower' ? Number(value) <= Number(props.objective.target) : Number(value) >= Number(props.objective.target)
const isAuto = computed(() => props.objective.indicator !== 'manual')
const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const errorsOf = (form, key) => form.errors[key] ? [{$message: form.errors[key]}] : []

const measured = computed(() => props.periods.filter(p => p.measurement))
const achievedCount = computed(() => measured.value.filter(p => p.measurement.achieved).length)

/* Chart: actual values against the target */
const chartData = computed(() => ({
    labels: props.periods.map(p => formatDate(p.start)),
    datasets: [
        {
            label: t('term.value'),
            data: props.periods.map(p => p.measurement ? Number(p.measurement.value) : (p.current && p.computed !== null ? Number(p.computed) : null)),
            borderColor: '#0ea5e9',
            backgroundColor: props.periods.map(p => {
                const v = p.measurement ? p.measurement.value : p.computed
                return v === null || v === undefined ? '#94a3b8' : (meets(v) ? '#10b981' : '#f43f5e')
            }),
            pointRadius: 5,
            tension: 0.2,
            spanGaps: true,
        },
        {
            label: t('term.target'),
            data: props.periods.map(() => Number(props.objective.target)),
            borderColor: '#f59e0b',
            borderDash: [6, 4],
            pointRadius: 0,
        },
    ],
}))
const chartOptions = {responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}}

/* Edit */
const showEdit = ref(false)
const editValues = () => {
    const o = props.objective
    return {
        id: o.id, title: o.title, description: o.description ?? '', department_id: o.department_id, owner_id: o.owner_id,
        indicator: o.indicator, unit: o.unit ?? '', direction: o.direction, baseline: o.baseline, target: o.target,
        frequency: o.frequency, start_date: o.start_date?.slice(0, 10), end_date: o.end_date?.slice(0, 10), plan: o.plan ?? '', status: o.status,
    }
}
const editForm = useForm(editValues())
const openEdit = () => {
    Object.assign(editForm, editValues())
    editForm.clearErrors()
    showEdit.value = true
}
const submitEdit = () => editForm.put(route('quality-objective.update', props.objective.id), {preserveScroll: true, onSuccess: () => showEdit.value = false})

/* Record a value */
const showMeasure = ref(false)
const measureForm = useForm({period_start: null, value: null, note: ''})
const measurePeriod = ref(null)
const openMeasure = (period) => {
    measurePeriod.value = period
    measureForm.clearErrors()
    measureForm.period_start = period.start
    measureForm.value = period.measurement?.value ?? period.computed ?? null
    measureForm.note = period.measurement?.note ?? ''
    showMeasure.value = true
}
const submitMeasure = () => measureForm.post(route('quality-objective.measure', props.objective.id), {preserveScroll: true, onSuccess: () => showMeasure.value = false})

const refresh = () => router.post(route('quality-objective.refresh', props.objective.id), {}, {preserveScroll: true})

/* CAPA for a missed period */
const showCapa = ref(false)
const capaMeasurement = ref(null)
const capaForm = useForm({title: '', description: '', responsible_id: null, due_date: ''})
const openCapa = (period) => {
    capaMeasurement.value = period.measurement
    capaForm.reset()
    capaForm.clearErrors()
    capaForm.title = `Hedef sapması: ${props.objective.title} (${periodLabel(period)})`
    capaForm.responsible_id = props.objective.owner_id
    showCapa.value = true
}
const submitCapa = () => capaForm.post(route('quality-objective.capa', capaMeasurement.value.id), {preserveScroll: true, onSuccess: () => showCapa.value = false})
</script>

<template>
    <app-layout :title="objective.code + ' — ' + objective.title" :sub-title="t('title.indexPage.subTitle')">
        <template #actionArea>
            <audit-trail-button model="quality-objective" :id="objective.id"/>
            <help-button title="Kalite Hedefleri — Nasıl Çalışır?" subtitle="ISO 9001 6.2 ve 9.1.3">
                <p><strong>Gösterge:</strong> Hedef elle girilen bir değerle ya da sistemin kayıtlardan hesapladığı bir göstergeyle (şikâyet sayısı, DÖF etkinlik oranı, ürün uygunluk oranı, kalibrasyon zamanında yapılma oranı vb.) izlenir.</p>
                <p><strong>Dönemler:</strong> Ölçüm sıklığına göre başlangıç ve bitiş arasındaki dönemler oluşur. {{ t('term.autoHint') }} {{ t('term.manualHint') }}</p>
                <p><strong>Sapma:</strong> Hedefi tutmayan bir dönem için hedef sahibine bildirim gider; buradan DÖF açılabilir. Sonuçlar yönetimin gözden geçirmesine girdi olarak aktarılır.</p>
            </help-button>
            <simple-button type="route" :link="route('quality-objective.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <div class="flex justify-between items-start flex-wrap gap-4">
                <div>
                    <h2 class="text-xl font-bold">{{ objective.title }}</h2>
                    <div class="flex gap-2 mt-2 items-center flex-wrap">
                        <span class="px-2 py-0.5 rounded text-xs" :class="statusColor[objective.status]" v-text="label(statuses, objective.status)"/>
                        <span class="text-xs text-slate-400">{{ objective.code }}</span>
                    </div>
                    <p v-if="objective.description" class="text-sm mt-2 whitespace-pre-line">{{ objective.description }}</p>
                </div>
                <div class="flex gap-2 flex-wrap">
                    <simple-button v-if="isAuto" color="blue" @click="refresh">
                        <font-awesome-icon icon="arrows-rotate" class="mr-2"/>
                        <span v-text="t('action.refresh')"/>
                    </simple-button>
                    <simple-button color="orange" @click="openEdit">
                        <font-awesome-icon icon="pen-to-square" class="mr-2"/>
                        <span v-text="t('action.edit')"/>
                    </simple-button>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mt-4 text-sm">
                <div class="md:col-span-2"><span class="text-slate-400 block" v-text="t('term.indicator')"/>{{ label(indicators, objective.indicator) }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.target')"/><b>{{ objective.direction === 'lower' ? '≤' : '≥' }} {{ withUnit(objective.target) }}</b></div>
                <div><span class="text-slate-400 block" v-text="t('term.baseline')"/>{{ withUnit(objective.baseline) }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.frequency')"/>{{ label(frequencies, objective.frequency) }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.achievement')"/><b>{{ achievedCount }} / {{ measured.length }}</b></div>
                <div><span class="text-slate-400 block" v-text="t('term.owner')"/>{{ objective.owner?.name ?? '-' }}</div>
                <div><span class="text-slate-400 block" v-text="t('term.department')"/>{{ objective.department?.name ?? '-' }}</div>
                <div class="md:col-span-2"><span class="text-slate-400 block">{{ t('term.startDate') }} – {{ t('term.endDate') }}</span>{{ formatDate(objective.start_date) }} – {{ formatDate(objective.end_date) }}</div>
            </div>
            <div v-if="objective.plan" class="mt-4 text-sm">
                <span class="text-slate-400 block" v-text="t('term.plan')"/>
                <p class="whitespace-pre-line">{{ objective.plan }}</p>
            </div>
        </div>

        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
            <h3 class="font-bold mb-4" v-text="t('term.chart')"/>
            <div class="h-72 bg-white dark:bg-slate-700 rounded p-2">
                <Line :data="chartData" :options="chartOptions"/>
            </div>
        </div>

        <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6">
            <h3 class="font-bold mb-4" v-text="t('term.periods')"/>
            <table class="w-full text-sm">
                <thead>
                <tr class="text-slate-400 text-left">
                    <th class="px-2 pb-2" v-text="t('term.period')"/>
                    <th class="px-2 pb-2" v-text="t('term.value')"/>
                    <th class="px-2 pb-2" v-text="t('term.achievement')"/>
                    <th class="px-2 pb-2" v-text="t('term.source')"/>
                    <th class="px-2 pb-2" v-text="t('term.note')"/>
                    <th class="px-2 pb-2" v-text="t('term.capa')"/>
                    <th class="px-2 pb-2"></th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="period in periods" :key="period.start" class="border-t border-slate-200 dark:border-slate-500" :class="period.current ? 'bg-sky-50 dark:bg-slate-700' : ''">
                    <td class="px-2 py-2 whitespace-nowrap">{{ periodLabel(period) }}</td>
                    <td class="px-2 py-2">
                        <template v-if="period.measurement">
                            <b :class="period.measurement.achieved ? 'text-emerald-600' : 'text-rose-600'">{{ withUnit(period.measurement.value) }}</b>
                        </template>
                        <template v-else-if="period.computed !== null && period.computed !== undefined">
                            <span class="text-slate-500" :title="t('term.computedNow')">≈ {{ withUnit(period.computed) }}</span>
                        </template>
                        <span v-else class="text-slate-400">-</span>
                    </td>
                    <td class="px-2 py-2 text-xs">
                        <span v-if="period.measurement" class="px-2 py-0.5 rounded" :class="period.measurement.achieved ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                              v-text="period.measurement.achieved ? t('term.achieved') : t('term.missed')"/>
                        <span v-else-if="period.current" class="text-sky-600" v-text="t('term.inProgress')"/>
                        <span v-else-if="period.finished" class="text-amber-600" v-text="isAuto && period.computed === null ? t('term.noData') : t('term.waiting')"/>
                        <span v-else class="text-slate-400" v-text="t('term.future')"/>
                    </td>
                    <td class="px-2 py-2 text-xs">
                        <template v-if="period.measurement">
                            {{ period.measurement.source === 'auto' ? t('term.auto') : (period.measurement.recorded_by?.name ?? t('term.manual')) }}
                        </template>
                    </td>
                    <td class="px-2 py-2 text-xs">{{ period.measurement?.note ?? '' }}</td>
                    <td class="px-2 py-2 text-xs">
                        <span v-if="period.measurement?.capa" class="text-sky-600 cursor-pointer hover:underline"
                              @click="router.visit(route('capa.show', period.measurement.capa.id))">{{ period.measurement.capa.code }}</span>
                        <span v-else-if="period.measurement && !period.measurement.achieved" class="text-rose-600 cursor-pointer hover:underline"
                              @click="openCapa(period)" v-text="t('action.raiseCapa')"/>
                    </td>
                    <td class="px-2 py-2 text-right">
                        <span v-if="period.finished || period.current" class="text-xs text-sky-600 cursor-pointer hover:underline whitespace-nowrap"
                              @click="openMeasure(period)" v-text="t('action.recordValue')"/>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <objective-form v-model="showEdit" :form="editForm" :indicators="indicators" :frequencies="frequencies" :statuses="statuses"
                        :departments="departments" :users="users" @submit="submitEdit"/>

        <teleport to="body">
            <Modal v-model="showMeasure" :header="t('action.recordValue')" :sub-header="measurePeriod ? periodLabel(measurePeriod) : ''" closeable close-button max-width="xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-6" labelFor="value" :label="`${t('term.value')} ${objective.unit ? '(' + objective.unit + ')' : ''}`" :errors="errorsOf(measureForm, 'value')">
                            <text-input input-type="number" v-model="measureForm.value"/>
                        </input-group>
                        <div class="col-span-6 text-sm pt-6">
                            {{ t('term.target') }}: <b>{{ objective.direction === 'lower' ? '≤' : '≥' }} {{ withUnit(objective.target) }}</b>
                            <span v-if="measureForm.value !== null && measureForm.value !== ''" class="ml-2 px-2 py-0.5 rounded text-xs"
                                  :class="meets(measureForm.value) ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                                  v-text="meets(measureForm.value) ? t('term.achieved') : t('term.missed')"/>
                        </div>
                        <p v-if="isAuto && measurePeriod?.computed !== null && measurePeriod?.computed !== undefined" class="col-span-12 text-xs text-slate-400">
                            {{ t('term.computedNow') }}: {{ withUnit(measurePeriod.computed) }}
                        </p>
                        <input-group class="col-span-12" labelFor="note" :label="t('term.note')">
                            <text-area-input v-model="measureForm.note"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.recordValue')" color="green" @click="submitMeasure" :loading="measureForm.processing"/>
                </template>
            </Modal>
        </teleport>

        <teleport to="body">
            <Modal v-model="showCapa" :header="t('action.raiseCapa')" :sub-header="objective.title" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-12" labelFor="title" :label="t('term.capaTitle')" :errors="errorsOf(capaForm, 'title')">
                            <text-input v-model="capaForm.title"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" :label="t('term.description')">
                            <text-area-input v-model="capaForm.description"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="responsible_id" :label="t('term.responsible')" :errors="errorsOf(capaForm, 'responsible_id')">
                            <select-input v-model="capaForm.responsible_id" :options="userOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="due_date" :label="t('term.dueDate')" :errors="errorsOf(capaForm, 'due_date')">
                            <text-input input-type="date" v-model="capaForm.due_date"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.raiseCapa')" color="red" @click="submitCapa" :loading="capaForm.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

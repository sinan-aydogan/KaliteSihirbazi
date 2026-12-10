<script setup>
import {computed, onMounted} from "vue"
import {Head, usePage} from "@inertiajs/vue3"
import Translates from "./translates"

const {t, te} = Translates()

const props = defineProps({
    review: Object,
    sections: {type: Array, default: () => []},
    categories: {type: Array, default: () => []},
    decisionStatuses: {type: Array, default: () => []},
    company: {type: String, default: ''},
})

// context_changes is collected since the context register; older reviews keep the blank lines
const manual = (section) => section === 'resources' || (section === 'context_changes' && !inputs.value?.context_changes)
const logo = computed(() => usePage().props.theme?.logoImage || '/assets/images/default/darkLogo.svg')
const label = (list, id) => list.find(x => x.id === id)?.label ?? id
const formatDate = (value) => value ? new Date(value).toLocaleDateString('tr-TR') : '-'
const formatDateTime = (value) => value ? new Date(value).toLocaleString('tr-TR', {dateStyle: 'short', timeStyle: 'short'}) : '-'
const number = (value) => value === null || value === undefined ? t('term.noData') : Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 2})
const metricLabel = (key) => te(`term.metrics.${key}`) ? t(`term.metrics.${key}`) : key
const inputs = computed(() => props.review.inputs ?? {})
const notes = computed(() => props.review.input_notes ?? {})

/* Figures of a section as label/value pairs, two pairs per table row; breakdowns get a full row */
const figureRows = (section) => {
    const data = inputs.value[section] ?? {}
    const rows = []
    let row = []
    Object.entries(data).forEach(([key, value]) => {
        if (key === 'items') return
        if (value !== null && typeof value === 'object') {
            if (row.length) rows.push(row)
            row = []
            const text = Object.entries(value).map(([name, count]) => `${name}: ${count}`).join(', ')
            rows.push([{label: metricLabel(key), value: text || t('term.noData'), wide: true}])
            return
        }
        row.push({label: metricLabel(key), value: number(value)})
        if (row.length === 2) {
            rows.push(row)
            row = []
        }
    })
    if (row.length) rows.push(row)
    return rows
}

const attendees = computed(() => {
    const list = []
    if (props.review.chair) list.push({name: props.review.chair.name, role: t('term.chairRole')})
    props.review.participants
        .filter(p => p.id !== props.review.chair?.id)
        .forEach(p => list.push({name: p.name, role: t('term.participantRole')}))
    // Room to add attendees by hand
    while (list.length < 4) list.push({name: '', role: ''})
    return list
})

const printedAt = new Date().toLocaleString('tr-TR', {dateStyle: 'short', timeStyle: 'short'})
const printNow = () => window.print()
onMounted(() => setTimeout(printNow, 500))
</script>

<template>
    <Head :title="review.code + ' — ' + review.title"/>
    <div class="minutes">
        <button type="button" class="print-button" @click="printNow">{{ t('action.print') }}</button>

        <!-- Form header -->
        <table class="head">
            <tbody>
            <tr>
                <td class="logo" rowspan="3"><img :src="logo" alt=""></td>
                <td class="title" rowspan="3">
                    <div class="company">{{ company }}</div>
                    <div class="doc-title">{{ t('term.minutesTitle') }}</div>
                    <div class="doc-sub">ISO 9001:2015 Madde 9.3</div>
                </td>
                <th>{{ t('term.docNo') }}</th>
                <td class="nowrap">{{ review.code }}</td>
            </tr>
            <tr>
                <th>{{ t('term.reviewDate') }}</th>
                <td class="nowrap">{{ formatDate(review.review_date) }}</td>
            </tr>
            <tr>
                <th>{{ t('term.status') }}</th>
                <td class="nowrap">{{ t(`term.${review.status}`) }}</td>
            </tr>
            </tbody>
        </table>

        <!-- Meeting -->
        <h2>1. {{ t('term.meetingInfo') }}</h2>
        <table>
            <tbody>
            <tr>
                <th class="w-key">{{ t('term.title') }}</th>
                <td colspan="3">{{ review.title }}</td>
            </tr>
            <tr>
                <th class="w-key">{{ t('term.periodStart') }} – {{ t('term.periodEnd') }}</th>
                <td>{{ formatDate(review.period_start) }} – {{ formatDate(review.period_end) }}</td>
                <th class="w-key">{{ t('term.collectedAt') }}</th>
                <td>{{ formatDateTime(review.inputs_collected_at) }}</td>
            </tr>
            </tbody>
        </table>

        <!-- Attendance -->
        <h2>2. {{ t('term.attendance') }}</h2>
        <table>
            <thead>
            <tr>
                <th class="w-no">#</th>
                <th>{{ t('term.participants') }}</th>
                <th class="w-role">{{ t('term.role') }}</th>
                <th class="w-sign">{{ t('term.signature') }}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(person, i) in attendees" :key="i" class="sign-row">
                <td class="w-no">{{ i + 1 }}</td>
                <td>{{ person.name }}</td>
                <td>{{ person.role }}</td>
                <td></td>
            </tr>
            </tbody>
        </table>

        <!-- Inputs -->
        <h2>3. {{ t('term.inputs') }}</h2>
        <div v-for="section in sections" :key="section" class="section">
            <table class="figures">
                <thead>
                <tr><th colspan="4" class="section-title">{{ t(`term.sections.${section}`) }}</th></tr>
                </thead>
                <tbody>
                <!-- Quality objectives -->
                <template v-if="section === 'objectives'">
                    <tr v-if="inputs.objectives?.length">
                        <td colspan="4" class="nested">
                            <table class="inner">
                                <thead>
                                <tr>
                                    <th>{{ t('term.code') }}</th>
                                    <th>{{ t('term.title') }}</th>
                                    <th>{{ t('term.objectiveCols.target') }}</th>
                                    <th>{{ t('term.objectiveCols.latest') }}</th>
                                    <th>{{ t('term.objectiveCols.achieved') }}</th>
                                    <th>{{ t('term.objectiveCols.status') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="o in inputs.objectives" :key="o.code">
                                    <td class="nowrap">{{ o.code }}</td>
                                    <td>{{ o.title }}</td>
                                    <td class="nowrap">{{ o.direction === 'lower' ? '≤' : '≥' }} {{ o.target }}</td>
                                    <td class="nowrap">{{ o.latest ?? '-' }}</td>
                                    <td class="nowrap">{{ o.achieved_periods }} / {{ o.measured_periods }}</td>
                                    <td class="nowrap">{{ o.status }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr v-else><td colspan="4" class="muted">{{ t('term.noData') }}</td></tr>
                </template>

                <!-- Collected figures -->
                <template v-else-if="!manual(section)">
                    <tr v-for="(row, i) in figureRows(section)" :key="i">
                        <template v-for="pair in row" :key="pair.label">
                            <th class="w-key">{{ pair.label }}</th>
                            <td :colspan="pair.wide ? 3 : 1" class="val">{{ pair.value }}</td>
                        </template>
                        <template v-if="row.length === 1 && !row[0].wide"><th class="w-key"></th><td class="val"></td></template>
                    </tr>
                    <tr v-if="!figureRows(section).length"><td colspan="4" class="muted">{{ t('term.noData') }}</td></tr>
                    <!-- Open actions from earlier reviews -->
                    <tr v-if="section === 'previous_actions' && inputs.previous_actions?.items?.length">
                        <td colspan="4" class="nested">
                            <table class="inner">
                                <thead>
                                <tr>
                                    <th v-for="col in ['review', 'description', 'responsible', 'due_date', 'status']" :key="col">{{ t(`term.prevCols.${col}`) }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="(item, i) in inputs.previous_actions.items" :key="i">
                                    <td class="nowrap">{{ item.review }}</td>
                                    <td>{{ item.description }}</td>
                                    <td>{{ item.responsible ?? '-' }}</td>
                                    <td class="nowrap">{{ formatDate(item.due_date) }}</td>
                                    <td class="nowrap">{{ item.status }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </template>

                <!-- Comment, or lines to write on -->
                <tr>
                    <th class="w-key">{{ t('term.comment') }}</th>
                    <td colspan="3">
                        <span v-if="notes[section]" class="pre">{{ notes[section] }}</span>
                        <template v-else>
                            <span class="line"></span>
                            <span v-if="manual(section)" class="line"></span>
                        </template>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <!-- Conclusion -->
        <h2>4. {{ t('term.conclusion') }}</h2>
        <table>
            <tbody>
            <tr>
                <td>
                    <span v-if="review.conclusion" class="pre">{{ review.conclusion }}</span>
                    <template v-else><span class="line"></span><span class="line"></span><span class="line"></span></template>
                </td>
            </tr>
            </tbody>
        </table>

        <!-- Decisions -->
        <h2>5. {{ t('term.outputs') }}</h2>
        <table>
            <thead>
            <tr>
                <th class="w-no">#</th>
                <th class="w-cat">{{ t('term.category') }}</th>
                <th>{{ t('term.description') }}</th>
                <th class="w-person">{{ t('term.responsible') }}</th>
                <th class="w-date">{{ t('term.dueDate') }}</th>
                <th class="w-status">{{ t('term.status') }}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(d, i) in review.decisions" :key="d.id">
                <td class="w-no">{{ i + 1 }}</td>
                <td>{{ label(categories, d.category) }}</td>
                <td>{{ d.description }}<span v-if="d.capa" class="muted"> (DÖF {{ d.capa.code }})</span></td>
                <td>{{ d.responsible?.name ?? '-' }}</td>
                <td class="nowrap">{{ formatDate(d.due_date) }}</td>
                <td>{{ label(decisionStatuses, d.status) }}</td>
            </tr>
            <tr v-if="!review.decisions.length"><td colspan="6" class="muted center">{{ t('term.noDecisions') }}</td></tr>
            </tbody>
        </table>

        <!-- Approval -->
        <h2>6. {{ t('term.approval') }}</h2>
        <table class="approval">
            <thead>
            <tr>
                <th>{{ t('term.preparedBy') }}</th>
                <th>{{ t('term.approvedBy') }}</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>{{ review.completed_by?.name ?? '' }}<div class="muted small">{{ review.completed_at ? formatDateTime(review.completed_at) : '' }}</div></td>
                <td>{{ review.chair?.name ?? '' }}</td>
            </tr>
            <tr class="sign-row">
                <td><span class="muted small">{{ t('term.signature') }}</span></td>
                <td><span class="muted small">{{ t('term.signature') }}</span></td>
            </tr>
            </tbody>
        </table>

        <div class="footer">{{ review.code }} · {{ t('term.printedAt') }}: {{ printedAt }}</div>
    </div>
</template>

<style scoped>
.minutes {
    font-family: Arial, Helvetica, sans-serif;
    color: #0f172a;
    background: #fff;
    max-width: 210mm;
    margin: 0 auto;
    padding: 12mm;
    font-size: 10pt;
    line-height: 1.35;
}
h2 {
    font-size: 11pt;
    margin: 14px 0 6px;
    break-after: avoid;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #94a3b8;
    padding: 4px 6px;
    text-align: left;
    vertical-align: top;
}
th {
    background: #f1f5f9;
    font-weight: 600;
}
.head td, .head th { vertical-align: middle; }
.head .logo { width: 28mm; text-align: center; }
.head .logo img { max-height: 18mm; max-width: 24mm; margin: 0 auto; }
.head .title { text-align: center; }
.head .company { font-size: 9pt; color: #475569; }
.head .doc-title { font-size: 14pt; font-weight: 700; margin: 2px 0; }
.head .doc-sub { font-size: 8.5pt; color: #64748b; }
.head th { width: 26mm; font-size: 9pt; }
.section { margin-bottom: 6px; break-inside: avoid; }
.section-title { background: #e2e8f0; font-size: 10pt; }
.w-key { width: 30%; font-weight: 400; color: #334155; }
.figures { table-layout: fixed; }
.figures .w-key { width: 32%; }
.figures .val { width: 18%; font-weight: 600; }
.nested { padding: 0; border: none; }
.inner th, .inner td { font-size: 9pt; }
.w-no { width: 8mm; text-align: center; }
.w-role { width: 30mm; }
.w-sign { width: 45mm; }
.w-cat { width: 32mm; }
.w-person { width: 34mm; }
.w-date { width: 22mm; }
.w-status { width: 22mm; }
.sign-row td { height: 11mm; }
.approval th, .approval td { width: 50%; }
.line { display: block; border-bottom: 1px dotted #94a3b8; height: 6mm; }
.pre { white-space: pre-line; }
.muted { color: #64748b; font-weight: 400; }
.small { font-size: 8.5pt; }
.center { text-align: center; }
.nowrap { white-space: nowrap; }
.footer { margin-top: 10px; font-size: 8pt; color: #64748b; text-align: right; }
.print-button {
    margin-bottom: 10px;
    padding: 6px 14px;
    border-radius: 6px;
    background: #1e293b;
    color: #fff;
    font-size: 9pt;
}
tr { break-inside: avoid; }
thead { display: table-header-group; }
@media print {
    .print-button { display: none; }
    .minutes { padding: 0; max-width: none; }
}
</style>

<style>
@page {
    size: A4;
    margin: 12mm 12mm 14mm;
    @bottom-right {
        content: "Sayfa " counter(page) " / " counter(pages);
        font-family: Arial, Helvetica, sans-serif;
        font-size: 8pt;
        color: #64748b;
    }
}
</style>

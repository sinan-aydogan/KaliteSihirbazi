<script setup>
import AppLayout from "@/Layouts/AppLayout.vue"
import {computed, reactive, watch} from "vue"
import {router, Link} from "@inertiajs/vue3"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import HelpButton from "@/Components/Help/HelpButton.vue"

/* SPC: individuals and moving range charts, rule signals and capability of one numeric field */
const props = defineProps({
    forms: {type: Array, default: () => []},
    points: {type: Array, default: () => []},
    filters: {type: Object, default: () => ({})},
    result: {type: Object, default: null},
    rules: {type: Object, default: () => ({})},
})

const filter = reactive({...props.filters})
const fieldOptions = computed(() => props.forms.find(f => f.id === filter.form)?.fields ?? [])
watch(() => filter.form, (v, old) => {
    if (old !== undefined && v !== old) filter.field = fieldOptions.value[0]?.id ?? null
})
const apply = () => router.get(route('quality-spc.index'), Object.fromEntries(Object.entries(filter).filter(([, v]) => v !== null && v !== '')), {preserveState: true})

const fmt = (v, d = 3) => v === null || v === undefined ? '-' : Number(v).toLocaleString('tr-TR', {maximumFractionDigits: d})
const s = computed(() => props.result?.stats ?? {})
const pts = computed(() => props.result?.points ?? [])
const signalIdx = computed(() => new Set((props.result?.signals ?? []).map(x => x.index)))

/* Chart geometry */
const W = 900, H = 260, PAD = {l: 56, r: 70, t: 12, b: 24}
const chart = (values, lines) => {
    const all = [...values, ...lines.filter(l => l.v !== null && l.v !== undefined).map(l => l.v)]
    if (!all.length) return null
    let min = Math.min(...all), max = Math.max(...all)
    if (min === max) { min -= 1; max += 1 }
    const span = max - min
    min -= span * 0.08; max += span * 0.08
    const x = (i) => PAD.l + (values.length > 1 ? i * (W - PAD.l - PAD.r) / (values.length - 1) : (W - PAD.l - PAD.r) / 2)
    const y = (v) => PAD.t + (max - v) * (H - PAD.t - PAD.b) / (max - min)
    return {x, y, path: values.map((v, i) => `${i ? 'L' : 'M'}${x(i).toFixed(1)},${y(v).toFixed(1)}`).join(' ')}
}
const iLines = computed(() => [
    {v: s.value.usl, label: 'ÜTS', cls: 'stroke-rose-500', dash: ''},
    {v: s.value.lsl, label: 'ATS', cls: 'stroke-rose-500', dash: ''},
    {v: s.value.ucl, label: 'ÜKS', cls: 'stroke-amber-500', dash: '6 4'},
    {v: s.value.lcl, label: 'AKS', cls: 'stroke-amber-500', dash: '6 4'},
    {v: s.value.mean, label: 'X̄', cls: 'stroke-emerald-500', dash: ''},
    {v: s.value.target, label: 'Hedef', cls: 'stroke-sky-400', dash: '2 3'},
].filter(l => l.v !== null && l.v !== undefined))
const iChart = computed(() => chart(pts.value.map(p => p.value), iLines.value))
const ranges = computed(() => pts.value.slice(1).map((p, i) => Math.abs(p.value - pts.value[i].value)))
const mrLines = computed(() => [
    {v: s.value.mr_ucl, label: 'ÜKS', cls: 'stroke-amber-500', dash: '6 4'},
    {v: s.value.mr_bar, label: 'MR̄', cls: 'stroke-emerald-500', dash: ''},
].filter(l => l.v !== null && l.v !== undefined))
const mrChart = computed(() => chart(ranges.value, mrLines.value))

/* Pushes labels that would otherwise land on top of each other apart, top to bottom, within [min, max] */
const declutter = (items, gap, min, max) => {
    const arr = items.map(it => ({...it})).sort((a, b) => a.y - b.y)
    for (let i = 1; i < arr.length; i++) {
        if (arr[i].y - arr[i - 1].y < gap) arr[i].y = arr[i - 1].y + gap
    }
    const overflow = arr.length ? arr[arr.length - 1].y - max : 0
    if (overflow > 0) arr.forEach(it => { it.y -= overflow })
    if (arr.length && arr[0].y < min) arr[0].y = min
    return arr
}
const iLineLabels = computed(() => iChart.value
    ? declutter(iLines.value.map(l => ({...l, y: iChart.value.y(l.v) + 4})), 13, PAD.t + 8, H - PAD.b)
    : [])
const mrLineLabels = computed(() => mrChart.value
    ? declutter(mrLines.value.map(l => ({...l, y: mrChart.value.y(l.v) * 0.7 + 4})), 13, PAD.t + 8, H * 0.7 - PAD.b * 0.7)
    : [])

const capTone = (v) => v === null || v === undefined ? '' : v >= 1.33 ? 'text-emerald-600' : v >= 1 ? 'text-amber-500' : 'text-rose-600'
const tiles = computed(() => [
    {label: 'n', value: s.value.n, d: 0},
    {label: 'Ortalama', value: s.value.mean},
    {label: 'σ (kısa dönem)', value: s.value.sigma_within},
    {label: 'σ (genel)', value: s.value.sd_overall},
    {label: 'Cp', value: s.value.cp, cap: true},
    {label: 'Cpk', value: s.value.cpk, cap: true},
    {label: 'Pp', value: s.value.pp, cap: true},
    {label: 'Ppk', value: s.value.ppk, cap: true},
    {label: 'Tolerans dışı', value: s.value.out_of_spec, d: 0},
])
const when = (iso) => new Date(iso).toLocaleString('tr-TR', {dateStyle: 'short', timeStyle: 'short'})
</script>

<template>
    <app-layout title="İstatistiksel Proses Kontrol (SPC)" sub-title="Kontrol kartları ve proses yeterliliği">
        <template #actionArea>
            <help-button title="SPC — Nasıl Çalışır?">
                <ul class="list-disc pl-5 space-y-1">
                    <li>Kalite formlarındaki sayısal alanların ölçümleri için <b>bireysel değer (I)</b> ve <b>hareketli aralık (MR)</b> kontrol kartı çizilir.</li>
                    <li>Kontrol sınırları ortalama ± 3σ'dır; σ hareketli aralık ortalamasından (MR̄ / 1,128) hesaplanır. Tolerans sınırları (ÜTS/ATS) formdaki alan tanımından gelir.</li>
                    <li>Kural ihlalleri (sınır dışı nokta, 9 nokta aynı tarafta, 6 nokta sürekli artış/azalış, 3'te 2 nokta 2σ dışında) kırmızı gösterilir; prosesin kontrol dışı olduğuna işaret eder.</li>
                    <li><b>Cp/Cpk</b> kısa dönem, <b>Pp/Ppk</b> genel standart sapmayla hesaplanır; 1,33 ve üzeri yeterli kabul edilir. Güvenilir bir yeterlilik için en az 25–30 ölçüm önerilir.</li>
                </ul>
            </help-button>
        </template>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end mb-6 bg-white dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700 p-4">
            <label class="md:col-span-4 text-sm">Kalite formu<select-input v-model="filter.form" :options="forms" searchable/></label>
            <label class="md:col-span-3 text-sm">Ölçü / alan<select-input v-model="filter.field" :options="fieldOptions"/></label>
            <label class="md:col-span-3 text-sm">Kalite noktası<select-input v-model="filter.point" :options="points" searchable select-text="Tümü"/></label>
            <label class="md:col-span-1 text-sm">Başlangıç<input v-model="filter.from" type="date" class="w-full h-10 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"/></label>
            <label class="md:col-span-1 text-sm">Bitiş<input v-model="filter.to" type="date" class="w-full h-10 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"/></label>
            <div class="md:col-span-12 flex justify-end"><simple-button color="blue" @click="apply" :disabled="!filter.form || !filter.field">Göster</simple-button></div>
        </div>

        <p v-if="!forms.length" class="text-slate-500">Sayısal alanı olan bir kalite formu bulunmuyor.</p>
        <p v-else-if="!result" class="text-slate-500">Bir form ve ölçü seçin.</p>
        <template v-else>
            <p v-if="result.points.length < 2" class="text-slate-500 mb-4">Seçilen aralıkta bu ölçü için yeterli veri yok ({{ result.points.length }} ölçüm).</p>
            <template v-else>
                <div class="grid grid-cols-3 md:grid-cols-9 gap-2 mb-4">
                    <div v-for="t in tiles" :key="t.label" class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-2 text-center">
                        <p class="text-[11px] text-slate-500">{{ t.label }}</p>
                        <p class="text-lg font-bold" :class="t.cap ? capTone(t.value) : ''">{{ fmt(t.value, t.d ?? 3) }}</p>
                    </div>
                </div>
                <p v-if="s.n < 25" class="text-xs text-amber-600 mb-2">Yeterlilik endeksleri için ölçüm sayısı az ({{ s.n }}); sonuçları dikkatle yorumlayın.</p>
                <p v-if="result.truncated" class="text-xs text-slate-500 mb-2">Son 500 ölçüm gösteriliyor.</p>

                <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4 mb-4">
                    <h3 class="text-sm font-semibold mb-2">Bireysel değerler (I) {{ s.unit ? '— ' + s.unit : '' }}</h3>
                    <svg v-if="iChart" :viewBox="`0 0 ${W} ${H}`" class="w-full h-auto text-slate-400">
                        <line v-for="l in iLines" :key="l.label" :x1="PAD.l" :x2="W - PAD.r" :y1="iChart.y(l.v)" :y2="iChart.y(l.v)" :class="l.cls" :stroke-dasharray="l.dash" stroke-width="1.2"/>
                        <text v-for="l in iLineLabels" :key="'t' + l.label" :x="W - PAD.r + 4" :y="l.y" class="fill-current text-[11px]">{{ l.label }} {{ fmt(l.v) }}</text>
                        <path :d="iChart.path" class="stroke-sky-600 fill-none" stroke-width="1.5"/>
                        <circle v-for="(p, i) in pts" :key="p.id" :cx="iChart.x(i)" :cy="iChart.y(p.value)" r="3.5"
                                :class="signalIdx.has(i) ? 'fill-rose-600' : 'fill-sky-600'">
                            <title>{{ when(p.at) }}: {{ fmt(p.value) }}</title>
                        </circle>
                    </svg>
                </section>

                <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4 mb-4">
                    <h3 class="text-sm font-semibold mb-2">Hareketli aralık (MR)</h3>
                    <svg v-if="mrChart" :viewBox="`0 0 ${W} ${H * 0.7}`" class="w-full h-auto text-slate-400">
                        <g :transform="`scale(1, 0.7)`">
                            <g v-for="l in mrLines" :key="l.label">
                                <line :x1="PAD.l" :x2="W - PAD.r" :y1="mrChart.y(l.v)" :y2="mrChart.y(l.v)" :class="l.cls" :stroke-dasharray="l.dash" stroke-width="1.2"/>
                            </g>
                            <path :d="mrChart.path" class="stroke-slate-500 fill-none" stroke-width="1.5"/>
                        </g>
                        <text v-for="l in mrLineLabels" :key="'t' + l.label" :x="W - PAD.r + 4" :y="l.y" class="fill-current text-[11px]">{{ l.label }} {{ fmt(l.v) }}</text>
                    </svg>
                </section>

                <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
                    <h3 class="text-sm font-semibold mb-2">Kural ihlalleri ({{ result.signals.length }})</h3>
                    <p v-if="!result.signals.length" class="text-sm text-emerald-600">Proses istatistiksel kontrol altında görünüyor.</p>
                    <ul v-else class="text-sm space-y-1 max-h-64 overflow-y-auto">
                        <li v-for="sig in result.signals" :key="sig.index + '-' + sig.rule" class="flex gap-3">
                            <span class="text-slate-500 w-36 shrink-0">{{ when(pts[sig.index].at) }}</span>
                            <span class="w-20 shrink-0 font-semibold">{{ fmt(pts[sig.index].value) }}</span>
                            <span class="text-rose-600">{{ sig.label }}</span>
                            <Link :href="route('quality-measurement.show', pts[sig.index].id)" class="ml-auto text-sky-600 hover:underline">Ölçüm</Link>
                        </li>
                    </ul>
                </section>
            </template>
        </template>
    </app-layout>
</template>

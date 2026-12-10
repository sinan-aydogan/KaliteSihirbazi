<script setup>
import {computed} from "vue"
import {useForm} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Gauge R&R data entry: operators x parts x trials, and the study result */
const props = defineProps({register: Object, record: Object, extra: Object})

const ops = computed(() => props.extra.operators ?? [])
const parts = computed(() => props.extra.parts ?? 0)
const trials = computed(() => props.extra.trials ?? 0)

const grid = () => ops.value.map((_, o) => Array.from({length: parts.value}, (_, p) =>
    Array.from({length: trials.value}, (_, t) => props.extra.measurements?.[o]?.[p]?.[t] ?? null)))
const form = useForm({measurements: grid()})
const filled = computed(() => form.measurements.flat(2).filter(v => v !== null && v !== '').length)
const total = computed(() => ops.value.length * parts.value * trials.value)
const save = () => form.post(route(`${props.register.key}.action`, {id: props.record.id, action: 'measurements'}), {preserveScroll: true})

const r = computed(() => props.extra.results)
const decision = computed(() => props.extra.decisions?.find(d => d.id === r.value?.decision))
const tone = {green: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300', amber: 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300', red: 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300'}
const fmt = (v, d = 4) => v === null || v === undefined ? '-' : Number(v).toLocaleString('tr-TR', {maximumFractionDigits: d})
const rows = computed(() => r.value ? [
    {label: 'Tekrarlanabilirlik (EV, cihaz)', v: r.value.ev, pct: r.value.ev_pct, tol: r.value.ev_tol_pct},
    {label: 'Tekrar üretilebilirlik (AV, operatör)', v: r.value.av, pct: r.value.av_pct, tol: r.value.av_tol_pct},
    {label: 'GR&R', v: r.value.grr, pct: r.value.grr_pct, tol: r.value.grr_tol_pct, strong: true},
    {label: 'Parça değişkenliği (PV)', v: r.value.pv, pct: r.value.pv_pct, tol: null},
    {label: 'Toplam değişkenlik (TV)', v: r.value.tv, pct: 100, tol: null},
] : [])
const flagged = computed(() => new Set((r.value?.out_of_control ?? []).map(x => `${x.operator}-${x.part}`)))
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="font-semibold text-slate-700 dark:text-slate-200">Ölçüm Tablosu <span class="text-xs font-normal text-slate-500">({{ filled }} / {{ total }})</span></h2>
            <simple-button v-if="extra.canEdit" color="blue" @click="save" :loading="form.processing">
                <font-awesome-icon icon="floppy-disk" class="mr-2"/>Ölçümleri Kaydet
            </simple-button>
        </div>
        <p v-if="form.hasErrors" class="text-sm text-rose-600 mb-2">Ölçümler sayı olmalıdır.</p>
        <div class="overflow-x-auto">
            <table class="text-sm border-collapse">
                <thead>
                <tr class="text-slate-500">
                    <th class="px-2 py-1 text-left">Operatör</th>
                    <th class="px-2 py-1 text-left">Tekrar</th>
                    <th v-for="p in parts" :key="p" class="px-1 py-1 text-center">Parça {{ p }}</th>
                </tr>
                </thead>
                <tbody>
                <template v-for="(op, o) in ops" :key="o">
                    <tr v-for="t in trials" :key="t" :class="t === 1 ? 'border-t border-slate-200 dark:border-slate-700' : ''">
                        <td class="px-2 py-1 font-semibold">{{ t === 1 ? op : '' }}</td>
                        <td class="px-2 py-1 text-slate-500">{{ t }}</td>
                        <td v-for="p in parts" :key="p" class="px-1 py-0.5">
                            <input v-model="form.measurements[o][p - 1][t - 1]" type="number" step="any" :disabled="!extra.canEdit"
                                   class="w-20 h-8 px-1 rounded border text-sm text-right dark:bg-slate-900/30 dark:border-slate-600"
                                   :class="flagged.has(`${o}-${p - 1}`) ? 'border-rose-400 bg-rose-50' : 'border-slate-300'"/>
                        </td>
                    </tr>
                </template>
                </tbody>
            </table>
        </div>
        <p v-if="flagged.size" class="text-xs text-rose-600 mt-2">Kırmızı hücrelerde tekrarlar arası açıklık kontrol sınırının (ÜKS<sub>R</sub> = {{ fmt(r.ucl_r) }}) üzerinde; ölçümü veya yöntemi kontrol edin.</p>

        <div v-if="r" class="mt-5 grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-slate-500">
                    <tr><th class="text-left py-1">Kaynak</th><th class="text-right">Std. sapma</th><th class="text-right">% Toplam değişkenlik</th><th class="text-right">% Tolerans</th></tr>
                    </thead>
                    <tbody>
                    <tr v-for="row in rows" :key="row.label" class="border-t border-slate-100 dark:border-slate-700" :class="row.strong ? 'font-semibold' : ''">
                        <td class="py-1">{{ row.label }}</td>
                        <td class="text-right">{{ fmt(row.v) }}</td>
                        <td class="text-right">{{ fmt(row.pct, 2) }}</td>
                        <td class="text-right">{{ fmt(row.tol, 2) }}</td>
                    </tr>
                    </tbody>
                </table>
                <p class="text-xs text-slate-500 mt-2">Operatör ortalamaları: <span v-for="(m, i) in r.operator_means" :key="i" class="mr-3">{{ ops[i] }}: {{ fmt(m) }}</span></p>
            </div>
            <div class="rounded-lg border border-slate-200 dark:border-slate-700 p-4 text-center space-y-2">
                <p class="text-xs text-slate-500">%GRR ({{ r.judged_on === 'tolerance' ? 'toleransa göre' : 'toplam değişkenliğe göre' }})</p>
                <p class="text-3xl font-bold">{{ fmt(r.judged_pct, 2) }}</p>
                <span v-if="decision" class="inline-block px-3 py-1 rounded-full text-sm" :class="tone[decision.color]">{{ decision.label }}</span>
                <p class="text-sm">ndc: <b :class="r.ndc !== null && r.ndc < 5 ? 'text-rose-600' : 'text-emerald-600'">{{ r.ndc ?? '-' }}</b> <span class="text-xs text-slate-500">(en az 5)</span></p>
            </div>
        </div>
        <p v-else class="mt-4 text-sm text-slate-500">Tablo tamamlanınca GR&R sonucu hesaplanır.</p>
    </section>
</template>

<script setup>
import {Link, router, useForm} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import {useFormat} from "@/Stores/useFormat.js"

/* Lot genealogy: inputs, shipments, tracing in both directions and quality records */
const props = defineProps({register: Object, record: Object, extra: Object})
const format = useFormat()

const url = (action) => route(`${props.register.key}.action`, {id: props.record.id, action})
const inputForm = useForm({lot_number: '', quantity: null})
const shipmentForm = useForm({customer_id: '', quantity: null, shipped_at: new Date().toLocaleDateString('sv-SE'), reference: ''})
const blankToNull = (d) => ({...d, quantity: d.quantity === '' ? null : d.quantity})
const addInput = () => inputForm.transform(blankToNull).post(url('addinput'), {preserveScroll: true, onSuccess: () => inputForm.reset()})
const addShipment = () => shipmentForm.transform(blankToNull).post(url('addshipment'), {preserveScroll: true, onSuccess: () => shipmentForm.reset()})
const remove = (action, id) => {
    if (confirm('Bu satır silinsin mi?')) router.post(url(action), {id}, {preserveScroll: true})
}

const qty = (v, unit) => v === null || v === undefined ? '-' : `${Number(v).toLocaleString('tr-TR', {maximumFractionDigits: 3})} ${unit ?? ''}`
const option = (list, id) => list?.find(o => o.id === id)
const tone = {green: 'bg-emerald-100 text-emerald-700', amber: 'bg-amber-100 text-amber-700', red: 'bg-rose-100 text-rose-700'}
const card = 'rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4'
const input = 'h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
const directions = [
    {key: 'back', title: 'Geriye izleme', hint: 'Bu lotun üretildiği lotlar', empty: 'Girdi lotu yok.'},
    {key: 'forward', title: 'İleriye izleme', hint: 'Bu lotun girdiği lotlar', empty: 'Başka lotta kullanılmadı.'},
]
</script>

<template>
    <div class="space-y-4 text-sm">
        <section :class="card">
            <h2 class="font-semibold mb-2">Kullanılan Lotlar</h2>
            <p v-if="!extra.inputs.length" class="text-slate-500">Girdi lotu eklenmedi.</p>
            <ul v-else>
                <li v-for="i in extra.inputs" :key="i.id" class="flex flex-wrap items-center gap-3 py-1.5 border-t border-slate-100 dark:border-slate-700">
                    <Link :href="route('production-lot.show', i.lot_id)" class="font-semibold text-sky-600">{{ i.lot_number }}</Link>
                    <span>{{ i.title }}</span><span class="text-slate-500">{{ qty(i.quantity, i.unit) }}</span>
                    <button v-if="extra.canEdit" type="button" class="ml-auto text-rose-600" @click="remove('removeinput', i.id)">Çıkar</button>
                </li>
            </ul>
            <form v-if="extra.canEdit" class="flex flex-wrap items-center gap-2 mt-3" @submit.prevent="addInput">
                <input v-model="inputForm.lot_number" :class="input" placeholder="Lot numarası (barkod okutulabilir)" aria-label="Girdi lot numarası" class="w-64"/>
                <input v-model="inputForm.quantity" :class="input" type="number" step="any" min="0" placeholder="Miktar" aria-label="Kullanılan miktar" class="w-28"/>
                <simple-button color="blue" size="sm" :loading="inputForm.processing" @click.prevent="addInput">Ekle</simple-button>
                <span class="text-rose-600">{{ inputForm.errors.lot_number || inputForm.errors.quantity }}</span>
            </form>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <section v-for="d in directions" :key="d.key" :class="card">
                <h2 class="font-semibold">{{ d.title }}</h2>
                <p class="text-xs text-slate-500 mb-2">{{ d.hint }}</p>
                <p v-if="!extra[d.key].length" class="text-slate-500">{{ d.empty }}</p>
                <div v-for="l in extra[d.key]" :key="l.id" class="flex flex-wrap items-center gap-2 py-1.5 border-t border-slate-100 dark:border-slate-700">
                    <span class="text-xs text-slate-400">{{ l.level }}. kademe</span>
                    <Link :href="route('production-lot.show', l.id)" class="font-semibold text-sky-600">{{ l.lot_number }}</Link>
                    <span>{{ l.title }}</span>
                    <span class="text-xs text-slate-500">{{ option(extra.types, l.lot_type)?.label }}</span>
                    <span class="px-2 py-0.5 rounded-full text-xs" :class="tone[option(extra.statuses, l.status)?.color]">{{ option(extra.statuses, l.status)?.label }}</span>
                    <span v-if="l.supplier" class="text-slate-500">{{ l.supplier }}<template v-if="l.supplier_lot"> ({{ l.supplier_lot }})</template></span>
                </div>
            </section>
        </div>

        <section :class="card">
            <h2 class="font-semibold">Sevkiyatlar</h2>
            <p class="text-xs text-slate-500 mb-2">Bu lot ve bu lotun girdiği bütün lotlar; geri çağırmada ulaşılacak müşteriler. <template v-if="extra.remaining !== null">Lotta kalan: {{ qty(extra.remaining, record.unit) }}</template></p>
            <p v-if="!extra.shipments.length" class="text-slate-500">Sevkiyat yok.</p>
            <div v-else class="overflow-x-auto">
                <table class="w-full">
                    <thead class="text-slate-500 text-left"><tr><th class="py-1">Müşteri</th><th>Lot</th><th>Miktar</th><th>Tarih</th><th>İrsaliye / referans</th><th></th></tr></thead>
                    <tbody>
                    <tr v-for="s in extra.shipments" :key="s.id" class="border-t border-slate-100 dark:border-slate-700">
                        <td class="py-1.5">{{ s.customer }}</td>
                        <td><Link :href="route('production-lot.show', s.lot_id)" class="text-sky-600">{{ s.lot_number }}</Link></td>
                        <td>{{ qty(s.quantity, s.unit) }}</td><td>{{ format.date(s.shipped_at) }}</td><td>{{ s.reference }}</td>
                        <td class="text-right"><button v-if="extra.canEdit && s.own" type="button" class="text-rose-600" @click="remove('removeshipment', s.id)">Sil</button></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <form v-if="extra.canEdit" class="flex flex-wrap items-center gap-2 mt-3" @submit.prevent="addShipment">
                <select v-model="shipmentForm.customer_id" :class="input" aria-label="Müşteri" class="w-56">
                    <option value="">Müşteri seçin</option>
                    <option v-for="c in extra.customers" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
                <input v-model="shipmentForm.quantity" :class="input" type="number" step="any" min="0" placeholder="Miktar" aria-label="Sevk miktarı" class="w-28"/>
                <input v-model="shipmentForm.shipped_at" :class="input" type="date" aria-label="Sevk tarihi"/>
                <input v-model="shipmentForm.reference" :class="input" placeholder="İrsaliye no" aria-label="İrsaliye no"/>
                <simple-button color="blue" size="sm" :loading="shipmentForm.processing" @click.prevent="addShipment">Ekle</simple-button>
                <span v-if="shipmentForm.hasErrors" class="text-rose-600">{{ Object.values(shipmentForm.errors)[0] }}</span>
            </form>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <section v-if="extra.problems" :class="card">
                <h2 class="font-semibold">Uygunsuzluklar</h2>
                <p class="text-xs text-slate-500 mb-2">Bu lot ve bağlı lotlar, son 50 kayıt</p>
                <p v-if="!extra.problems.length" class="text-slate-500">Kayıt yok.</p>
                <div v-for="p in extra.problems" :key="p.id" class="py-1.5 border-t border-slate-100 dark:border-slate-700">
                    <Link :href="route('problem.show', p.id)" class="text-sky-600 font-semibold">{{ p.code }}</Link> {{ p.title }} <span class="text-slate-500">({{ p.lot_number }})</span>
                </div>
            </section>
            <section v-if="extra.measurements" :class="card">
                <h2 class="font-semibold">Ölçümler</h2>
                <p class="text-xs text-slate-500 mb-2">Bu lot ve bağlı lotlar, son 50 kayıt</p>
                <p v-if="!extra.measurements.length" class="text-slate-500">Kayıt yok.</p>
                <div v-for="m in extra.measurements" :key="m.id" class="py-1.5 border-t border-slate-100 dark:border-slate-700">
                    <Link :href="route('quality-measurement.show', m.id)" class="text-sky-600 font-semibold">{{ m.form }}</Link> {{ m.status_label }}, {{ format.dateTime(m.measured_at) }} <span class="text-slate-500">({{ m.lot_number }})</span>
                </div>
            </section>
        </div>
    </div>
</template>

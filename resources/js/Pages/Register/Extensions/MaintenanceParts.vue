<script setup>
import {useForm, router} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Spare parts used on a maintenance record; stock is deducted when the record is marked done */
const props = defineProps({register: Object, record: Object, extra: Object})

const url = (action) => route(`${props.register.key}.action`, {id: props.record.id, action})
const form = useForm({spare_part_id: '', quantity: null})
const add = () => form.post(url('addpart'), {preserveScroll: true, onSuccess: () => form.reset()})
const remove = (id) => {
    if (confirm('Bu parça satırı silinsin mi?')) router.post(url('removepart'), {id}, {preserveScroll: true})
}

const money = (v) => v === null || v === undefined ? '-' : Number(v).toLocaleString('tr-TR', {style: 'currency', currency: 'TRY', maximumFractionDigits: 2})
const input = 'h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-3">Kullanılan Parçalar</h2>
        <p v-if="!extra.parts.length" class="text-slate-500 text-sm mb-3">Parça kullanılmadı.</p>
        <div v-else class="overflow-x-auto mb-3">
            <table class="w-full text-sm">
                <thead class="text-xs text-slate-500 border-b border-slate-200 dark:border-slate-700">
                <tr class="text-left"><th class="py-2 pr-2">Kod</th><th class="pr-2">Parça</th><th class="pr-2 text-right">Miktar</th><th class="pr-2 text-right">Birim Fiyat</th><th class="pr-2 text-right">Tutar</th><th></th></tr>
                </thead>
                <tbody>
                <tr v-for="p in extra.parts" :key="p.id" class="border-b border-slate-100 dark:border-slate-700/50">
                    <td class="py-2 pr-2 text-slate-500">{{ p.code }}</td>
                    <td class="pr-2">{{ p.name }}</td>
                    <td class="pr-2 text-right">{{ p.quantity }} {{ p.unit }}</td>
                    <td class="pr-2 text-right">{{ money(p.unit_cost) }}</td>
                    <td class="pr-2 text-right font-medium">{{ money(p.total_cost) }}</td>
                    <td class="text-right"><button v-if="extra.canEdit" type="button" class="text-rose-600 text-xs" @click="remove(p.id)">Sil</button></td>
                </tr>
                </tbody>
            </table>
        </div>
        <p class="text-sm font-medium mb-3">Toplam maliyet (işçilik + parça): {{ money(extra.totalCost) }}</p>

        <form v-if="extra.canEdit" class="flex flex-wrap items-end gap-2" @submit.prevent="add">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Parça</label>
                <select v-model="form.spare_part_id" :class="input" class="w-64">
                    <option value="">Parça seçin</option>
                    <option v-for="sp in extra.spareParts" :key="sp.id" :value="sp.id">{{ sp.code }} — {{ sp.name }} (stok: {{ sp.stock_quantity }} {{ sp.unit }})</option>
                </select>
            </div>
            <div><label class="block text-xs text-slate-500 mb-1">Miktar</label><input v-model="form.quantity" :class="input" type="number" step="any" min="0" class="w-24"/></div>
            <simple-button color="blue" size="sm" :loading="form.processing" @click.prevent="add">
                <font-awesome-icon icon="plus" class="mr-1"/>Ekle
            </simple-button>
            <span v-if="form.hasErrors" class="text-rose-600 text-xs">{{ Object.values(form.errors)[0] }}</span>
        </form>
    </section>
</template>

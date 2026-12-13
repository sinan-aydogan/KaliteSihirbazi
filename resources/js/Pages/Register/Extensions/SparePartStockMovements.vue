<script setup>
import {ref} from "vue"
import {useForm} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"

/* Purchase-receipt ("in") and maintenance-usage ("out") ledger of a spare part's stock */
const props = defineProps({register: Object, record: Object, extra: Object})

const url = route(`${props.register.key}.action`, {id: props.record.id, action: 'stockin'})
const form = useForm({quantity: null, unit_cost: null, moved_at: '', note: ''})
const open = ref(false)

const show = () => { form.reset(); open.value = true }
const submit = () => form.post(url, {preserveScroll: true, onSuccess: () => { open.value = false }})

const money = (v) => v === null || v === undefined ? '-' : Number(v).toLocaleString('tr-TR', {style: 'currency', currency: 'TRY', maximumFractionDigits: 2})
const qty = (v) => v === null || v === undefined ? '-' : Number(v).toLocaleString('tr-TR', {maximumFractionDigits: 3})
const date = (v) => v ? new Date(v).toLocaleString('tr-TR') : '-'
const input = 'w-full h-9 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-700 dark:text-slate-200">Stok Hareketleri</h2>
            <simple-button v-if="extra.canEdit" color="green" size="sm" @click="show">
                <font-awesome-icon icon="plus" class="mr-1"/>Stok Girişi Ekle
            </simple-button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
            <div class="rounded-lg bg-slate-50 dark:bg-slate-900/40 p-3">
                <p class="text-xs text-slate-500">Ortalama birim maliyet</p>
                <p class="font-semibold text-slate-700 dark:text-slate-200">{{ money(extra.usageSummary.average_unit_cost) }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 dark:bg-slate-900/40 p-3">
                <p class="text-xs text-slate-500">Toplam stok maliyeti</p>
                <p class="font-semibold text-slate-700 dark:text-slate-200">{{ money(extra.usageSummary.total_stock_value) }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 dark:bg-slate-900/40 p-3">
                <p class="text-xs text-slate-500">Son 30 gün kullanım</p>
                <p class="font-semibold text-slate-700 dark:text-slate-200">{{ qty(extra.usageSummary.usage_last_30_days) }} {{ record.unit }}</p>
            </div>
            <div class="rounded-lg bg-slate-50 dark:bg-slate-900/40 p-3">
                <p class="text-xs text-slate-500">Son 12 ay kullanım</p>
                <p class="font-semibold text-slate-700 dark:text-slate-200">{{ qty(extra.usageSummary.usage_last_12_months) }} {{ record.unit }}</p>
            </div>
        </div>

        <div v-if="extra.usageSummary.reorder_suggested" class="rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-3 mb-4 text-sm text-amber-800 dark:text-amber-300">
            <font-awesome-icon icon="triangle-exclamation" class="mr-1"/>
            Ortalama aylık kullanım ({{ qty(extra.usageSummary.avg_monthly_usage) }} {{ record.unit }}/ay) ile mevcut stok yaklaşık
            <b>{{ qty(extra.usageSummary.months_of_stock_left) }} ay</b> yetecek gibi görünüyor — alım yapmayı değerlendirin.
        </div>

        <p v-if="!extra.movements.length" class="text-slate-500 text-sm">Henüz stok hareketi yok.</p>
        <div v-else class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-slate-500 border-b border-slate-200 dark:border-slate-700">
                <tr class="text-left">
                    <th class="py-2 pr-2">Tarih</th><th class="pr-2">Tür</th><th class="pr-2 text-right">Miktar</th>
                    <th class="pr-2 text-right">Birim Fiyat</th><th class="pr-2 text-right">Tutar</th>
                    <th class="pr-2 text-right">Bakiye</th><th class="pr-2">Kaynak</th><th class="pr-2">Not</th><th>Kullanıcı</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="m in extra.movements" :key="m.id" class="border-b border-slate-100 dark:border-slate-700/50">
                    <td class="py-2 pr-2 text-slate-500 whitespace-nowrap">{{ date(m.moved_at) }}</td>
                    <td class="pr-2">
                        <span :class="m.type === 'in' ? 'text-emerald-600' : 'text-rose-600'">{{ m.type === 'in' ? 'Giriş' : 'Çıkış' }}</span>
                    </td>
                    <td class="pr-2 text-right">{{ m.quantity }}</td>
                    <td class="pr-2 text-right">{{ money(m.unit_cost) }}</td>
                    <td class="pr-2 text-right font-medium">{{ money(m.total_cost) }}</td>
                    <td class="pr-2 text-right">{{ m.balance_after }}</td>
                    <td class="pr-2 text-slate-500">{{ m.source ?? '-' }}</td>
                    <td class="pr-2 text-slate-500">{{ m.note ?? '-' }}</td>
                    <td class="text-slate-500">{{ m.moved_by ?? '-' }}</td>
                </tr>
                </tbody>
            </table>
        </div>

        <modal v-model="open" header="Stok Girişi Ekle" closeable close-button>
            <form class="space-y-3 p-4" @submit.prevent="submit">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Miktar</label>
                    <input v-model="form.quantity" :class="input" type="number" step="any" min="0"/>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Birim fiyat (TL)</label>
                    <input v-model="form.unit_cost" :class="input" type="number" step="any" min="0"/>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Tarih</label>
                    <input v-model="form.moved_at" :class="input" type="datetime-local"/>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Not</label>
                    <input v-model="form.note" :class="input" type="text" maxlength="500"/>
                </div>
                <span v-if="form.hasErrors" class="block text-rose-600 text-xs">{{ Object.values(form.errors)[0] }}</span>
                <div class="flex justify-end gap-2 pt-2">
                    <simple-button type="button" color="neutral" size="sm" @click="open = false">Vazgeç</simple-button>
                    <simple-button type="submit" color="green" size="sm" :loading="form.processing">Kaydet</simple-button>
                </div>
            </form>
        </modal>
    </section>
</template>

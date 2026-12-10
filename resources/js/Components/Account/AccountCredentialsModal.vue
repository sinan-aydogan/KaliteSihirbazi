<script setup>
import {computed, ref, watch} from "vue"
import {usePage} from "@inertiajs/vue3"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Sign-in details of newly opened accounts or reset passwords. The server
   flashes them once; they are not stored anywhere in plain text. */
const page = usePage()
const credentials = computed(() => page.props.flash?.accountCredentials ?? [])
const show = ref(false)
watch(credentials, (list) => { if (list?.length) show.value = true }, {immediate: true})

const loginUrl = computed(() => window.location.origin + '/login')

const esc = (v) => String(v ?? '').replace(/[&<>"']/g, ch => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[ch]))

const printSlips = () => {
    const rows = credentials.value.map(c => `
        <div class="slip">
            <div class="app">${esc(page.props.app?.name ?? '')}</div>
            <div class="name">${esc(c.employee)}</div>
            <table>
                <tr><th>Adres</th><td>${esc(loginUrl.value)}</td></tr>
                <tr><th>Kullanıcı adı</th><td>${esc(c.login)}</td></tr>
                <tr><th>Geçici parola</th><td class="pw">${esc(c.password)}</td></tr>
            </table>
            <div class="note">İlk girişte kendi parolanızı belirlemeniz istenecek. Parolanızı kimseyle paylaşmayın.</div>
        </div>`).join('')
    const w = window.open('', '_blank')
    w.document.write(`<html><head><title>Giriş bilgileri</title><style>
        body{font-family:Arial,sans-serif;margin:10mm}
        .slip{border:1px dashed #64748b;padding:5mm;margin-bottom:5mm;break-inside:avoid}
        .app{font-size:9pt;color:#64748b}.name{font-weight:700;font-size:12pt;margin:2mm 0}
        th{text-align:left;font-weight:400;color:#475569;padding:1mm 4mm 1mm 0}td{font-weight:600}
        .pw{font-family:monospace;font-size:13pt}.note{font-size:8.5pt;color:#64748b;margin-top:2mm}
        </style></head><body>${rows}</body></html>`)
    w.document.close()
    w.focus()
    w.print()
}
</script>

<template>
    <teleport to="body">
        <Modal v-model="show" header="Giriş Bilgileri" closeable close-button>
            <div class="space-y-3">
                <div class="rounded bg-amber-50 dark:bg-amber-900/30 text-amber-800 dark:text-amber-200 text-sm p-3">
                    Geçici parolalar yalnızca şimdi gösteriliyor. Kişilere iletin ya da fişleri yazdırın.
                    İlk girişte herkes kendi parolasını belirleyecek.
                </div>
                <table class="w-full text-sm">
                    <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-200 dark:border-slate-700">
                        <th class="py-1">Çalışan</th>
                        <th class="py-1">Kullanıcı adı</th>
                        <th class="py-1">Geçici parola</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="(c, i) in credentials" :key="i" class="border-b border-slate-100 dark:border-slate-800">
                        <td class="py-1">{{ c.employee }}</td>
                        <td class="py-1">{{ c.login }}</td>
                        <td class="py-1 font-mono font-semibold">{{ c.password }}</td>
                    </tr>
                    </tbody>
                </table>
                <p v-if="!credentials.length" class="text-sm text-slate-500">Açılabilecek hesap bulunamadı.</p>
            </div>
            <template #footer>
                <simple-button v-if="credentials.length" color="blue" @click="printSlips">
                    <font-awesome-icon icon="print" class="mr-2"/>Fişleri Yazdır
                </simple-button>
            </template>
        </Modal>
    </teleport>
</template>

<script setup>
import {computed, ref} from "vue"
import {useForm, router} from "@inertiajs/vue3";
import SettingLayout from "@/Layouts/SettingLayout.vue";
import Menu from "./menu";

import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"

/*
 * Rule sets that decide what happens to a document version once the AI review agent has scored it. Two modes:
 * "suggest" only shows the score to the reviewer; "auto_approve" lets the system approve it when EVERY condition holds.
 * Whatever is not clearly fine goes to the people, exactly as without AI.
 */
const props = defineProps({
    rules: {type: Array, default: () => []},
    criteriaSets: {type: Array, default: () => []},
    documentTypes: {type: Array, default: () => []},
    switches: {type: Object, required: true},
    stats: {type: Object, required: true},
})
const {links} = Menu()

const info = {
    mode: "Yalnızca öneri: puan, inceleyen kişiye gösterilir; onayı insan verir.\n\nOtomatik onay: aşağıdaki koşulların hepsi sağlanırsa sistem dokümanı kendisi onaylayıp yayınlar. Biri bile sağlanmazsa doküman normal incelemeye gider. İlk haftalarda 'yalnızca öneri' ile başlayıp puanların sizin kararlarınızla uyuşup uyuşmadığına bakmanızı öneririz.",
    min: "Toplam puan bu değerin altındaysa otomatik onay verilmez. Kriter setinin 'geçme puanı'ndan yüksek tutmanız önerilir (örn. geçme 80, otomatik onay 90): sınırdaki dokümanları insan görsün.",
    ret: "Boş bırakılırsa düşük puanlı doküman yine insanlara gider. Doluysa toplam puan bu değerin altına düşen sürüm, sistem tarafından gerekçesiyle yazara iade edilir (reddedilir). Yalnızca açık ve düşük puanlarda kullanın.",
    critical: "Yapay zekanın bildirdiği kritik bulgu (güvenlik/yasal aykırılık, çelişki, eksik zorunlu içerik, metne gizlenmiş talimat) sayısı bundan fazlaysa otomatik onay verilmez. 0 önerilir.",
    mandatory: "Açıksa, kriter setindeki zorunlu kriterlerden biri kendi alt sınırının altındaysa otomatik onay verilmez.",
    revisions: "Açıksa ilk sürümler her zaman insan onayına gider; yalnızca daha önce onaylı bir sürümü olan dokümanların revizyonları otomatik onaylanabilir. Önerilen: açık.",
    change: "Önceki onaylı sürüme göre değişen paragraf oranı (%). Bundan büyük değişiklikler insana gider; küçük düzeltmeleri otomatikleştirmek için 10-20 gibi bir değer verin. Boşsa sınır yok.",
    history: "Dokümanın bu kadar sürümünün daha önce bir insan tarafından onaylanmış olması gerekir; sistemin güven kazanması için kullanılır. 0: şart yok.",
    priority: "Aynı doküman tipi için birden çok kural seti varsa yüksek öncelikli olan uygulanır. Tipe özel kural, her zaman tüm tipler için tanımlı kuraldan önce gelir.",
}

const typeOptions = computed(() => [{id: 0, name: 'Tüm doküman tipleri'}, ...props.documentTypes])
const modeOptions = [{id: 'suggest', name: 'Yalnızca öneri (puanı göster)'}, {id: 'auto_approve', name: 'Otomatik onay'}]
const modeLabel = (mode) => mode === 'auto_approve' ? 'Otomatik onay' : 'Yalnızca öneri'

const showModal = ref(false)
const editingId = ref(null)
const defaults = () => ({
    name: '', description: '', document_type_id: 0, document_criteria_set_id: props.criteriaSets[0]?.id ?? null,
    mode: 'suggest', min_score: 90, return_below: null, max_critical_findings: 0, require_mandatory: true, only_revisions: true,
    max_change_percent: null, min_human_approvals: 0, priority: 0, is_active: true,
})
const form = useForm(defaults())

const openCreate = () => {
    editingId.value = null
    form.defaults(defaults()).reset()
    form.clearErrors()
    showModal.value = true
}
const openEdit = (rule) => {
    editingId.value = rule.id
    form.clearErrors()
    Object.assign(form, defaults(), {...rule, document_type_id: rule.document_type_id ?? 0})
    showModal.value = true
}
const submit = () => {
    form.transform((data) => ({
        ...data,
        document_type_id: data.document_type_id || null,
        return_below: data.return_below === '' ? null : data.return_below,
        max_change_percent: data.max_change_percent === '' ? null : data.max_change_percent,
    }))
    const options = {preserveScroll: true, onSuccess: () => showModal.value = false}
    editingId.value ? form.put(route('document-approval-rule.update', editingId.value), options) : form.post(route('document-approval-rule.store'), options)
}
const remove = (rule) => {
    if (confirm(`"${rule.name}" kural seti silinsin mi?`)) router.delete(route('document-approval-rule.destroy', rule.id), {preserveScroll: true})
}

const setSwitch = (key, value) => {
    const warning = key === 'auto_approval' && value
        ? 'Otomatik onay AÇILIYOR: kural setlerinde "Otomatik onay" modunda olanlar, koşulları sağlayan dokümanları insan onayı olmadan yayınlayacak. Devam edilsin mi?'
        : null
    if (warning && !confirm(warning)) return
    router.post(route('document-approval-rule.switches'), {[key]: value}, {preserveScroll: true})
}

const errorOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []
const inputClass = "w-full h-10 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"
</script>

<template>
    <SettingLayout title="Otomatik Onay Kuralları" sub-title="Puanlanan doküman revizyonlarına ne olacağını belirleyin" :links="links">
        <template #actionArea>
            <simple-button type="route" :link="route('document.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/><span>Geri</span>
            </simple-button>
            <simple-button color="green" :disabled="!criteriaSets.length" @click="openCreate">
                <font-awesome-icon icon="plus" class="mr-2"/><span>Yeni Kural Seti</span>
            </simple-button>
        </template>

        <!--Switches: the emergency stop-->
        <div class="rounded-lg border p-4 dark:border-slate-600 dark:bg-slate-700"
             :class="switches.auto_approval ? 'border-amber-300 bg-amber-50' : 'bg-white'">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="font-semibold">
                        Otomatik onay: <span :class="switches.auto_approval ? 'text-amber-700' : 'text-slate-500'">{{ switches.auto_approval ? 'AÇIK' : 'KAPALI' }}</span>
                        <FieldInfoButton title="Otomatik onay anahtarı (acil durdurma)" text="Kapalıyken hiçbir doküman sistem tarafından onaylanmaz veya iade edilmez; yapay zeka yalnızca puan üretir ve karar her zaman insanlardadır. Bir sorun fark ederseniz buradan tek tıkla durdurabilirsiniz; daha önce otomatik onaylananlar dokümanın ekranından tek tek geri alınabilir.&#10;&#10;Yeni kurulumlarda kapalı gelir."/>
                    </p>
                    <p class="text-xs text-slate-500">Acil durdurma anahtarı. Kapalıyken tüm revizyonlar insan incelemesine gider.</p>
                </div>
                <simple-button :color="switches.auto_approval ? 'red' : 'green'" @click="setSwitch('auto_approval', !switches.auto_approval)">
                    <span>{{ switches.auto_approval ? 'Otomatik onayı durdur' : 'Otomatik onayı aç' }}</span>
                </simple-button>
            </div>
            <div class="mt-3 flex flex-wrap items-center justify-between gap-4 border-t pt-3 dark:border-slate-600">
                <div>
                    <p class="font-semibold">
                        Yapay zeka puanlaması: <span :class="switches.scoring ? 'text-emerald-700' : 'text-slate-500'">{{ switches.scoring ? 'AÇIK' : 'KAPALI' }}</span>
                    </p>
                    <p class="text-xs text-slate-500">Onaya gönderilen revizyonlar puanlanır ve puan kartı inceleyenlere gösterilir.</p>
                </div>
                <simple-button color="neutral" @click="setSwitch('scoring', !switches.scoring)"><span>{{ switches.scoring ? 'Puanlamayı kapat' : 'Puanlamayı aç' }}</span></simple-button>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                Bugün otomatik onaylanan: <strong>{{ stats.auto_approved_today }}</strong><template v-if="stats.daily_limit"> / günlük sınır {{ stats.daily_limit }}</template>
                · Toplam otomatik onay: <strong>{{ stats.auto_approved_total }}</strong>
                · Otomatik iade: <strong>{{ stats.auto_returned_total }}</strong>
                · Geri alınan: <strong>{{ stats.revoked_total }}</strong>
            </p>
        </div>

        <div class="mt-4 rounded-lg border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900 dark:border-sky-800 dark:bg-sky-900/20 dark:text-sky-100">
            <p class="font-semibold">Güvenlik çerçevesi</p>
            <ul class="mt-1 list-disc space-y-1 pl-5">
                <li>Yapay zeka yalnızca <strong>puan verir</strong>; onay kararını bu sayfadaki kurallar verir ve her koşulun sonucu dokümanın ekranında gösterilir.</li>
                <li>Doküman onaylarında <strong>elektronik imza zorunluysa</strong>, ya da doküman tipinde <strong>onaylayıcı yetkisi</strong> tanımlı kimse yoksa sistem onay vermez.</li>
                <li>Uzun olduğu için tamamı okunamayan, mevcut bir dokümanın neredeyse kopyası olan veya puanlaması tamamlanamayan revizyon her zaman insana gider.</li>
                <li>Sistemin onayladığı revizyon "Yapay Zeka Onay Ajanı" olarak işaretlenir; tipin onaylayıcıları bunu gerekçe yazarak geri alıp önceki revizyonu yürürlüğe döndürebilir.</li>
            </ul>
        </div>

        <div v-if="!criteriaSets.length" class="mt-6 rounded-lg border border-dashed p-8 text-center text-sm text-slate-500">
            Kural seti tanımlamak için önce <a :href="route('document-criteria.index')" class="text-sky-600 underline">Kalite Kriterleri</a> sayfasında bir kriter seti oluşturun.
        </div>
        <div v-else-if="!rules.length" class="mt-6 rounded-lg border border-dashed p-8 text-center text-sm text-slate-500">
            Henüz kural seti yok. Kural seti olmayan doküman tiplerinde revizyonlar puanlanır ama her zaman insan tarafından onaylanır.
        </div>

        <div v-for="rule in rules" :key="rule.id" class="mt-4 rounded-lg border bg-white p-5 dark:border-slate-600 dark:bg-slate-700">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold">
                        {{ rule.name }}
                        <span class="ml-2 rounded px-2 py-0.5 text-xs" :class="rule.mode === 'auto_approve' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600'">{{ modeLabel(rule.mode) }}</span>
                        <span v-if="!rule.is_active" class="ml-1 rounded bg-slate-200 px-2 py-0.5 text-xs text-slate-600">Pasif</span>
                    </h3>
                    <p class="text-xs text-slate-500">
                        {{ rule.document_type ? `${rule.document_type.code} — ${rule.document_type.name}` : 'Tüm doküman tipleri' }}
                        · Kriter seti: {{ rule.criteria_set?.name }} · Öncelik {{ rule.priority }}
                    </p>
                    <p v-if="rule.description" class="mt-1 text-sm text-slate-600 dark:text-slate-300" v-text="rule.description"/>
                </div>
                <div class="flex gap-2">
                    <simple-button color="blue" @click="openEdit(rule)"><span>Düzenle</span></simple-button>
                    <simple-button color="red" @click="remove(rule)"><span>Sil</span></simple-button>
                </div>
            </div>
            <ul class="mt-3 grid gap-x-6 gap-y-1 text-sm sm:grid-cols-2">
                <li>Toplam puan en az <strong>{{ rule.min_score }}</strong></li>
                <li>Kritik bulgu en çok <strong>{{ rule.max_critical_findings }}</strong></li>
                <li v-if="rule.require_mandatory">Zorunlu kriterler alt sınırın üzerinde olmalı</li>
                <li v-if="rule.only_revisions">Yalnızca revizyonlar (ilk sürüm insana gider)</li>
                <li v-if="rule.max_change_percent">Değişiklik en çok %{{ rule.max_change_percent }}</li>
                <li v-if="rule.min_human_approvals">En az {{ rule.min_human_approvals }} insan onaylı sürüm geçmişi</li>
                <li v-if="rule.return_below">Puan {{ rule.return_below }} altındaysa yazara iade</li>
            </ul>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="editingId ? 'Kural Setini Düzenle' : 'Yeni Kural Seti'" sub-header="Hangi koşullarda ne olacağını belirleyin" closeable close-button size="xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-8" labelFor="name" label="Kural seti adı" :errors="errorOf('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-4" label="Durum">
                            <label class="flex h-10 items-center gap-2 text-sm"><input type="checkbox" v-model="form.is_active" class="rounded"/> Aktif</label>
                        </input-group>
                        <input-group class="col-span-6" label="Doküman tipi" :errors="errorOf('document_type_id')">
                            <select-input v-model="form.document_type_id" :options="typeOptions" optionLabel="name"/>
                        </input-group>
                        <input-group class="col-span-6" label="Kalite kriter seti" :errors="errorOf('document_criteria_set_id')">
                            <select-input v-model="form.document_criteria_set_id" :options="criteriaSets" optionLabel="name"/>
                        </input-group>
                        <input-group class="col-span-12" :errors="errorOf('mode')">
                            <template #label><span>Çalışma modu</span><FieldInfoButton title="Çalışma modu" :text="info.mode"/></template>
                            <select-input v-model="form.mode" :options="modeOptions" optionLabel="name"/>
                        </input-group>

                        <input-group class="col-span-4" :errors="errorOf('min_score')">
                            <template #label><span>Otomatik onay için en az puan</span><FieldInfoButton title="En az puan" :text="info.min"/></template>
                            <input v-model.number="form.min_score" type="number" min="1" max="100" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('return_below')">
                            <template #label><span>İade sınırı (isteğe bağlı)</span><FieldInfoButton title="İade sınırı" :text="info.ret"/></template>
                            <input v-model.number="form.return_below" type="number" min="1" max="99" placeholder="boş = iade yok" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('max_critical_findings')">
                            <template #label><span>En çok kritik bulgu</span><FieldInfoButton title="Kritik bulgu" :text="info.critical"/></template>
                            <input v-model.number="form.max_critical_findings" type="number" min="0" max="20" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('max_change_percent')">
                            <template #label><span>En çok değişiklik oranı % (isteğe bağlı)</span><FieldInfoButton title="Değişiklik oranı" :text="info.change"/></template>
                            <input v-model.number="form.max_change_percent" type="number" min="1" max="100" placeholder="boş = sınır yok" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('min_human_approvals')">
                            <template #label><span>İnsan onay geçmişi (en az)</span><FieldInfoButton title="İnsan onay geçmişi" :text="info.history"/></template>
                            <input v-model.number="form.min_human_approvals" type="number" min="0" max="100" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-4" :errors="errorOf('priority')">
                            <template #label><span>Öncelik</span><FieldInfoButton title="Öncelik" :text="info.priority"/></template>
                            <input v-model.number="form.priority" type="number" min="0" max="1000" :class="inputClass"/>
                        </input-group>
                        <div class="col-span-6 flex items-center gap-2 text-sm">
                            <label class="flex items-center gap-2"><input type="checkbox" v-model="form.require_mandatory" class="rounded"/> Zorunlu kriterler alt sınırı geçmeli</label>
                            <FieldInfoButton title="Zorunlu kriterler" :text="info.mandatory"/>
                        </div>
                        <div class="col-span-6 flex items-center gap-2 text-sm">
                            <label class="flex items-center gap-2"><input type="checkbox" v-model="form.only_revisions" class="rounded"/> Yalnızca revizyonlar (ilk sürüm insana)</label>
                            <FieldInfoButton title="Yalnızca revizyonlar" :text="info.revisions"/>
                        </div>
                        <input-group class="col-span-12" label="Açıklama" :errors="errorOf('description')">
                            <textarea v-model="form.description" rows="2" class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="editingId ? 'Güncelle' : 'Oluştur'" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </SettingLayout>
</template>

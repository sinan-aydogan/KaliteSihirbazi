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
 * Quality criteria sets: what the AI review agent judges a document on. The agent only says how well each
 * criterion is met (0-100); the total, the pass/fail and every decision after that are computed by the system.
 */
const props = defineProps({
    sets: {type: Array, default: () => []},
    documentTypes: {type: Array, default: () => []},
    maxCriteria: {type: Number, default: 12},
    templates: {type: Array, default: () => []},
})

const {links} = Menu()

const info = {
    pass: "Toplam puanın (0-100) bu değere ulaşması gerekir. Örnek: 80 verirseniz ağırlıklı ortalaması 80'in altında kalan doküman 'geçmedi' sayılır.\n\nNe kadar yüksek olursa o kadar titiz olunur; ilk denemelerde 70-80 ile başlayıp sonuçlara göre ayarlayın.",
    criteria: (max) => `• Tek bir şeye bakın: 'Amaç ve kapsam açık mı?' iyi bir kriterdir, 'Doküman iyi mi?' değildir.\n• Açıklamaya yapay zekanın neyi arayacağını yazın: örnek ifadeler, hangi durumda düşük puan verileceği.\n• Ağırlık (1-10) kriterin toplam puandaki payıdır; önemli kriterlere yüksek verin.\n• Dokümanın kesinlikle sağlaması gereken şeyleri 'zorunlu' yapın; zorunlu her kriter kendi alt sınırını geçmeden doküman geçemez.\n• En fazla ${max} kriter tanımlanabilir; az ve net kriter, çok ve bulanık kriterden daha güvenilir sonuç verir.`,
}
const typeOptions = computed(() => [{id: 0, name: 'Tüm doküman tipleri'}, ...props.documentTypes])

const emptyCriterion = () => ({id: null, name: '', description: '', weight: 5, is_mandatory: false, min_score: 60})

const showModal = ref(false)
const editingId = ref(null)
const form = useForm({
    name: '',
    description: '',
    document_type_id: 0,
    pass_score: 80,
    is_active: true,
    criteria: [emptyCriterion()],
})

const openCreate = () => {
    editingId.value = null
    form.reset()
    form.clearErrors()
    form.criteria = [emptyCriterion()]
    showModal.value = true
}

const openEdit = (set) => {
    editingId.value = set.id
    form.clearErrors()
    form.name = set.name
    form.description = set.description ?? ''
    form.document_type_id = set.document_type_id ?? 0
    form.pass_score = set.pass_score
    form.is_active = set.is_active
    form.criteria = set.criteria.map((c) => ({...c, description: c.description ?? ''}))
    showModal.value = true
}

const addCriterion = () => {
    if (form.criteria.length < props.maxCriteria) form.criteria.push(emptyCriterion())
}
const removeCriterion = (index) => form.criteria.splice(index, 1)
const move = (index, by) => {
    const target = index + by
    if (target < 0 || target >= form.criteria.length) return
    const [item] = form.criteria.splice(index, 1)
    form.criteria.splice(target, 0, item)
}

const submit = () => {
    const options = {preserveScroll: true, onSuccess: () => showModal.value = false}
    form.transform((data) => ({...data, document_type_id: data.document_type_id || null}))
    editingId.value
        ? form.put(route('document-criteria.update', editingId.value), options)
        : form.post(route('document-criteria.store'), options)
}

const remove = (set) => {
    if (confirm(`"${set.name}" kriter seti silinsin mi?`)) router.delete(route('document-criteria.destroy', set.id), {preserveScroll: true})
}
const addTemplate = (key) => router.post(route('document-criteria.template', key), {}, {preserveScroll: true})

const errorOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []
const inputClass = "w-full h-10 rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm"
</script>

<template>
    <SettingLayout title="Doküman Kalite Kriterleri" sub-title="Yapay zeka inceleme ajanının dokümanları hangi ölçütlere göre puanlayacağını tanımlayın" :links="links">
        <template #actionArea>
            <simple-button type="route" :link="route('document.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span>Geri</span>
            </simple-button>
            <simple-button v-for="template in templates" :key="template.key" color="blue" @click="addTemplate(template.key)">
                <font-awesome-icon icon="wand-magic-sparkles" class="mr-2"/>
                <span v-text="template.name"/>
            </simple-button>
            <simple-button color="green" @click="openCreate">
                <font-awesome-icon icon="plus" class="mr-2"/>
                <span>Yeni Kriter Seti</span>
            </simple-button>
        </template>

        <div class="rounded-lg border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900 dark:border-sky-800 dark:bg-sky-900/20 dark:text-sky-100">
            <p class="font-semibold">Kriter seti nasıl çalışır?</p>
            <ul class="mt-1 list-disc space-y-1 pl-5">
                <li>Her kriter için yapay zeka 0-100 arası puan verir. <strong>Toplam puan</strong>, kriter puanlarının ağırlıklı ortalamasıdır; hesabı yapay zeka değil sistem yapar.</li>
                <li><strong>Zorunlu</strong> bir kriter kendi alt sınırının altında kalırsa toplam puan ne olursa olsun doküman "geçmedi" sayılır.</li>
                <li>Bir doküman tipine bağlı set yalnızca o tipte kullanılır; tip seçilmezse set tüm tipler için geçerlidir. Kriterleri değiştirmek setin sürümünü artırır; eski puan kartları kendi sürümünün kriterlerini saklar.</li>
                <li>Puanlama yalnızca <em>öneridir</em>. Dokümanın otomatik onaylanıp onaylanmayacağını "Otomatik Onay Kuralları" belirler.</li>
            </ul>
        </div>

        <div v-if="!sets.length" class="mt-6 rounded-lg border border-dashed p-8 text-center text-sm text-slate-500">
            Henüz kriter seti yok. Yukarıdaki örnek setle başlayabilir veya sıfırdan oluşturabilirsiniz.
        </div>

        <div v-for="set in sets" :key="set.id" class="mt-6 rounded-lg border bg-white p-5 dark:border-slate-600 dark:bg-slate-700">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold">
                        {{ set.name }}
                        <span v-if="!set.is_active" class="ml-2 rounded bg-slate-200 px-2 py-0.5 text-xs text-slate-600">Pasif</span>
                    </h3>
                    <p class="text-xs text-slate-500">
                        {{ set.document_type ? `${set.document_type.code} — ${set.document_type.name}` : 'Tüm doküman tipleri' }}
                        · Geçme puanı {{ set.pass_score }} · Sürüm {{ set.version }}
                    </p>
                    <p v-if="set.description" class="mt-1 text-sm text-slate-600 dark:text-slate-300" v-text="set.description"/>
                </div>
                <div class="flex gap-2">
                    <simple-button color="blue" @click="openEdit(set)"><span>Düzenle</span></simple-button>
                    <simple-button color="red" @click="remove(set)"><span>Sil</span></simple-button>
                </div>
            </div>
            <table class="mt-4 w-full text-sm">
                <thead>
                <tr class="border-b text-left text-xs uppercase text-slate-500 dark:border-slate-600">
                    <th class="py-2 pr-3">Kriter</th>
                    <th class="w-20 py-2 pr-3">Ağırlık</th>
                    <th class="w-40 py-2">Zorunlu</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="criterion in set.criteria" :key="criterion.id" class="border-b last:border-0 dark:border-slate-600">
                    <td class="py-2 pr-3">
                        <p class="font-medium" v-text="criterion.name"/>
                        <p v-if="criterion.description" class="text-xs text-slate-500" v-text="criterion.description"/>
                    </td>
                    <td class="py-2 pr-3" v-text="criterion.weight"/>
                    <td class="py-2">{{ criterion.is_mandatory ? `Evet (en az ${criterion.min_score})` : '—' }}</td>
                </tr>
                </tbody>
            </table>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="editingId ? 'Kriter Setini Düzenle' : 'Yeni Kriter Seti'" sub-header="Kriterler yapay zekaya 'neye bakacağını' söyler" closeable close-button size="xl">
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-8" labelFor="name" label="Set adı" :errors="errorOf('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="pass_score" :errors="errorOf('pass_score')">
                            <template #label>
                                <span>Geçme puanı</span>
                                <FieldInfoButton title="Geçme puanı" :text="info.pass"/>
                            </template>
                            <input id="pass_score" v-model.number="form.pass_score" type="number" min="1" max="100" :class="inputClass"/>
                        </input-group>
                        <input-group class="col-span-8" labelFor="document_type_id" label="Doküman tipi" :errors="errorOf('document_type_id')">
                            <select-input v-model="form.document_type_id" :options="typeOptions" optionLabel="name"/>
                        </input-group>
                        <input-group class="col-span-4" label="Durum">
                            <label class="flex h-10 items-center gap-2 text-sm"><input type="checkbox" v-model="form.is_active" class="rounded"/> Aktif</label>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" label="Açıklama" :errors="errorOf('description')">
                            <textarea id="description" v-model="form.description" rows="2" class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
                        </input-group>
                    </FormSection>

                    <div class="mt-2 space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="flex items-center gap-1 font-semibold">
                                Kriterler ({{ form.criteria.length }}/{{ maxCriteria }})
                                <FieldInfoButton title="İyi bir kriter nasıl yazılır?" :text="info.criteria(maxCriteria)"/>
                            </h4>
                            <simple-button color="green" :disabled="form.criteria.length >= maxCriteria" @click="addCriterion">
                                <font-awesome-icon icon="plus" class="mr-2"/><span>Kriter Ekle</span>
                            </simple-button>
                        </div>
                        <p v-if="form.errors.criteria" class="text-sm text-red-600" v-text="form.errors.criteria"/>

                        <div v-for="(criterion, index) in form.criteria" :key="index" class="rounded-lg border p-3 dark:border-slate-600">
                            <div class="grid grid-cols-12 gap-3">
                                <input-group class="col-span-12 md:col-span-6" label="Kriter adı" :errors="errorOf(`criteria.${index}.name`)">
                                    <text-input v-model="criterion.name"/>
                                </input-group>
                                <input-group class="col-span-6 md:col-span-2" label="Ağırlık (1-10)" :errors="errorOf(`criteria.${index}.weight`)">
                                    <input v-model.number="criterion.weight" type="number" min="1" max="10" :class="inputClass"/>
                                </input-group>
                                <input-group class="col-span-6 md:col-span-4" label="Zorunlu" :errors="errorOf(`criteria.${index}.min_score`)">
                                    <div class="flex h-10 items-center gap-2 text-sm">
                                        <input type="checkbox" v-model="criterion.is_mandatory" class="rounded"/>
                                        <span>en az</span>
                                        <input v-model.number="criterion.min_score" type="number" min="0" max="100" :disabled="!criterion.is_mandatory"
                                               class="h-8 w-20 rounded-lg border-slate-300 text-sm disabled:opacity-40 dark:bg-slate-900/30 dark:border-slate-600"/>
                                    </div>
                                </input-group>
                                <input-group class="col-span-12" label="Yapay zekaya açıklama (neye bakılacak?)" :errors="errorOf(`criteria.${index}.description`)">
                                    <textarea v-model="criterion.description" rows="2" class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
                                </input-group>
                            </div>
                            <div class="mt-2 flex justify-end gap-3 text-xs">
                                <button type="button" class="text-slate-500 hover:text-slate-800" @click="move(index, -1)">↑ Yukarı</button>
                                <button type="button" class="text-slate-500 hover:text-slate-800" @click="move(index, 1)">↓ Aşağı</button>
                                <button type="button" class="text-red-600 hover:underline" :disabled="form.criteria.length <= 1" @click="removeCriterion(index)">Kaldır</button>
                            </div>
                        </div>
                    </div>
                </Form>
                <template #footer>
                    <SimpleButton :label="editingId ? 'Güncelle' : 'Oluştur'" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </SettingLayout>
</template>

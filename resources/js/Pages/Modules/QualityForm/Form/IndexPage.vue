<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue";
import {router, useForm} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import HelpButton from "@/Components/Help/HelpButton.vue";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";

const {t, tm} = Translates();
const format = useFormat();

const props = defineProps({
    tableData: {type: Object, default: () => ({data: []})},
    documents: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
})

const documentOptions = computed(() => props.documents.map(d => ({id: d.id, label: `${d.code} - ${d.name}`})))
const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))

const headers = [
    {id: 'code', label: tm('term.code')},
    {id: 'name', label: tm('term.name')},
    {id: 'document', label: tm('term.document'), value: (row) => row.document ? row.document.code : '-'},
    {id: 'current_version', label: tm('term.currentVersion')},
    {id: 'quality_points_count', label: tm('term.points')},
    {id: 'measurements_count', label: tm('term.measurementsCount')},
    {id: 'is_active', label: tm('term.status')},
]

const showModal = ref(false)
const form = useForm({code: '', name: '', description: '', document_id: null, department_id: null})
const rules = ref({
    code: {required: helpers.withMessage(t('message.validation.required'), required)},
    name: {required: helpers.withMessage(t('message.validation.required'), required)},
    document_id: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const v$ = useVuelidate(rules, form)

const openCreate = () => {
    form.reset()
    form.clearErrors()
    v$.value.$reset()
    showModal.value = true
}

const submit = async () => {
    if (!await v$.value.$validate()) return
    form.post(route('quality-form.store'), {onSuccess: () => showModal.value = false})
}

const errorsFor = (key) => [...(v$.value[key]?.$errors ?? []), ...(form.errors[key] ? [{$message: form.errors[key]}] : [])]
</script>

<template>
    <app-layout :title="tm('title.forms')" :sub-title="tm('title.formsSub')">
        <template #actionArea>
            <help-button :title="tm('title.forms')" :subtitle="tm('title.formsSub')">
                <p>Her kalite formu, doküman yönetimindeki bir <strong>dokümana</strong> bağlıdır (ör. "Alçı Hattı Kontrol Formu" ya da ilgili kontrol talimatı). Form yalnızca bu dokümanın <strong>onaylı</strong> bir revizyonu varken yayınlanabilir ve yayınlanan her sürüm hangi doküman revizyonuyla yayınlandığını kaydeder.</p>
                <p>Form her zaman bir <strong>taslak sürüm</strong> üzerinde düzenlenir. Yayınlanan sürüm değiştirilemez; değişiklik için yeni sürüm açılır. Geçmiş ölçümler hangi sürümle girildiyse o sürüme bağlı kalır.</p>
                <p>Yayınlanan formlar <strong>Kalite Noktaları</strong> ekranından istasyonlara dağıtılır.</p>
            </help-button>
        </template>

        <Table :data="tableData" :headers="headers"
               :custom-actions="[{action: (row) => router.visit(route('quality-form.show', row.id)), color: 'blue', icon: 'eye', label: tm('action.open')}]">
            <template #name="{props: row}">
                <div class="flex flex-col">
                    <span class="font-medium" v-text="row.name"/>
                    <span v-if="row.department" class="text-xs text-slate-400" v-text="row.department.name"/>
                </div>
            </template>
            <template #current_version="{props: row}">
                <div class="flex items-center gap-2">
                    <span v-if="row.current_version" class="font-semibold" v-text="`v${row.current_version.version}`"/>
                    <span v-else class="text-slate-400" v-text="tm('term.noVersion')"/>
                    <span v-if="row.has_draft" class="rounded bg-amber-100 text-amber-700 px-1.5 text-xs" v-text="tm('term.draftOpen')"/>
                </div>
            </template>
            <template #is_active="{props: row}">
                <span :class="row.is_active ? 'text-emerald-600' : 'text-slate-400'" v-text="row.is_active ? tm('term.active') : tm('term.passive')"/>
            </template>
            <template #actionArea>
                <simple-button color="green" @click="openCreate">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="tm('action.newForm')"/>
                </simple-button>
            </template>
        </Table>

        <teleport to="body">
            <Modal v-model="showModal" :header="tm('title.formCreate')" :sub-header="tm('title.formCreateSub')" closeable close-button max-width="2xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-4" labelFor="code" :label="tm('term.code')" :errors="errorsFor('code')">
                            <text-input v-model="form.code" placeholder="KF-01"/>
                        </input-group>
                        <input-group class="col-span-8" labelFor="name" :label="tm('term.name')" :errors="errorsFor('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="document_id" :label="tm('term.document')" :errors="errorsFor('document_id')">
                            <select-input v-model="form.document_id" :options="documentOptions" searchable/>
                            <p class="text-xs text-slate-400 mt-1" v-text="tm('term.documentHint')"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="department_id" :label="tm('term.department')">
                            <select-input v-model="form.department_id" :options="departmentOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" :label="tm('term.description')">
                            <text-area-input v-model="form.description"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.create')" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

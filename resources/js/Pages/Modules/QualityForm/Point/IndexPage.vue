<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue";
import {router, useForm} from "@inertiajs/vue3";
import axios from "axios";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue";
import SwitchInput from "@/Components/Form/SwitchInput.vue";
import HelpButton from "@/Components/Help/HelpButton.vue";
import Translates from "../translates";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";

const {t, tm} = Translates();

const props = defineProps({
    tableData: {type: Object, default: () => ({data: []})},
    departments: {type: Array, default: () => []},
    forms: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
})

const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))
const formOptions = computed(() => props.forms.map(f => ({
    id: f.id,
    label: `${f.code} - ${f.name}${f.current_version_id ? '' : ` (${tm('term.noVersion')})`}`,
})))
const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))

const headers = [
    {id: 'code', label: tm('term.code')},
    {id: 'name', label: tm('term.name')},
    {id: 'department', label: tm('term.department'), value: (row) => row.department?.name ?? '-'},
    {id: 'forms', label: tm('term.forms')},
    {id: 'users_count', label: tm('term.operators')},
    {id: 'measurements_count', label: tm('term.measurementsCount')},
    {id: 'is_active', label: tm('term.status')},
]

const showModal = ref(false)
const formType = ref('create')
const form = useForm({
    id: null, code: '', name: '', description: '', department_id: null, is_active: true,
    form_ids: [], user_ids: [], history_user_ids: [],
})
const rules = ref({
    code: {required: helpers.withMessage(t('message.validation.required'), required)},
    name: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const v$ = useVuelidate(rules, form)
const errorsFor = (key) => [...(v$.value[key]?.$errors ?? []), ...(form.errors[key] ? [{$message: form.errors[key]}] : [])]

const openCreate = () => {
    form.reset()
    form.clearErrors()
    v$.value.$reset()
    formType.value = 'create'
    showModal.value = true
}

const openEdit = async (row) => {
    const {data} = await axios.get(route('quality-point.edit', row.id))
    form.clearErrors()
    v$.value.$reset()
    Object.assign(form, {...data, description: data.description ?? ''})
    formType.value = 'update'
    showModal.value = true
}

const submit = async () => {
    if (!await v$.value.$validate()) return
    const options = {onSuccess: () => showModal.value = false}
    formType.value === 'create'
        ? form.post(route('quality-point.store'), options)
        : form.put(route('quality-point.update', form.id), options)
}

const handleDelete = (row) => router.delete(route('quality-point.destroy', row.id), {preserveState: true})
</script>

<template>
    <app-layout :title="tm('title.points')" :sub-title="tm('title.pointsSub')">
        <template #actionArea>
            <help-button :title="tm('title.points')" :subtitle="tm('title.pointsSub')">
                <p>Kalite noktası, üretim hattında ölçümün yapıldığı istasyondur (ör. "Alçı Hattı Çıkış").</p>
                <p>Buraya <strong>dağıttığınız yayındaki formlar</strong>, noktaya atanan <strong>operatörlerin</strong> kalite noktası ekranında görünür. Operatörler <code>/terminal</code> adresinden giriş yapıp yalnızca ölçüm girer.</p>
                <p>"Geçmiş kayıtları görebilenler" bu noktadaki eski ölçümleri listeleyebilir. Kural bildirimlerindeki "departman yöneticisi", noktanın departmanının yöneticisidir.</p>
            </help-button>
            <simple-button type="route" :link="route('terminal.index')" color="neutral">
                <font-awesome-icon icon="tablet-screen-button" class="mr-2"/>
                <span v-text="tm('action.terminal')"/>
            </simple-button>
        </template>

        <Table :data="tableData" :headers="headers" edit-action delete-action
               :delete-action-visible="(row) => row.measurements_count === 0"
               @edit="openEdit" @delete="handleDelete">
            <template #forms="{props: row}">
                <div class="flex flex-wrap gap-1">
                    <span v-for="f in row.forms" :key="f.id" class="rounded bg-sky-100 text-sky-700 px-2 py-0.5 text-xs" v-text="f.code"/>
                    <span v-if="!row.forms.length" class="text-slate-400">-</span>
                </div>
            </template>
            <template #is_active="{props: row}">
                <span :class="row.is_active ? 'text-emerald-600' : 'text-slate-400'" v-text="row.is_active ? tm('term.active') : tm('term.passive')"/>
            </template>
            <template #actionArea>
                <simple-button color="green" @click="openCreate">
                    <font-awesome-icon icon="plus" class="mr-2"/>
                    <span v-text="tm('action.newPoint')"/>
                </simple-button>
            </template>
        </Table>

        <teleport to="body">
            <Modal v-model="showModal" :header="tm('title.point')" closeable close-button>
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-4" labelFor="code" :label="tm('term.code')" :errors="errorsFor('code')">
                            <text-input v-model="form.code" placeholder="KN-01"/>
                        </input-group>
                        <input-group class="col-span-8" labelFor="name" :label="tm('term.name')" :errors="errorsFor('name')">
                            <text-input v-model="form.name"/>
                        </input-group>
                        <input-group class="col-span-8" labelFor="department_id" :label="tm('term.department')">
                            <select-input v-model="form.department_id" :options="departmentOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="is_active" :label="tm('term.active')">
                            <switch-input v-model="form.is_active"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="form_ids" :label="tm('term.forms')">
                            <multi-select-input v-model="form.form_ids" :options="formOptions" searchable/>
                            <p class="text-xs text-slate-400 mt-1" v-text="tm('term.formsHint')"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="user_ids" :label="tm('term.operators')">
                            <multi-select-input v-model="form.user_ids" :options="userOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="history_user_ids" :label="tm('term.historyUsers')">
                            <multi-select-input v-model="form.history_user_ids" :options="userOptions" searchable/>
                            <p class="text-xs text-slate-400 mt-1" v-text="tm('term.historyUsersHint')"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="description" :label="tm('term.description')">
                            <text-area-input v-model="form.description"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(`action.${formType === 'create' ? 'create' : 'update'}`)" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

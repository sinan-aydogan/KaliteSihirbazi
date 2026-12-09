<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue";
import {useForm, router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Table from "@/Components/Table/Table.vue";
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import SwitchInput from "@/Components/Form/SwitchInput.vue";
import TextListInput from "@/Components/Form/TextListInput.vue";
import PriorityBadge from "./PriorityBadge.vue";
import AudiencePicker from "./AudiencePicker.vue";
import Translates from "./translates";
import {useFormat} from "@/Stores/useFormat.js";
import {helpers, required} from "@vuelidate/validators";
import {useVuelidate} from "@vuelidate/core";

const {t, tm} = Translates();
const format = useFormat();

const props = defineProps({
    tableData: {type: Object, default: () => ({data: []})},
    audience: {type: Object, default: () => ({all: false, users: [], departments: [], lists: [], sms: false})},
})

const priorityOptions = ['normal', 'high', 'urgent'].map(p => ({id: p, label: tm(`term.priorities.${p}`)}))
const hasAudience = computed(() => props.audience.all || props.audience.departments.length > 0)

const headers = [
    {id: 'title', label: tm('term.title')},
    {id: 'priority', label: tm('term.priority')},
    {id: 'recipients_count', label: tm('term.recipients')},
    {id: 'read_count', label: tm('term.readRate')},
    {id: 'acknowledged_count', label: tm('term.acknowledged')},
    {id: 'dispatch_status', label: tm('dispatch.title')},
    {id: 'created_at', label: tm('term.sentAt'), value: (row) => format.dateTime(row.created_at)},
]

const dispatchClasses = {
    queued: 'bg-slate-100 text-slate-600',
    processing: 'bg-sky-100 text-sky-700',
    completed: 'bg-emerald-100 text-emerald-700',
    partial: 'bg-amber-100 text-amber-700',
    failed: 'bg-rose-100 text-rose-700',
}

const emptyAudience = () => ({
    mode: props.audience.all ? 'all' : 'custom',
    department_ids: [],
    user_ids: [],
    exclude_department_ids: [],
    exclude_user_ids: [],
    list_id: null,
})

const showModal = ref(false)
const form = useForm({
    title: '',
    body: '',
    priority: 'normal',
    audience: emptyAudience(),
    requires_acknowledgement: false,
    response_options: [],
    response_deadline: null,
    send_mail: false,
    send_sms: false,
})

const rules = ref({
    title: {required: helpers.withMessage(t('message.validation.required'), required)},
})
const v$ = useVuelidate(rules, form)

const openCompose = () => {
    form.reset()
    form.audience = emptyAudience()
    form.clearErrors()
    v$.value.$reset()
    showModal.value = true
}

const submit = async () => {
    if (!await v$.value.$validate()) return

    form.post(route('notification.sent.store'), {
        onSuccess: () => showModal.value = false,
    })
}
</script>

<template>
    <app-layout :title="tm('title.sent')" :sub-title="tm('title.sentSub')">
        <div v-if="!hasAudience" class="mb-4 rounded-lg bg-amber-50 text-amber-700 p-4 text-sm" v-text="tm('term.noTeam')"/>

        <Table :data="tableData" :headers="headers"
               :custom-actions="[{
                   action: (row) => router.visit(route('notification.sent.show', row.id)),
                   color: 'blue',
                   icon: 'eye',
                   label: tm('action.open'),
               }]">
            <template #priority="{props: row}">
                <priority-badge :priority="row.priority" :label="tm(`term.priorities.${row.priority}`)"/>
            </template>
            <template #read_count="{props: row}">
                <span v-text="`${row.read_count} / ${row.recipients_count}`"/>
            </template>
            <template #dispatch_status="{props: row}">
                <span class="px-2 py-0.5 rounded text-xs" :class="dispatchClasses[row.dispatch_status]"
                      v-text="tm(`dispatch.statuses.${row.dispatch_status}`)"/>
            </template>
            <template #acknowledged_count="{props: row}">
                <span v-if="row.requires_acknowledgement" v-text="`${row.acknowledged_count} / ${row.recipients_count}`"/>
                <span v-else class="text-slate-400">-</span>
            </template>
            <template #actionArea>
                <simple-button v-if="hasAudience" color="green" @click="openCompose">
                    <font-awesome-icon icon="paper-plane" class="mr-2"/>
                    <span v-text="tm('action.newNotification')"/>
                </simple-button>
            </template>
        </Table>

        <teleport to="body">
            <Modal v-model="showModal" :header="tm('title.compose')" :sub-header="tm('title.composeSub')"
                   closeable close-button max-width="4xl">
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-8" labelFor="title" :label="tm('term.title')"
                                     :errors="[...v$.title.$errors, ...(form.errors.title ? [{$message: form.errors.title}] : [])]">
                            <text-input v-model="form.title"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="priority" :label="tm('term.priority')">
                            <select-input v-model="form.priority" :options="priorityOptions"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="body" :label="tm('term.body')">
                            <text-area-input v-model="form.body"/>
                        </input-group>

                        <audience-picker v-model="form.audience" :audience="audience"
                                         :error="form.errors.audience || form.errors['audience.list_id'] || null"/>

                        <input-group class="col-span-12" labelFor="response_options" :label="tm('term.responseOptions')"
                                     :errors="form.errors.response_key ? [{$message: form.errors.response_key}] : []">
                            <text-list-input v-model="form.response_options"/>
                            <p class="text-xs text-slate-400 mt-1" v-text="tm('term.responseOptionsHint')"/>
                        </input-group>
                        <input-group v-if="form.response_options.length" class="col-span-6" labelFor="response_deadline" :label="tm('term.deadline')"
                                     :errors="form.errors.response_deadline ? [{$message: form.errors.response_deadline}] : []">
                            <text-input v-model="form.response_deadline" input-type="datetime-local"/>
                        </input-group>

                        <input-group v-if="!form.response_options.length" class="col-span-6" labelFor="requires_acknowledgement" :label="tm('term.requiresAck')">
                            <switch-input v-model="form.requires_acknowledgement"/>
                        </input-group>
                        <input-group class="col-span-3" labelFor="send_mail" :label="tm('term.sendMail')">
                            <switch-input v-model="form.send_mail"/>
                        </input-group>
                        <input-group class="col-span-3" labelFor="send_sms" :label="tm('term.sendSms')">
                            <switch-input v-if="audience.sms" v-model="form.send_sms"/>
                            <p v-else class="text-xs text-slate-400 mt-1" v-text="tm('term.smsOff')"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="tm('action.send')" color="green" @click="submit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

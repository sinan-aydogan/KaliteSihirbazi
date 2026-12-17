<script setup>
import {computed, ref, watch} from "vue";
import {useForm} from "@inertiajs/vue3";
import Modal from "@/Components/Modal/Modal.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Form from "@/Components/Form/Form.vue";
import InterviewPlanFields from "./InterviewPlanFields.vue";
import Translates from "../translates";

/** "Adayı Görüşmeye Çağır": step 1 pick the invitation method (cards), step 2 the interview details. */
const {t} = Translates();

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    application: {type: Object, required: true},
    invitationMethods: {type: Array, default: () => []},
    interviewTypes: {type: Array, default: () => []},
    employees: {type: Array, default: () => []},
})
const emit = defineEmits(['update:modelValue'])
const open = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})

const icons = {phone: 'phone', email: 'envelope', sms: 'comment-sms', whatsapp: 'comment'}
const step = ref(1)
const form = useForm({
    invitation_method_id: null, interview_type_id: null, scheduled_at: '', location: '', notes: '', interviewer_ids: [],
})
const method = computed(() => props.invitationMethods.find(m => m.id === form.invitation_method_id))

watch(open, (isOpen) => {
    if (!isOpen) return
    step.value = 1
    form.reset()
    form.clearErrors()
})

const choose = (m) => {
    form.invitation_method_id = m.id
    step.value = 2
}

const submit = () => form
    .transform((data) => ({...data, scheduled_at: data.scheduled_at ? data.scheduled_at.replace('T', ' ') : null}))
    .post(route('job-application.invite', props.application.id), {
        preserveScroll: true,
        onSuccess: () => { open.value = false },
        onError: (errors) => { if (errors.invitation_method_id) step.value = 1 },
    })
</script>

<template>
    <teleport to="body">
        <Modal v-model="open" :header="t('invite.title')" :sub-header="`${application.full_name} · ${application.position_applied}`" size="2xl" closeable close-button>
            <Form full-size>
                <!-- Step 1 -->
                <div v-if="step === 1">
                    <p class="mb-3 text-sm font-semibold text-slate-600 dark:text-slate-300" v-text="t('invite.step1')"/>
                    <div class="grid grid-cols-2 gap-3">
                        <button v-for="m in invitationMethods" :key="m.id" type="button"
                                class="flex flex-col items-center gap-2 rounded-xl border-2 p-5 text-center transition hover:border-sky-500 hover:bg-sky-50 dark:hover:bg-slate-600"
                                :class="form.invitation_method_id === m.id ? 'border-sky-600 bg-sky-50 dark:border-sky-400 dark:bg-slate-600' : 'border-slate-200 dark:border-slate-500 dark:bg-slate-700/60'"
                                @click="choose(m)">
                            <font-awesome-icon :icon="icons[m.key] ?? 'address-card'" class="text-2xl text-sky-600 dark:text-sky-400"/>
                            <span class="font-semibold text-slate-800 dark:text-slate-50" v-text="m.name"/>
                            <span class="text-xs text-slate-600 dark:text-slate-300" v-text="m.channel ? t('invite.sendNote') : t('invite.recordNote')"/>
                        </button>
                    </div>
                    <p v-if="form.errors.invitation_method_id" class="mt-2 text-sm text-rose-600" v-text="form.errors.invitation_method_id"/>
                </div>

                <!-- Step 2 -->
                <div v-else>
                    <p class="mb-3 text-sm font-semibold text-slate-600 dark:text-slate-300">
                        {{ t('invite.step2') }}
                        <span class="ml-2 rounded bg-sky-100 px-2 py-0.5 text-xs text-sky-800" v-text="method?.name"/>
                    </p>
                    <interview-plan-fields :model="form" :errors="form.errors" :interview-types="interviewTypes" :employees="employees"/>
                </div>
            </Form>
            <template #footer>
                <SimpleButton v-if="step === 2" :label="t('action.back')" color="neutral" @click="step = 1"/>
                <SimpleButton v-if="step === 2" :label="t('action.send')" color="green" :loading="form.processing" @click="submit"/>
            </template>
        </Modal>
    </teleport>
</template>

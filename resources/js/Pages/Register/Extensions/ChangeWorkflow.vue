<script setup>
import {computed, ref} from "vue"
import {useForm} from "@inertiajs/vue3"
import Modal from "@/Components/Modal/Modal.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* Steps of a change request and the actions open to the current user */
const props = defineProps({register: Object, record: Object, extra: Object})

const STEPS = ['requested', 'analysis', 'awaiting_approval', 'approved', 'verifying', 'closed']
const label = (id) => props.extra.statuses?.find(s => s.id === id)?.label ?? id
const current = computed(() => STEPS.indexOf(props.record.status))
const stopped = computed(() => ['rejected', 'cancelled'].includes(props.record.status))
const can = (action) => props.extra.allowedActions?.includes(action)

const dialog = ref(null)
const form = useForm({decision: 'approved', decision_note: '', implemented_at: new Date().toISOString().slice(0, 10), verification_note: ''})
const run = (action) => form.transform(data => ({
    decide: {decision: data.decision, decision_note: data.decision_note},
    implemented: {implemented_at: data.implemented_at},
    verify: {verification_note: data.verification_note},
}[action] ?? {})).post(route(`${props.register.key}.action`, {id: props.record.id, action}), {
    preserveScroll: true,
    onSuccess: () => dialog.value = null,
})
const errorsOf = (key) => form.errors[key] ? [{$message: form.errors[key]}] : []
const open = (name, decision = null) => {
    form.clearErrors()
    if (decision) form.decision = decision
    dialog.value = name
}
</script>

<template>
    <section class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-4">Değişiklik Akışı</h2>
        <ol class="flex flex-wrap items-center gap-2 text-xs mb-4">
            <li v-for="(step, i) in STEPS" :key="step" class="flex items-center gap-2">
                <span class="px-2 py-1 rounded-full border"
                      :class="stopped ? 'border-slate-200 text-slate-400' : i < current ? 'bg-emerald-100 border-emerald-200 text-emerald-700' : i === current ? 'bg-sky-600 border-sky-600 text-white' : 'border-slate-200 text-slate-400'">
                    {{ i + 1 }}. {{ label(step) }}
                </span>
                <font-awesome-icon v-if="i < STEPS.length - 1" icon="chevron-right" class="text-slate-300"/>
            </li>
            <li v-if="stopped" class="px-2 py-1 rounded-full bg-rose-100 text-rose-700">{{ label(record.status) }}</li>
        </ol>

        <div class="flex flex-wrap gap-2">
            <simple-button v-if="can('submit')" color="orange" @click="run('submit')" :loading="form.processing">
                <font-awesome-icon icon="paper-plane" class="mr-2"/>Onaya Gönder
            </simple-button>
            <simple-button v-if="can('decide')" color="green" @click="open('decide', 'approved')">
                <font-awesome-icon icon="check" class="mr-2"/>Onayla
            </simple-button>
            <simple-button v-if="can('decide')" color="red" @click="open('decide', 'rejected')">
                <font-awesome-icon icon="xmark" class="mr-2"/>Reddet
            </simple-button>
            <simple-button v-if="can('implemented')" color="blue" @click="open('implemented')">
                <font-awesome-icon icon="screwdriver-wrench" class="mr-2"/>Uygulandı
            </simple-button>
            <simple-button v-if="can('verify')" color="green" @click="open('verify')">
                <font-awesome-icon icon="clipboard-check" class="mr-2"/>Doğrula ve Kapat
            </simple-button>
            <simple-button v-if="can('cancel')" color="neutral" @click="confirm('Talep iptal edilsin mi?') && run('cancel')">
                <font-awesome-icon icon="ban" class="mr-2"/>İptal Et
            </simple-button>
            <p v-if="!extra.allowedActions?.length" class="text-sm text-slate-500">Bu aşamada sizin için bekleyen bir adım yok.</p>
        </div>

        <teleport to="body">
            <Modal :model-value="dialog !== null" @update:model-value="v => !v && (dialog = null)" closeable close-button max-width="2xl"
                   :header="{decide: form.decision === 'approved' ? 'Değişikliği Onayla' : 'Değişikliği Reddet', implemented: 'Uygulandı', verify: 'Doğrula ve Kapat'}[dialog] ?? ''">
                <input-group v-if="dialog === 'decide'" label-for="decision_note" :label="form.decision === 'rejected' ? 'Red gerekçesi *' : 'Not / şartlar'" :errors="errorsOf('decision_note')">
                    <text-area-input v-model="form.decision_note"/>
                </input-group>
                <input-group v-if="dialog === 'implemented'" label-for="implemented_at" label="Uygulandığı tarih *" :errors="errorsOf('implemented_at')">
                    <text-input input-type="date" v-model="form.implemented_at"/>
                </input-group>
                <input-group v-if="dialog === 'verify'" label-for="verification_note" label="Değişiklik istenen sonucu verdi mi? Nasıl doğrulandı? *" :errors="errorsOf('verification_note')">
                    <text-area-input v-model="form.verification_note"/>
                </input-group>
                <template #footer>
                    <simple-button :color="dialog === 'decide' && form.decision === 'rejected' ? 'red' : 'green'" :loading="form.processing" @click="run(dialog)">Kaydet</simple-button>
                </template>
            </Modal>
        </teleport>
    </section>
</template>

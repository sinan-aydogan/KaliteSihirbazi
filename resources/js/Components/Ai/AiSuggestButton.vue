<script setup>
/**
 * "AI'dan öneri al" button: reusable across any module's ShowPage. Always opens a
 * modal first (never calls the AI straight from the click) so the user can add an
 * instruction and pick which of the page's own form fields the suggestion targets.
 * Usage: <ai-suggest-button route-name="capa.ai-suggestion" :route-params="capa.id"
 *          :fields="[{key: 'root_cause', label: t('term.rootCause')}]" @apply="..."/>
 */
import {ref} from "vue"
import axios from "axios"
import {useI18n} from "vue-i18n"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"

const {t} = useI18n()

const props = defineProps({
    routeName: {type: String, required: true},
    routeParams: {type: [Object, Array, Number, String], default: () => ({})},
    // Form fields on the host page the suggestion can be applied to: [{key, label}]
    fields: {type: Array, default: () => []},
})

const emit = defineEmits(['apply'])

const show = ref(false)
const loading = ref(false)
const error = ref(null)
const instructionNote = ref('')
const selectedFields = ref({})
const responseText = ref(null)
const suggestionId = ref(null)
const feedbackSent = ref(null)

const open = () => {
    show.value = true
    responseText.value = null
    suggestionId.value = null
    feedbackSent.value = null
    error.value = null
    instructionNote.value = ''
    selectedFields.value = {}
}

const requestSuggestion = async () => {
    loading.value = true
    error.value = null

    try {
        const targetFields = props.fields.filter(field => selectedFields.value[field.key]).map(field => field.key)
        const {data} = await axios.post(route(props.routeName, props.routeParams), {
            instruction_note: instructionNote.value || null,
            target_fields: targetFields,
        })
        responseText.value = data.response_text
        suggestionId.value = data.id
    } catch (e) {
        error.value = e.response?.data?.message ?? t('ai.suggestionError')
    } finally {
        loading.value = false
    }
}

const applyTo = (fieldKey) => {
    emit('apply', {field: fieldKey, text: responseText.value})
}

const sendFeedback = async (feedback) => {
    if (!suggestionId.value) return
    feedbackSent.value = feedback
    await axios.patch(route('ai-agent-suggestion.feedback', suggestionId.value), {feedback})
}
</script>

<template>
    <simple-button color="purple" @click="open">
        <font-awesome-icon icon="wand-magic-sparkles" class="mr-2"/>
        <span v-text="t('ai.suggestButton')"/>
    </simple-button>

    <teleport to="body">
        <Modal v-model="show" :header="t('ai.suggestModalTitle')" closeable close-button>
            <div class="space-y-4">
                <div>
                    <label class="text-sm text-slate-500 block mb-1" v-text="t('ai.instructionNote')"/>
                    <text-area-input v-model="instructionNote" rows="3" :placeholder="t('ai.instructionNotePlaceholder')"/>
                </div>

                <div v-if="fields.length">
                    <label class="text-sm text-slate-500 block mb-1" v-text="t('ai.targetFields')"/>
                    <div class="flex flex-wrap gap-4">
                        <label v-for="field in fields" :key="field.key" class="flex items-center gap-2 text-sm">
                            <switch-input v-model="selectedFields[field.key]"/>
                            <span v-text="field.label"/>
                        </label>
                    </div>
                </div>

                <simple-button color="green" @click="requestSuggestion" :loading="loading">
                    <span v-text="t('ai.getSuggestion')"/>
                </simple-button>

                <p v-if="error" class="text-sm text-rose-600" v-text="error"/>

                <div v-if="responseText" class="border-t border-slate-100 dark:border-slate-700 pt-4">
                    <p class="whitespace-pre-line text-sm" v-text="responseText"/>

                    <div v-if="fields.some(f => selectedFields[f.key])" class="flex flex-wrap gap-2 mt-3">
                        <simple-button
                            v-for="field in fields.filter(f => selectedFields[f.key])"
                            :key="field.key"
                            color="blue"
                            @click="applyTo(field.key)"
                        >
                            <span v-text="`${t('ai.applyTo')}: ${field.label}`"/>
                        </simple-button>
                    </div>

                    <div class="flex items-center gap-3 mt-3 text-sm text-slate-400">
                        <span v-text="t('ai.wasThisUseful')"/>
                        <font-awesome-icon
                            icon="thumbs-up"
                            class="cursor-pointer hover:text-emerald-600"
                            :class="{'text-emerald-600': feedbackSent === 'useful'}"
                            @click="sendFeedback('useful')"
                        />
                        <font-awesome-icon
                            icon="thumbs-down"
                            class="cursor-pointer hover:text-rose-600"
                            :class="{'text-rose-600': feedbackSent === 'not_useful'}"
                            @click="sendFeedback('not_useful')"
                        />
                    </div>
                </div>
            </div>
        </Modal>
    </teleport>
</template>

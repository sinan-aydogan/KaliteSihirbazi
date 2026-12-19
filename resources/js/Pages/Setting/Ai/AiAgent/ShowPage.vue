<script setup>
import {ref, computed} from "vue"
import {useForm, router} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import AppLayout from "@/Layouts/AppLayout.vue"
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue"

/*Components*/
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"

const {t} = useI18n()

const props = defineProps({
    aiAgent: {type: Object, required: true},
    aiProviders: {type: Array, default: () => []},
})

const activeTab = ref('memory')
const tabs = computed(() => ([
    {id: 'memory', label: t('aiAgent.memory'), items: props.aiAgent.memories ?? []},
    {id: 'knowledge', label: t('aiAgent.knowledge'), items: props.aiAgent.knowledgeBase ?? []},
]))
const activeItems = computed(() => tabs.value.find(tab => tab.id === activeTab.value)?.items ?? [])

/*Memory / knowledge entry form*/
const showModal = ref(false)
const formType = ref('create')
const form = useForm({
    id: null,
    type: 'memory',
    title: '',
    content: '',
    sort_order: 0,
    is_active: true,
})

const openCreate = () => {
    form.reset()
    form.type = activeTab.value
    formType.value = 'create'
    showModal.value = true
}

const openEdit = (item) => {
    form.id = item.id
    form.type = item.type
    form.title = item.title
    form.content = item.content
    form.sort_order = item.sort_order
    form.is_active = item.is_active
    formType.value = 'update'
    showModal.value = true
}

const handleSubmit = () => {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            form.reset()
            showModal.value = false
        }
    }

    if (formType.value === 'create') {
        form.post(route('ai-agent-context.store', props.aiAgent.id), options)
    } else {
        form.put(route('ai-agent-context.update', form.id), options)
    }
}

const handleDelete = (id) => {
    router.delete(route('ai-agent-context.destroy', id), {preserveScroll: true})
}

const feedbackLabel = {
    useful: '👍',
    not_useful: '👎',
}
</script>

<template>
    <app-layout :title="aiAgent.name">
        <template #actionArea>
            <audit-trail-button model="ai-agent" :id="aiAgent.id"/>
            <simple-button type="route" :link="route('ai-agent.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('aiAgent.goBack')"/>
            </simple-button>
        </template>

        <div class="grid grid-cols-12 gap-4">
            <!--Summary card-->
            <div class="col-span-12 bg-white dark:bg-slate-800 rounded-lg p-4 shadow-sm">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <h2 class="text-lg font-semibold" v-text="aiAgent.name"/>
                    <span class="text-xs px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700" v-text="aiAgent.code"/>
                    <span v-if="aiAgent.is_default" class="text-xs px-2 py-0.5 rounded bg-emerald-100 text-emerald-700" v-text="t('aiAgent.isDefault')"/>
                    <span v-if="aiAgent.is_protected" class="text-xs px-2 py-0.5 rounded bg-amber-100 text-amber-700" v-text="t('aiAgent.protected')"/>
                    <span v-if="!aiAgent.is_active" class="text-xs px-2 py-0.5 rounded bg-rose-100 text-rose-700" v-text="t('aiAgent.isActive')"/>
                </div>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-3" v-text="aiAgent.description"/>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.provider')"/>
                        <div v-text="aiAgent.provider?.name ?? '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.model')"/>
                        <div v-text="aiAgent.model || '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.moduleKey')"/>
                        <div v-text="aiAgent.module_key || '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.temperature')"/>
                        <div v-text="aiAgent.temperature ?? '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.topP')"/>
                        <div v-text="aiAgent.top_p ?? '-'"/>
                    </div>
                    <div>
                        <div class="text-slate-400" v-text="t('aiAgent.maxTokens')"/>
                        <div v-text="aiAgent.max_tokens ?? '-'"/>
                    </div>
                </div>
            </div>

            <!--Memory / knowledge tabs-->
            <div class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm">
                <div class="flex border-b border-slate-200 dark:border-slate-700">
                    <button
                        v-for="tab in tabs" :key="tab.id"
                        class="px-4 py-3 text-sm font-medium"
                        :class="activeTab === tab.id ? 'border-b-2 border-sky-600 text-sky-600' : 'text-slate-500'"
                        @click="activeTab = tab.id"
                        v-text="`${tab.label} (${tab.items.length})`"
                    />
                </div>
                <p class="text-xs text-slate-400 px-4 pt-3" v-text="activeTab === 'memory' ? t('aiAgent.memoryDesc') : t('aiAgent.knowledgeDesc')"/>
                <div class="p-4">
                    <simple-button color="green" class="mb-3" @click="openCreate">
                        <font-awesome-icon icon="plus" class="mr-2"/>
                        <span v-text="t('aiAgent.addContext')"/>
                    </simple-button>

                    <p v-if="!activeItems.length" class="text-sm text-slate-400" v-text="t('aiAgent.noContext')"/>

                    <div v-for="item in activeItems" :key="item.id" class="border border-slate-100 dark:border-slate-700 rounded p-3 mb-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="font-medium" :class="{'opacity-50': !item.is_active}" v-text="item.title"/>
                            <div class="flex gap-2 shrink-0">
                                <font-awesome-icon icon="pen" class="cursor-pointer text-slate-400 hover:text-sky-600" @click="openEdit(item)"/>
                                <font-awesome-icon icon="trash" class="cursor-pointer text-slate-400 hover:text-rose-600" @click="handleDelete(item.id)"/>
                            </div>
                        </div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 whitespace-pre-line" v-text="item.content"/>
                    </div>
                </div>
            </div>

            <!--Suggestion history-->
            <div class="col-span-12 bg-white dark:bg-slate-800 rounded-lg shadow-sm p-4">
                <h3 class="font-semibold mb-3" v-text="t('aiAgent.suggestions')"/>
                <p v-if="!aiAgent.suggestions?.length" class="text-sm text-slate-400" v-text="t('aiAgent.noContext')"/>
                <div v-for="suggestion in aiAgent.suggestions ?? []" :key="suggestion.id" class="border-t border-slate-100 dark:border-slate-700 py-2 text-sm">
                    <div class="flex items-center justify-between gap-2 text-slate-400">
                        <span v-text="`${suggestion.requested_by?.name ?? '-'} · ${new Date(suggestion.created_at).toLocaleString('tr-TR')}`"/>
                        <span v-if="suggestion.feedback" v-text="feedbackLabel[suggestion.feedback]"/>
                    </div>
                    <p v-if="suggestion.response_text !== undefined" class="whitespace-pre-line" v-text="suggestion.response_text"/>
                    <p v-else class="italic text-slate-400" v-text="t('aiAgent.hiddenPersonalData')"/>
                </div>
            </div>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="t('aiAgent.addContext')" closeable close-button>
                <Form full-size>
                    <FormSection bg-less>
                        <input-group class="col-span-12" labelFor="title" :label="t('aiAgent.contextTitle')">
                            <text-input v-model="form.title"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="content" :label="t('aiAgent.contextContent')">
                            <text-area-input v-model="form.content" rows="5"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="is_active" :label="t('aiAgent.isActive')">
                            <switch-input v-model="form.is_active"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t(`action.${formType === 'create' ? 'create' : 'update'}`)" color="green" @click="handleSubmit" :loading="form.processing"/>
                </template>
            </Modal>
        </teleport>
    </app-layout>
</template>

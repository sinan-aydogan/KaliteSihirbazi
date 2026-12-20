<script setup>
/**
 * Monthly AI limits: a ceiling on requests, tokens and/or estimated cost for the whole system, one
 * service, one agent or one user. Each limit shows this month's use; a system administrator can raise
 * a limit for a while instead of editing it.
 */
import {computed, ref} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import {useI18n} from "vue-i18n"
import SettingLayout from "@/Layouts/SettingLayout.vue"
import useSettingMenu from "@/Sources/settingMenu.js"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"

const {t} = useI18n()
const {links} = useSettingMenu()

const props = defineProps({
    limits: {type: Array, default: () => []},
    providers: {type: Array, default: () => []},
    agents: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
    currency: {type: String, default: 'USD'},
    canBoost: {type: Boolean, default: false},
})

const number = (value) => new Intl.NumberFormat().format(value ?? 0)
const money = (value) => `${new Intl.NumberFormat(undefined, {maximumFractionDigits: 4}).format(value ?? 0)} ${props.currency}`
const stateStyle = {
    ok: {bar: 'bg-emerald-500', text: 'text-emerald-700 dark:text-emerald-300'},
    warn: {bar: 'bg-amber-500', text: 'text-amber-700 dark:text-amber-300'},
    full: {bar: 'bg-rose-500', text: 'text-rose-700 dark:text-rose-300'},
}

const showModal = ref(false)
const editing = ref(null)
const form = useForm({scope: 'global', scope_id: null, max_requests: null, max_tokens: null, max_cost: null, warn_percent: 80, block_at_limit: true, note: '', is_active: true})

const scopeOptions = computed(() => ['global', 'provider', 'agent', 'user'].map(id => ({id, label: t(`aiLimit.scope.${id}`)})))
const targetOptions = computed(() => ({provider: props.providers, agent: props.agents, user: props.users})[form.scope]?.map(row => ({id: row.id, label: row.name})) ?? [])

const openCreate = () => {
    form.reset()
    form.clearErrors()
    editing.value = null
    showModal.value = true
}
const openEdit = (limit) => {
    form.clearErrors()
    Object.assign(form, {
        scope: limit.scope, scope_id: limit.scope_id, max_requests: limit.max_requests, max_tokens: limit.max_tokens, max_cost: limit.max_cost,
        warn_percent: limit.warn_percent, block_at_limit: limit.block_at_limit, note: limit.note ?? '', is_active: limit.is_active,
    })
    editing.value = limit
    showModal.value = true
}
const submit = () => {
    const options = {preserveScroll: true, onSuccess: () => { showModal.value = false }}
    editing.value ? form.put(route('ai-limit.update', editing.value.id), options) : form.post(route('ai-limit.store'), options)
}
const remove = (limit) => {
    if (confirm(t('aiLimit.deleteConfirm'))) router.delete(route('ai-limit.destroy', limit.id), {preserveScroll: true})
}

const boostTarget = ref(null)
const boostForm = useForm({percent: 50, hours: 72})
const openBoost = (limit) => { boostTarget.value = limit }
const submitBoost = () => boostForm.post(route('ai-limit.boost', boostTarget.value.id), {preserveScroll: true, onSuccess: () => { boostTarget.value = null }})
const clearBoost = (limit) => router.delete(route('ai-limit.boost.clear', limit.id), {preserveScroll: true})
const until = (iso) => new Date(iso).toLocaleString()

const metrics = (limit) => [
    {key: 'requests', label: t('aiLimit.requests'), used: number(limit.used.requests), max: limit.effective.requests, fmt: number},
    {key: 'tokens', label: t('aiLimit.tokens'), used: number(limit.used.tokens), max: limit.effective.tokens, fmt: number},
    {key: 'cost', label: t('aiLimit.cost'), used: money(limit.used.cost), max: limit.effective.cost, fmt: money},
].filter(metric => metric.max !== null && metric.max !== undefined)
</script>

<template>
    <setting-layout :title="t('settingMenu.aiLimits')" :links="links">
        <div class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm text-slate-500" v-text="t('aiLimit.intro')"/>
                <simple-button color="green" @click="openCreate">
                    <font-awesome-icon icon="plus" class="mr-2"/><span v-text="t('aiLimit.add')"/>
                </simple-button>
            </div>

            <p v-if="!limits.length" class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-400 dark:border-slate-600" v-text="t('aiLimit.empty')"/>

            <div v-for="limit in limits" :key="limit.id" class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800" :class="{'opacity-60': !limit.is_active}">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <p class="font-semibold text-slate-800 dark:text-slate-100">
                            <span class="mr-2 rounded bg-slate-100 px-2 py-0.5 text-xs font-normal text-slate-500 dark:bg-slate-700" v-text="t(`aiLimit.scope.${limit.scope}`)"/>
                            <span v-text="limit.scope === 'global' ? t('aiLimit.wholeSystem') : limit.target"/>
                        </p>
                        <p v-if="limit.note" class="text-xs text-slate-500" v-text="limit.note"/>
                        <p class="mt-1 text-xs" :class="stateStyle[limit.state].text">
                            <span v-text="t(`aiLimit.state.${limit.state}`)"/>
                            · <span v-text="limit.block_at_limit ? t('aiLimit.blocks') : t('aiLimit.onlyWarns')"/>
                            <template v-if="limit.boosted"> · <span class="font-medium" v-text="t('aiLimit.boostedUntil', {percent: limit.boost_percent, until: until(limit.boost_until)})"/></template>
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <simple-button v-if="canBoost && !limit.boosted" color="orange" size="sm" @click="openBoost(limit)"><span v-text="t('aiLimit.boost')"/></simple-button>
                        <simple-button v-if="canBoost && limit.boosted" color="neutral" size="sm" @click="clearBoost(limit)"><span v-text="t('aiLimit.clearBoost')"/></simple-button>
                        <simple-button color="blue" size="sm" @click="openEdit(limit)"><font-awesome-icon icon="pen"/></simple-button>
                        <simple-button color="red" size="sm" @click="remove(limit)"><font-awesome-icon icon="trash"/></simple-button>
                    </div>
                </div>

                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-700">
                    <div class="h-full rounded-full transition-all" :class="stateStyle[limit.state].bar" :style="{width: `${Math.min(100, Math.round(limit.ratio * 100))}%`}"/>
                </div>
                <div class="mt-2 flex flex-wrap gap-x-6 gap-y-1 text-xs text-slate-500">
                    <span><span class="font-semibold" v-text="`%${Math.round(limit.ratio * 100)}`"/> · {{ t('aiLimit.warnAt', {percent: limit.warn_percent}) }}</span>
                    <span v-for="metric in metrics(limit)" :key="metric.key">{{ metric.label }}: {{ metric.used }} / {{ metric.fmt(metric.max) }}</span>
                </div>
            </div>
        </div>

        <teleport to="body">
            <Modal v-model="showModal" :header="editing ? t('aiLimit.edit') : t('aiLimit.add')" closeable close-button>
                <Form @submit.prevent="submit">
                    <FormSection>
                        <input-group class="col-span-6" labelFor="scope" :label="t('aiLimit.appliesTo')" :error="form.errors.scope">
                            <select-input v-model="form.scope" :options="scopeOptions" @update:model-value="form.scope_id = null"/>
                        </input-group>
                        <input-group v-if="form.scope !== 'global'" class="col-span-6" labelFor="scope_id" :label="t('aiLimit.target')" :error="form.errors.scope_id">
                            <select-input v-model="form.scope_id" :options="targetOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="max_requests" :label="t('aiLimit.maxRequests')" :error="form.errors.max_requests">
                            <text-input v-model="form.max_requests" input-type="number" min="0"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="max_tokens" :label="t('aiLimit.maxTokens')" :error="form.errors.max_tokens">
                            <text-input v-model="form.max_tokens" input-type="number" min="0"/>
                        </input-group>
                        <input-group class="col-span-4" labelFor="max_cost" :label="`${t('aiLimit.maxCost')} (${currency})`" :error="form.errors.max_cost">
                            <text-input v-model="form.max_cost" input-type="number" step="0.01" min="0"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="warn_percent" :label="t('aiLimit.warnPercent')" :error="form.errors.warn_percent">
                            <text-input v-model="form.warn_percent" input-type="number" min="1" max="100"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="block_at_limit" :label="t('aiLimit.blockAtLimit')">
                            <switch-input v-model="form.block_at_limit"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="note" :label="t('aiLimit.note')" :error="form.errors.note">
                            <text-input v-model="form.note"/>
                        </input-group>
                        <input-group class="col-span-12" labelFor="is_active" :label="t('aiLimit.active')">
                            <switch-input v-model="form.is_active"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <simple-button color="green" :loading="form.processing" @click="submit"><span v-text="t('action.save')"/></simple-button>
                </template>
            </Modal>

            <Modal :model-value="!!boostTarget" :header="t('aiLimit.boost')" closeable close-button @update:model-value="boostTarget = null">
                <Form @submit.prevent="submitBoost">
                    <FormSection>
                        <p class="col-span-12 text-sm text-slate-500" v-text="t('aiLimit.boostHelp')"/>
                        <input-group class="col-span-6" labelFor="percent" :label="t('aiLimit.boostPercent')" :error="boostForm.errors.percent">
                            <text-input v-model="boostForm.percent" input-type="number" min="10" max="500"/>
                        </input-group>
                        <input-group class="col-span-6" labelFor="hours" :label="t('aiLimit.boostHours')" :error="boostForm.errors.hours">
                            <text-input v-model="boostForm.hours" input-type="number" min="1" max="720"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <simple-button color="orange" :loading="boostForm.processing" @click="submitBoost"><span v-text="t('aiLimit.boost')"/></simple-button>
                </template>
            </Modal>
        </teleport>
    </setting-layout>
</template>

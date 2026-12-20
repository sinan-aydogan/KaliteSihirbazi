<script setup>
/**
 * One AI agent as a card: what it is for (module), which service and model it runs on, and
 * whether it is ready to answer. The status light says "ready" only when the agent is active,
 * has a service assigned and that service's last health check did not fail.
 */
import {computed} from "vue"
import {useI18n} from "vue-i18n"

const {t} = useI18n()

const props = defineProps({
    agent: {type: Object, required: true},
    // the module's display name, null for a general agent
    moduleLabel: {type: String, default: null},
    // the agent's service from the settings list (has is_local, default_model), if it still exists
    provider: {type: Object, default: null},
})

defineEmits(['view', 'edit', 'export', 'delete'])

const moduleIcons = {
    capa: 'clipboard-check',
    problem: 'triangle-exclamation',
    job_application: 'user-tie',
}
const icon = computed(() => moduleIcons[props.agent.module_key] ?? 'robot')

const status = computed(() => {
    if (!props.agent.is_active) return {dot: 'bg-slate-400', text: 'text-slate-500', label: t('aiAgent.statusInactive')}
    if (!props.agent.ai_provider_id || !props.provider) return {dot: 'bg-amber-500', text: 'text-amber-600', label: t('aiAgent.statusNoService')}
    // the service's last health check (remembered, not run here): a dead service means the agent cannot answer
    const health = props.provider.health?.status
    if (health === 'down') return {dot: 'bg-rose-500', text: 'text-rose-600', label: t('aiAgent.statusDown'), hint: props.provider.health.message}
    if (health === 'warn') return {dot: 'bg-amber-500', text: 'text-amber-600', label: t('aiAgent.statusWarn'), hint: props.provider.health.message}
    return {dot: 'bg-emerald-500', text: 'text-emerald-600', label: t('aiAgent.statusReady')}
})

const model = computed(() => props.agent.model || props.provider?.default_model || null)
</script>

<template>
    <article class="flex flex-col rounded-lg border border-slate-200 bg-white p-4 shadow-sm transition hover:shadow-md dark:border-slate-700 dark:bg-slate-800"
             :class="{'opacity-70': !agent.is_active}">
        <header class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-300">
                <font-awesome-icon :icon="icon"/>
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="truncate font-semibold text-slate-800 dark:text-slate-100" :title="agent.name" v-text="agent.name"/>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400" v-text="moduleLabel ?? t('aiAgent.moduleKeyGeneral')"/>
            </div>
            <span class="flex shrink-0 items-center gap-1.5 text-xs" :class="status.text" :title="status.hint ?? status.label">
                <span class="h-2.5 w-2.5 rounded-full" :class="status.dot"/>
                <span class="hidden sm:inline" v-text="status.label"/>
            </span>
        </header>

        <p class="mt-3 line-clamp-2 min-h-[2.5rem] text-sm text-slate-600 dark:text-slate-300" :title="agent.description"
           v-text="agent.description || '—'"/>

        <div class="mt-3 flex flex-wrap items-center gap-1.5 text-xs">
            <span class="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 dark:bg-slate-700" :title="t('aiAgent.provider')">
                <font-awesome-icon :icon="provider?.is_local ? 'shield' : 'server'" class="text-slate-400"/>
                <span v-text="provider?.name ?? t('aiAgent.statusNoService')"/>
                <span v-if="provider?.is_local" class="text-emerald-600" v-text="`· ${t('aiAgent.localSuffix')}`"/>
            </span>
            <span v-if="model" class="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 dark:bg-slate-700" :title="t('aiAgent.model')">
                <font-awesome-icon icon="microchip" class="text-slate-400"/>
                <span class="max-w-[12rem] truncate" v-text="model"/>
            </span>
            <span v-if="agent.fallbacks?.length" class="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 dark:bg-slate-700" :title="t('aiAgent.fallbacks')">
                <font-awesome-icon icon="shuffle" class="text-slate-400"/>
                <span v-text="`+${agent.fallbacks.length}`"/>
            </span>
            <span v-if="agent.allowed_roles?.length" class="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 dark:bg-slate-700" :title="t('aiAgent.allowedRolesHelp')">
                <font-awesome-icon icon="user-lock" class="text-slate-400"/>
                <span v-text="t('aiAgent.restricted')"/>
            </span>
            <span v-if="agent.local_only" class="inline-flex items-center gap-1 rounded bg-emerald-100 px-2 py-0.5 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300" :title="t('aiAgent.localOnlyHelp')">
                <font-awesome-icon icon="shield"/>
                <span v-text="t('aiAgent.localOnly')"/>
            </span>
            <span v-if="agent.mask_personal_data || agent.module_key === 'job_application'" class="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 dark:bg-slate-700" :title="t('aiAgent.maskHelp')">
                <font-awesome-icon icon="eye-slash" class="text-slate-400"/>
                <span v-text="t('aiAgent.maskBadge')"/>
            </span>
            <span v-if="agent.is_default" class="rounded bg-purple-100 px-2 py-0.5 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300" v-text="t('aiAgent.isDefault')"/>
            <span v-if="agent.is_protected" class="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 text-slate-500 dark:bg-slate-700 dark:text-slate-300" :title="t('aiAgent.protected')">
                <font-awesome-icon icon="lock"/>
                <span v-text="t('aiAgent.protected')"/>
            </span>
        </div>

        <footer class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 dark:border-slate-700">
            <code class="truncate text-xs text-slate-400" :title="agent.code" v-text="agent.code"/>
            <div class="flex shrink-0 items-center gap-1">
                <button type="button" class="rounded p-1.5 text-sky-600 hover:bg-sky-50 dark:hover:bg-slate-700" :title="t('action.view')" @click="$emit('view', agent)">
                    <font-awesome-icon icon="eye"/>
                </button>
                <button type="button" class="rounded p-1.5 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-slate-700" :title="t('action.edit')" @click="$emit('edit', agent)">
                    <font-awesome-icon icon="pen-to-square"/>
                </button>
                <button type="button" class="rounded p-1.5 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700" :title="t('aiAgent.import.export')" @click="$emit('export', agent)">
                    <font-awesome-icon icon="file-arrow-down"/>
                </button>
                <button v-if="!agent.is_protected" type="button" class="rounded p-1.5 text-rose-500 hover:bg-rose-50 dark:hover:bg-slate-700" :title="t('action.delete')" @click="$emit('delete', agent)">
                    <font-awesome-icon icon="trash"/>
                </button>
            </div>
        </footer>
    </article>
</template>

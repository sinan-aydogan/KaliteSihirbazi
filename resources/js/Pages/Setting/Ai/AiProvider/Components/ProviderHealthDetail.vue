<script setup>
/**
 * The step-by-step result of a service health check: connection, API key, model (or engine for the
 * built-in service), each with its own message, so "why is it not working" has an answer.
 */
import {useI18n} from "vue-i18n"
import Modal from "@/Components/Modal/Modal.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import {healthStyle} from "./providerHealth.js"

const {t} = useI18n()

defineProps({
    modelValue: {type: Boolean, default: false},
    provider: {type: Object, default: null},
    result: {type: Object, default: null},
    loading: {type: Boolean, default: false},
})
defineEmits(['update:modelValue', 'retest'])

const stepIcon = (ok) => ok === true ? 'circle-check' : ok === false ? 'circle-xmark' : 'minus'
const stepColor = (ok) => ok === true ? 'text-emerald-500' : ok === false ? 'text-rose-500' : 'text-slate-300'
</script>

<template>
    <teleport to="body">
        <Modal :model-value="modelValue" :header="provider ? `${provider.name} — ${t('providerHealth.title')}` : t('providerHealth.title')"
               closeable close-button @update:model-value="$emit('update:modelValue', $event)">
            <div v-if="result" class="space-y-4">
                <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full" :class="healthStyle(result).dot"/>
                    <span class="font-semibold" :class="healthStyle(result).text" v-text="t(`providerHealth.${result.status}`)"/>
                    <span v-if="result.latency_ms != null" class="text-xs text-slate-400" v-text="`${result.latency_ms} ms`"/>
                </div>
                <p class="text-sm text-slate-700 dark:text-slate-200" v-text="result.message"/>
                <ul v-if="result.checks?.length" class="divide-y divide-slate-100 rounded-lg border border-slate-200 dark:divide-slate-700 dark:border-slate-700">
                    <li v-for="step in result.checks" :key="step.key" class="flex items-start gap-3 p-3 text-sm">
                        <font-awesome-icon :icon="stepIcon(step.ok)" class="mt-0.5" :class="stepColor(step.ok)"/>
                        <div>
                            <div class="font-medium text-slate-700 dark:text-slate-100" v-text="t(`providerHealth.step.${step.key}`)"/>
                            <div class="text-xs text-slate-500 dark:text-slate-400" v-text="step.message"/>
                        </div>
                    </li>
                </ul>
                <p v-if="result.checked_at" class="text-xs text-slate-400" v-text="`${t('providerHealth.checkedAt')}: ${new Date(result.checked_at).toLocaleString()}`"/>
            </div>
            <p v-else class="text-sm text-slate-500" v-text="t('providerHealth.never')"/>
            <template #footer>
                <SimpleButton color="green" :loading="loading" @click="$emit('retest')">
                    <font-awesome-icon icon="heart-pulse" class="mr-2"/>
                    <span v-text="t('providerHealth.retest')"/>
                </SimpleButton>
            </template>
        </Modal>
    </teleport>
</template>

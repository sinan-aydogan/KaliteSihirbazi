<script setup>
import {computed} from "vue";
import {useI18n} from "vue-i18n";

/**
 * Renders one admin-defined field (see App\Services\CustomFields\CustomFieldSchema)
 * for data entry: text, long text, number, select, yes/no and date.
 */
const {t} = useI18n({useScope: "global"});

const props = defineProps({
    field: {type: Object, required: true},
    modelValue: {default: null},
    error: {type: String, default: null},
})
const emit = defineEmits(['update:modelValue'])

const value = computed({
    get: () => props.modelValue,
    set: (v) => emit('update:modelValue', v),
})

const inputClass = computed(() => [
    'w-full rounded-lg border bg-white dark:bg-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 px-3 py-2 text-sm',
    props.error ? 'border-rose-500 focus:ring-rose-400' : 'border-slate-300 dark:border-slate-600 focus:ring-sky-400',
])

const onNumber = (event) => {
    const raw = event.target.value.replace(',', '.')
    value.value = raw === '' ? null : raw
}
</script>

<template>
    <div class="flex flex-col gap-1.5">
        <label class="text-sm font-semibold text-slate-700 dark:text-slate-200">
            {{ field.label }}
            <span v-if="field.required" class="text-rose-500">*</span>
        </label>

        <input v-if="field.type === 'number'" :class="inputClass" type="text" inputmode="decimal" :value="value ?? ''" @input="onNumber"/>
        <input v-else-if="field.type === 'text'" :class="inputClass" type="text" v-model="value"/>
        <textarea v-else-if="field.type === 'textarea'" :class="inputClass" rows="3" v-model="value"/>
        <input v-else-if="field.type === 'date'" :class="inputClass" type="date" v-model="value"/>

        <div v-else-if="field.type === 'select'" class="flex flex-wrap gap-2">
            <button v-for="option in field.options" :key="option" type="button"
                    class="rounded-lg border px-3 py-1.5 text-sm font-medium transition"
                    :class="value === option ? 'bg-sky-600 border-sky-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:border-sky-500'"
                    @click="value = value === option ? null : option" v-text="option"/>
        </div>

        <div v-else-if="field.type === 'boolean'" class="grid grid-cols-2 gap-2">
            <button type="button" class="rounded-lg border py-1.5 text-sm font-semibold transition"
                    :class="value === true ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200'"
                    @click="value = value === true ? null : true">
                <font-awesome-icon icon="check" class="mr-2"/>{{ t('term.yes') }}
            </button>
            <button type="button" class="rounded-lg border py-1.5 text-sm font-semibold transition"
                    :class="value === false ? 'bg-rose-600 border-rose-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200'"
                    @click="value = value === false ? null : false">
                <font-awesome-icon icon="xmark" class="mr-2"/>{{ t('term.no') }}
            </button>
        </div>

        <p v-if="field.help" class="text-xs text-slate-500" v-text="field.help"/>
        <p v-if="error" class="text-sm text-rose-600" v-text="error"/>
    </div>
</template>

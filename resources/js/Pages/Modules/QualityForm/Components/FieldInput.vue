<script setup>
import {computed} from "vue";
import Translates from "../translates";

/**
 * Renders one form field for data entry, from its stored definition.
 * Used on the quality point terminal and in the designer preview.
 */
const {tm} = Translates();

const props = defineProps({
    field: {type: Object, required: true},
    modelValue: {default: null},
    error: {type: String, default: null},
    large: {type: Boolean, default: false},
})
const emit = defineEmits(['update:modelValue'])

const value = computed({
    get: () => props.modelValue,
    set: (v) => emit('update:modelValue', v),
})

const hasSpec = computed(() => props.field.type === 'number' && (props.field.spec_min != null || props.field.spec_max != null))
const specText = computed(() => {
    const f = props.field
    if (f.spec_min != null && f.spec_max != null) return `${f.spec_min} – ${f.spec_max}`
    if (f.spec_min != null) return `≥ ${f.spec_min}`
    if (f.spec_max != null) return `≤ ${f.spec_max}`
    return null
})

/* Live feedback while typing: green inside tolerance, red outside. */
const evaluation = computed(() => {
    if (props.field.type === 'boolean') return value.value === false ? 'fail' : (value.value === true ? 'ok' : null)
    if (!hasSpec.value || value.value === null || value.value === '') return null
    const n = Number(String(value.value).replace(',', '.'))
    if (Number.isNaN(n)) return null
    if (props.field.spec_min != null && n < props.field.spec_min) return 'low'
    if (props.field.spec_max != null && n > props.field.spec_max) return 'high'
    return 'ok'
})

const inputClass = computed(() => [
    'w-full rounded-lg border bg-white dark:bg-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2',
    props.large ? 'px-4 py-3 text-xl' : 'px-3 py-2 text-sm',
    evaluation.value === 'ok' ? 'border-emerald-500 focus:ring-emerald-400'
        : (evaluation.value ? 'border-rose-500 focus:ring-rose-400' : 'border-slate-300 dark:border-slate-600 focus:ring-sky-400'),
])

const onNumber = (event) => {
    const raw = event.target.value.replace(',', '.')
    value.value = raw === '' ? null : raw
}
</script>

<template>
    <div class="flex flex-col gap-1.5">
        <label class="font-semibold text-slate-700 dark:text-slate-200" :class="large ? 'text-lg' : 'text-sm'">
            {{ field.label }}
            <span v-if="field.unit" class="font-normal text-slate-400">({{ field.unit }})</span>
            <span v-if="field.required" class="text-rose-500">*</span>
        </label>

        <div v-if="field.type === 'number'" class="flex items-center gap-2">
            <input :class="inputClass" type="text" inputmode="decimal" :value="value ?? ''" @input="onNumber"/>
            <span v-if="field.unit" class="text-slate-500 whitespace-nowrap" :class="large ? 'text-lg' : 'text-sm'" v-text="field.unit"/>
        </div>

        <input v-else-if="['text', 'lot'].includes(field.type)" :class="inputClass" type="text" v-model="value"/>

        <textarea v-else-if="field.type === 'textarea'" :class="inputClass" rows="3" v-model="value"/>

        <input v-else-if="field.type === 'date'" :class="inputClass" type="date" v-model="value"/>

        <div v-else-if="field.type === 'select'" class="flex flex-wrap gap-2">
            <button v-for="option in field.options" :key="option" type="button"
                    class="rounded-lg border font-medium transition"
                    :class="[large ? 'px-5 py-3 text-lg' : 'px-3 py-1.5 text-sm',
                             value === option ? 'bg-sky-600 border-sky-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:border-sky-500']"
                    @click="value = value === option ? null : option" v-text="option"/>
        </div>

        <div v-else-if="field.type === 'boolean'" class="grid grid-cols-2 gap-2">
            <button type="button" class="rounded-lg border font-semibold transition"
                    :class="[large ? 'py-3 text-lg' : 'py-1.5 text-sm',
                             value === true ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200']"
                    @click="value = true">
                <font-awesome-icon icon="check" class="mr-2"/>{{ tm('term.yes') }}
            </button>
            <button type="button" class="rounded-lg border font-semibold transition"
                    :class="[large ? 'py-3 text-lg' : 'py-1.5 text-sm',
                             value === false ? 'bg-rose-600 border-rose-600 text-white' : 'bg-white dark:bg-slate-800 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200']"
                    @click="value = false">
                <font-awesome-icon icon="xmark" class="mr-2"/>{{ tm('term.no') }}
            </button>
        </div>

        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
            <span v-if="specText">{{ tm('term.tolerance') }}: <b>{{ specText }}</b> {{ field.unit }}</span>
            <span v-if="field.target != null">{{ tm('term.target') }}: <b>{{ field.target }}</b> {{ field.unit }}</span>
            <span v-if="evaluation && evaluation !== 'ok'" class="text-rose-600 font-semibold" v-text="tm(`term.evaluations.${evaluation}`)"/>
        </div>
        <p v-if="field.help" class="text-xs text-slate-500" v-text="field.help"/>
        <p v-if="error" class="text-sm text-rose-600" v-text="error"/>
    </div>
</template>

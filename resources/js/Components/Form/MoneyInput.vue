<script setup>
import {computed, inject, nextTick, ref} from "vue";

/**
 * Amount input with a thousands-separator mask (100.000,50) while the model keeps the plain
 * number ("100000.5"). Comma is the decimal separator, as in Turkish number formatting.
 */
const props = defineProps({
    modelValue: {type: [String, Number], default: null},
    decimals: {type: Number, default: 2},
    placeholder: {type: String, default: null},
    disabled: Boolean,
})
const emit = defineEmits(['update:modelValue'])
const errorStatus = inject('errorStatus', false)
const input = ref(null)

const group = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.')

/** Plain number string ("100000.5") to the masked text ("100.000,5"). */
const mask = (value) => {
    if (value === null || value === undefined || value === '') return ''
    const [int, frac] = String(value).split('.')
    return group(int.replace(/\D/g, '')) + (frac !== undefined ? ',' + frac : '')
}

const display = computed(() => mask(props.modelValue))

const onInput = (event) => {
    const el = event.target
    const caret = el.selectionStart ?? el.value.length
    // Count the digits before the caret, to put it back in the same place after re-masking
    const digitsBefore = el.value.slice(0, caret).replace(/[^\d,]/g, '').length

    let [int, ...rest] = el.value.replace(/[^\d,]/g, '').split(',')
    int = int.replace(/^0+(?=\d)/, '')
    const hasDecimal = rest.length > 0 && props.decimals > 0
    const frac = hasDecimal ? rest.join('').slice(0, props.decimals) : ''

    const plain = int === '' && !hasDecimal ? null : `${int === '' ? '0' : int}${hasDecimal ? '.' + frac : ''}`
    emit('update:modelValue', plain)

    nextTick(() => {
        const text = mask(plain) + (hasDecimal && frac === '' ? ',' : '')
        el.value = text
        let seen = 0
        let pos = 0
        while (pos < text.length && seen < digitsBefore) {
            if (/[\d,]/.test(text[pos])) seen++
            pos++
        }
        el.setSelectionRange(pos, pos)
    })
}
</script>

<template>
    <div class="bg-transparent border-0 p-0">
        <div class="relative rounded-md shadow-sm">
            <input ref="input" type="text" inputmode="decimal" autocomplete="off"
                   :value="display" :disabled="disabled" :placeholder="placeholder" @input="onInput"
                   class="block h-10 w-full sm:text-sm dark:bg-slate-900/30 border-slate-300 dark:border-slate-600 rounded-md"
                   :class="errorStatus ? 'focus:ring-rose-500 border-rose-500 focus:border-rose-500' : 'focus:ring-indigo-500 focus:border-indigo-500'"/>
        </div>
    </div>
</template>

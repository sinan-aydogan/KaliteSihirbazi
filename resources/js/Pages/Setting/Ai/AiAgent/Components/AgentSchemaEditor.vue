<script setup>
import {useI18n} from "vue-i18n"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue"

/*
 * The fields an agent answers with. Each row: key (what the model writes), label (what people read), type,
 * whether it is required, a hint for the model and, for "enum", the allowed values (one per line).
 * The rows are edited in place; the page turns "optionsText" into a list when it saves.
 */
const {t} = useI18n()

const fields = defineModel({type: Array, default: () => []})
defineProps({errors: {type: Object, default: () => ({})}})

const types = ['text', 'list', 'number', 'boolean', 'enum'].map(id => ({id, label: t(`aiAgent.schema.types.${id}`)}))

const add = () => fields.value.push({key: '', label: '', type: 'text', required: false, description: '', optionsText: ''})
const remove = (index) => fields.value.splice(index, 1)
const move = (index, by) => {
    const target = index + by
    if (target < 0 || target >= fields.value.length) return
    const copy = [...fields.value]
    ;[copy[index], copy[target]] = [copy[target], copy[index]]
    fields.value = copy
}
</script>

<template>
    <div class="rounded-lg border border-slate-200 p-3 dark:border-slate-700">
        <div class="mb-1 flex items-center justify-between">
            <span class="inline-flex items-center gap-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                <font-awesome-icon icon="table-cells-large" class="text-slate-400"/>
                {{ t('aiAgent.schema.title') }}
                <field-info-button :title="t('aiAgent.schema.title')" :text="t('aiAgent.schema.help')"/>
            </span>
            <simple-button v-if="fields.length < 30" type="button" color="neutral" size="sm" @click="add">
                <font-awesome-icon icon="plus" class="mr-1"/>
                <span v-text="t('aiAgent.schema.add')"/>
            </simple-button>
        </div>
        <p v-if="!fields.length" class="text-xs text-slate-400" v-text="t('aiAgent.schema.none')"/>

        <div v-for="(field, index) in fields" :key="index" class="mt-2 rounded-md bg-slate-50 p-2 dark:bg-slate-900/40">
            <div class="grid grid-cols-12 items-start gap-2">
                <div class="col-span-3">
                    <text-input v-model="field.key" :placeholder="t('aiAgent.schema.key')"/>
                </div>
                <div class="col-span-4">
                    <text-input v-model="field.label" :placeholder="t('aiAgent.schema.label')"/>
                </div>
                <div class="col-span-3">
                    <select-input v-model="field.type" :options="types"/>
                </div>
                <div class="col-span-2 flex items-center justify-end gap-2 pt-2 text-slate-400">
                    <button type="button" :title="t('aiAgent.schema.up')" class="hover:text-slate-700" @click="move(index, -1)"><font-awesome-icon icon="arrow-up"/></button>
                    <button type="button" :title="t('aiAgent.schema.down')" class="hover:text-slate-700" @click="move(index, 1)"><font-awesome-icon icon="arrow-down"/></button>
                    <button type="button" :title="t('action.delete')" class="hover:text-rose-600" @click="remove(index)"><font-awesome-icon icon="trash"/></button>
                </div>
                <div class="col-span-10">
                    <text-input v-model="field.description" :placeholder="t('aiAgent.schema.description')"/>
                </div>
                <label class="col-span-2 flex items-center justify-end gap-2 pt-2 text-xs text-slate-600 dark:text-slate-300">
                    <switch-input v-model="field.required"/>
                    <span v-text="t('aiAgent.schema.required')"/>
                </label>
                <div v-if="field.type === 'enum'" class="col-span-12">
                    <textarea v-model="field.optionsText" rows="3" :placeholder="t('aiAgent.schema.options')"
                              class="w-full rounded-md border border-slate-300 bg-white p-2 text-sm dark:border-slate-600 dark:bg-slate-800"/>
                </div>
            </div>
            <p v-for="(message, errorKey) in Object.fromEntries(Object.entries(errors).filter(([name]) => name.startsWith(`output_schema.${index}.`)))" :key="errorKey" class="mt-1 text-xs text-rose-600" v-text="message"/>
        </div>
        <p v-if="errors.output_schema" class="mt-1 text-xs text-rose-600" v-text="errors.output_schema"/>
    </div>
</template>

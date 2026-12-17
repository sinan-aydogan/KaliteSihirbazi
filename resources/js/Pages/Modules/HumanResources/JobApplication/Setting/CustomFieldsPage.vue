<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref} from "vue";
import {useForm} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import SwitchInput from "@/Components/Form/SwitchInput.vue";
import TextListInput from "@/Components/Form/TextListInput.vue";
import CustomFieldInput from "@/Components/Form/CustomFieldInput.vue";
import slug from "@/Components/slug.js";
import Translates from "../translates";

/**
 * Designer of the extra fields of the candidate form: same idea as the
 * quality form designer. A saved field keeps its key forever, so values
 * stored on past applications stay attached to the right field.
 */
const {t} = Translates();

const props = defineProps({
    fields: {type: Array, default: () => []},
})

const types = ['text', 'textarea', 'number', 'select', 'boolean', 'date']
const typeOptions = types.map(k => ({id: k, label: {
    text: 'Kısa metin', textarea: 'Uzun metin', number: 'Sayı', select: 'Seçim listesi', boolean: 'Evet / Hayır', date: 'Tarih',
}[k]}))

const clone = (v) => JSON.parse(JSON.stringify(v ?? []))
const form = useForm({fields: clone(props.fields).map(f => ({...f, options: f.options ?? [], _saved: true}))})

const blankField = (over = {}) => ({key: '', label: '', type: 'text', required: false, help: '', options: [], min: null, max: null, _saved: false, ...over})
const addField = () => form.fields.push(blankField())

/* One-click starters so the designer is never a blank page; the key follows the label until saved, as with a hand-added field */
const suggestions = [
    {label: 'Ehliyet sınıfı', type: 'select', options: ['Yok', 'B', 'C', 'D', 'E']},
    {label: 'Askerlik durumu', type: 'select', options: ['Yapıldı', 'Muaf', 'Tecilli', 'Yapmayacak (kadın)']},
    {label: 'Medeni durum', type: 'select', options: ['Bekar', 'Evli']},
    {label: 'Yabancı dil', type: 'text'},
    {label: 'Seyahat engeli var mı', type: 'boolean'},
    {label: 'Ne zaman başlayabilir', type: 'date'},
    {label: 'Mevcut maaş', type: 'number'},
    {label: 'Önceki işten ayrılma nedeni', type: 'textarea'},
]
const addSuggestion = (s) => form.fields.push(blankField({...s, key: slug(s.label)}))
const removeField = (i) => form.fields.splice(i, 1)
const moveField = (i, step) => {
    const j = i + step
    if (j < 0 || j >= form.fields.length) return
    const [f] = form.fields.splice(i, 1)
    form.fields.splice(j, 0, f)
}
const onLabel = (field) => { if (!field._saved) field.key = slug(field.label) }
const err = (path) => form.errors[path] ? [{$message: form.errors[path]}] : []

const preview = ref({})
const save = () => form
    .transform((data) => ({...data, fields: data.fields.map(({_saved, ...f}) => f)}))
    .put(route('job-application-setting.custom-fields.update'), {
        preserveScroll: true,
        onSuccess: () => { form.fields.forEach(f => { f._saved = !!f.key }) },
    })
</script>

<template>
    <app-layout :title="t('title.customFields.title')" :sub-title="t('title.customFields.subTitle')">
        <template #actionArea>
            <simple-button type="route" :link="route('job-application-setting.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
            <simple-button color="blue" @click="addField">
                <font-awesome-icon icon="plus" class="mr-2"/>{{ t('action.addField') }}
            </simple-button>
            <simple-button color="green" :loading="form.processing" @click="save">
                <font-awesome-icon icon="check" class="mr-2"/>{{ t('action.save') }}
            </simple-button>
        </template>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <div v-if="!form.fields.length" class="rounded-lg bg-slate-50 p-4 dark:bg-slate-800">
                    <p class="text-sm text-slate-500 dark:text-slate-300" v-text="t('term.noFields')"/>
                    <p class="mt-4 mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-300" v-text="t('term.suggestions')"/>
                    <div class="flex flex-wrap gap-2">
                        <button v-for="s in suggestions" :key="s.label" type="button"
                                class="rounded-full border border-slate-300 bg-white px-3 py-1 text-sm text-slate-700 transition hover:border-blue-400 hover:text-blue-600 dark:border-slate-500 dark:bg-slate-700 dark:text-slate-100 dark:hover:border-blue-400"
                                @click="addSuggestion(s)">
                            <font-awesome-icon icon="plus" class="mr-1 text-xs"/>{{ s.label }}
                        </button>
                    </div>
                    <simple-button class="mt-4" color="blue" @click="addField">
                        <font-awesome-icon icon="plus" class="mr-2"/>{{ t('action.addField') }}
                    </simple-button>
                </div>

                <div v-for="(field, i) in form.fields" :key="`f${i}`" class="rounded-xl bg-white p-4 shadow-sm dark:bg-slate-800">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="font-mono text-xs text-slate-400" v-text="`${i + 1}. ${field.key || '…'}`"/>
                        <div class="flex gap-1">
                            <button type="button" class="px-2 text-slate-400 hover:text-slate-700" @click="moveField(i, -1)"><font-awesome-icon icon="arrow-up"/></button>
                            <button type="button" class="px-2 text-slate-400 hover:text-slate-700" @click="moveField(i, 1)"><font-awesome-icon icon="arrow-down"/></button>
                            <button type="button" class="px-2 text-rose-400 hover:text-rose-600" @click="removeField(i)"><font-awesome-icon icon="trash"/></button>
                        </div>
                    </div>
                    <Form full-size>
                        <FormSection bg-less grid>
                            <input-group class="col-span-6" :label="t('term.label')" :errors="err(`fields.${i}.label`)">
                                <text-input v-model="field.label" @update:model-value="onLabel(field)"/>
                            </input-group>
                            <input-group class="col-span-4" :label="t('term.type')" :errors="err(`fields.${i}.type`)">
                                <select-input v-model="field.type" :options="typeOptions"/>
                            </input-group>
                            <input-group class="col-span-2" :label="t('term.required')">
                                <switch-input v-model="field.required"/>
                            </input-group>
                            <template v-if="field.type === 'number'">
                                <input-group class="col-span-6" :label="t('term.min')" :errors="err(`fields.${i}.min`)">
                                    <text-input input-type="number" step="any" v-model="field.min"/>
                                </input-group>
                                <input-group class="col-span-6" :label="t('term.max')" :errors="err(`fields.${i}.max`)">
                                    <text-input input-type="number" step="any" v-model="field.max"/>
                                </input-group>
                            </template>
                            <input-group v-if="field.type === 'select'" class="col-span-12" :label="t('term.options')" :errors="err(`fields.${i}.options`)">
                                <text-list-input v-model="field.options"/>
                            </input-group>
                            <input-group class="col-span-12" :label="t('term.help')">
                                <text-input v-model="field.help"/>
                            </input-group>
                        </FormSection>
                    </Form>
                </div>
            </div>

            <div>
                <div class="sticky top-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-900">
                    <h3 class="mb-4 font-semibold text-slate-600 dark:text-slate-300" v-text="t('term.preview')"/>
                    <div class="flex flex-col gap-4">
                        <template v-for="(field, i) in form.fields" :key="`p${i}`">
                            <custom-field-input v-if="field.label" :field="field" v-model="preview[field.key || i]"/>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </app-layout>
</template>

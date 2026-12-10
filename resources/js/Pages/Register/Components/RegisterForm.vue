<script setup>
import {computed} from "vue"
import Modal from "@/Components/Modal/Modal.vue"
import Form from "@/Components/Form/Form.vue"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import TextAreaInput from "@/Components/Form/TextAreaInput.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue"
import SwitchInput from "@/Components/Form/SwitchInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

const show = defineModel({type: Boolean, default: false})
const props = defineProps({
    form: Object,
    register: Object,
})
const emit = defineEmits(['submit'])

const errorsOf = (key) => props.form.errors[key] ? [{$message: props.form.errors[key]}] : []

/* Fields grouped by their section heading, in order */
const groups = computed(() => {
    const list = []
    props.register.fields.filter(f => !f.readonly && (props.register.can.update || !f.managerOnly)).forEach(f => {
        const name = f.section ?? ''
        let group = list.find(g => g.name === name)
        if (!group) list.push(group = {name, fields: []})
        group.fields.push(f)
    })
    return list
})
const span = (f) => f.wide || ['textarea', 'models'].includes(f.type) ? 'col-span-12' : 'col-span-12 md:col-span-6'
</script>

<template>
    <teleport to="body">
        <Modal v-model="show" :header="form.id ? `${register.singular} — Düzenle` : `Yeni ${register.singular}`" closeable close-button max-width="3xl">
            <Form full-size>
                <FormSection v-for="group in groups" :key="group.name" bg-less grid>
                    <h3 v-if="group.name" class="col-span-12 text-sm font-semibold text-slate-600 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700 pb-1 mt-2">{{ group.name }}</h3>
                    <input-group v-for="f in group.fields" :key="f.key" :class="span(f)" :labelFor="f.key" :label="f.label + (f.required ? ' *' : '')" :errors="errorsOf(f.key)">
                        <text-area-input v-if="f.type === 'textarea'" v-model="form[f.key]"/>
                        <text-input v-else-if="f.type === 'number'" input-type="number" v-model="form[f.key]"/>
                        <text-input v-else-if="f.type === 'date'" input-type="date" v-model="form[f.key]"/>
                        <text-input v-else-if="f.type === 'datetime'" input-type="datetime-local" v-model="form[f.key]"/>
                        <switch-input v-else-if="f.type === 'boolean'" v-model="form[f.key]"/>
                        <multi-select-input v-else-if="f.type === 'models'" v-model="form[f.key]" :options="f.options"/>
                        <select-input v-else-if="f.options?.length || ['select', 'user', 'department', 'employee', 'model'].includes(f.type)"
                                      v-model="form[f.key]" :options="f.options" searchable/>
                        <text-input v-else v-model="form[f.key]"/>
                        <p v-if="f.help" class="text-xs text-slate-400 mt-1">{{ f.help }}</p>
                    </input-group>
                </FormSection>
            </Form>
            <template #footer>
                <SimpleButton :label="form.id ? 'Kaydet' : 'Ekle'" color="green" @click="emit('submit')" :loading="form.processing"/>
            </template>
        </Modal>
    </teleport>
</template>

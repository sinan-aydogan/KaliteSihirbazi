<script setup>
import AuditTrailButton from "@/Components/AuditTrail/AuditTrailButton.vue";
import AppLayout from "@/Layouts/AppLayout.vue";
import {computed, ref, watch} from "vue";
import {router, useForm} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Modal from "@/Components/Modal/Modal.vue";
import Form from "@/Components/Form/Form.vue";
import FormSection from "@/Components/Form/FormSection.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import TextAreaInput from "@/Components/Form/TextAreaInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue";
import SwitchInput from "@/Components/Form/SwitchInput.vue";
import TextListInput from "@/Components/Form/TextListInput.vue";
import HelpButton from "@/Components/Help/HelpButton.vue";
import FieldInput from "../Components/FieldInput.vue";
import slug from "../Components/slug.js";
import Translates from "../translates";
import {useFormat} from "@/Stores/useFormat.js";

const {t, tm} = Translates();
const format = useFormat();

const props = defineProps({
    form: {type: Object, required: true},
    versions: {type: Array, default: () => []},
    approvedRevision: {type: Object, default: null},
    documents: {type: Array, default: () => []},
    departments: {type: Array, default: () => []},
    users: {type: Array, default: () => []},
    roles: {type: Array, default: () => []},
    fieldTypes: {type: Array, default: () => []},
    operators: {type: Array, default: () => []},
})

const draft = computed(() => props.versions.find(v => v.status === 'draft') ?? null)
const current = computed(() => props.versions.find(v => v.status === 'published') ?? null)

const userOptions = computed(() => props.users.map(u => ({id: u.id, label: u.name})))
const roleOptions = computed(() => props.roles.map(r => ({id: r.id, label: r.name})))
const documentOptions = computed(() => props.documents.map(d => ({id: d.id, label: `${d.code} - ${d.name}`})))
const procedureOptions = computed(() => props.documents.map(d => ({
    id: d.id,
    label: `${d.code} - ${d.name}${d.document_type ? ` (${d.document_type.name})` : ''}`,
})))
const departmentOptions = computed(() => props.departments.map(d => ({id: d.id, label: d.name})))
const priorityOptions = ['normal', 'high', 'urgent'].map(p => ({id: p, label: tm(`term.priorities.${p}`)}))
const operatorById = computed(() => Object.fromEntries(props.operators.map(o => [o.id, o])))

/* ---------- Designer (draft) ---------- */
const clone = (v) => JSON.parse(JSON.stringify(v ?? []))
const design = useForm({
    fields: clone(draft.value?.fields).map(f => ({...f, options: f.options ?? [], _saved: true})),
    rules: clone(draft.value?.rules),
    change_note: draft.value?.change_note ?? '',
})

const loadDraft = () => {
    design.fields = clone(draft.value?.fields).map(f => ({...f, options: f.options ?? [], _saved: true}))
    design.rules = clone(draft.value?.rules)
    design.change_note = draft.value?.change_note ?? ''
}

const newField = () => ({
    key: '', label: '', type: 'number', required: true, unit: '', help: '', options: [],
    min: null, max: null, spec_min: null, spec_max: null, target: null, _saved: false,
})

const addField = () => design.fields.push(newField())
const removeField = (i) => {
    const key = design.fields[i].key
    design.fields.splice(i, 1)
    design.rules = design.rules.filter(r => r.field !== key)
}
const moveField = (i, step) => {
    const j = i + step
    if (j < 0 || j >= design.fields.length) return
    const [f] = design.fields.splice(i, 1)
    design.fields.splice(j, 0, f)
}
/* New fields take their key from the label; saved keys never change (past data uses them). */
const onLabel = (field) => {
    if (field._saved) return
    const old = field.key
    field.key = slug(field.label)
    design.rules.forEach(r => {
        if (old && r.field === old) r.field = field.key
    })
}

const fieldOptions = computed(() => design.fields.filter(f => f.key).map(f => ({id: f.key, label: f.label})))
const fieldByKey = (key) => design.fields.find(f => f.key === key)
const operatorOptionsFor = (rule) => {
    const type = fieldByKey(rule.field)?.type
    const allowed = type === 'number' ? null : (type === 'boolean' ? ['eq', 'neq', 'out_of_spec'] : ['eq', 'neq'])
    return props.operators
        .filter(o => !allowed || allowed.includes(o.id))
        .map(o => ({id: o.id, label: `${o.symbol}  ${o.label}`}))
}

const addRule = () => design.rules.push({
    key: null, name: '', field: fieldOptions.value[0]?.id ?? null, operator: 'lt', value: null,
    message: '', priority: 'high', user_ids: [], role_ids: [], notify_point_manager: true, send_mail: true, open_problem: false,
})

const err = (path) => design.errors[path] ? [{$message: design.errors[path]}] : []

const saveDraft = (onSuccess) => {
    design
        .transform((data) => ({...data, fields: data.fields.map(({_saved, ...f}) => f)}))
        .put(route('quality-form.draft.save', props.form.id), {
            preserveScroll: true,
            onSuccess: () => {
                loadDraft()
                if (typeof onSuccess === 'function') onSuccess()
            },
        })
}

const publish = () => {
    if (!confirm(tm('action.publishConfirm'))) return
    saveDraft(() => router.post(route('quality-form.publish', props.form.id), {}, {
        preserveScroll: true,
        onError: (errors) => design.setError('version', errors.version),
    }))
}

const openDraft = () => router.post(route('quality-form.draft.open', props.form.id), {}, {
    preserveScroll: true,
    onSuccess: loadDraft,
})

/* Preview values (never saved) */
const previewValues = ref({})
const previewField = (field) => ({
    ...field,
    spec_min: field.spec_min === '' ? null : field.spec_min,
    spec_max: field.spec_max === '' ? null : field.spec_max,
    target: field.target === '' ? null : field.target,
})

/* ---------- Info ---------- */
const showInfo = ref(false)
const info = useForm({
    code: props.form.code,
    name: props.form.name,
    description: props.form.description,
    document_id: props.form.document_id,
    department_id: props.form.department_id,
    is_active: props.form.is_active,
    procedure_ids: (props.form.procedures ?? []).map(p => p.id),
    /*Who may open each attached procedure, by document id: {mode: form|document|custom, user_ids, role_ids}*/
    procedure_access: Object.fromEntries((props.form.procedures ?? []).map(p => [p.id, {
        mode: p.pivot?.access_mode ?? 'form',
        user_ids: p.pivot?.allowed_user_ids ?? [],
        role_ids: p.pivot?.allowed_role_ids ?? [],
    }])),
})
/*A procedure added in the form starts open to everyone who can use the form*/
watch(() => info.procedure_ids, (ids) => {
    ids.forEach(id => { info.procedure_access[id] ??= {mode: 'form', user_ids: [], role_ids: []} })
}, {deep: true})
const accessModeOptions = computed(() => ['form', 'document', 'custom'].map(m => ({id: m, label: tm(`term.procedureAccessModes.${m}`)})))
const procedureLabel = (id) => procedureOptions.value.find(o => o.id === id)?.label ?? id
const saveInfo = () => info.put(route('quality-form.update', props.form.id), {onSuccess: () => showInfo.value = false})

/* ---------- Version viewer ---------- */
const shownVersion = ref(null)
const ruleText = (rule, fields) => {
    const field = (fields ?? []).find(f => f.key === rule.field)
    const op = operatorById.value[rule.operator]
    let value = ''
    if (op?.needs_value) {
        value = typeof rule.value === 'boolean' ? (rule.value ? tm('term.yes') : tm('term.no')) : `${rule.value} ${field?.unit ?? ''}`
    }
    return `${field?.label ?? rule.field} ${op?.symbol ?? rule.operator} ${value}`.trim()
}
const recipientText = (rule) => [
    ...props.users.filter(u => (rule.user_ids ?? []).includes(u.id)).map(u => u.name),
    ...props.roles.filter(r => (rule.role_ids ?? []).includes(r.id)).map(r => `${r.name} (rol)`),
    ...(rule.notify_point_manager ? [tm('term.notifyPointManager')] : []),
    ...(rule.open_problem ? [tm('term.openProblemShort')] : []),
].join(', ')
</script>

<template>
    <app-layout :title="`${form.code} · ${form.name}`" :sub-title="tm('title.formDesignerSub')">
        <template #actionArea>
            <audit-trail-button v-if="form?.id" model="quality-form" :id="form.id"/>
            <help-button :title="tm('title.designer')" :subtitle="tm('title.formDesignerSub')">
                <p><strong>Girilebilir aralık</strong> yazım hatalarını engeller (ör. yoğunluk için 0-5). Bu aralığın dışındaki değer kaydedilmez.</p>
                <p><strong>Tolerans</strong> ürün şartıdır (ör. 1,5-1,9). Dışındaki değer kaydedilir, ama kayıt "Uygunsuz" olur ve "tolerans dışındaysa" kuralları tetiklenir.</p>
                <p><strong>Kurallar</strong> bir değer koşulu sağladığında bildirim gönderir. Örnek: "Alçı yoğunluğu &lt; 1,5 ise kalite noktasının departman yöneticisine e-posta gönder".</p>
                <p>Yayınlama, bağlı dokümanın o anki onaylı revizyonunu sürüme kaydeder. Denetimde hangi formun hangi doküman revizyonuyla kullanıldığı buradan görülür.</p>
            </help-button>
            <simple-button color="neutral" @click="showInfo = true">
                <font-awesome-icon icon="pen" class="mr-2"/>
                <span v-text="tm('action.editInfo')"/>
            </simple-button>
            <simple-button type="route" :link="route('quality-form.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <!-- Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="rounded-xl bg-white dark:bg-slate-800 p-4 shadow-sm md:col-span-2">
                <div class="text-xs text-slate-400" v-text="tm('term.document')"/>
                <div class="font-semibold text-slate-700 dark:text-slate-200" v-text="`${form.document.code} - ${form.document.name}`"/>
                <div class="mt-1 text-sm" :class="approvedRevision ? 'text-emerald-600' : 'text-rose-600'"
                     v-text="approvedRevision ? `${tm('term.approvedRevision')}: Rev. ${approvedRevision.version}` : tm('term.noApprovedRevision')"/>
                <p v-if="form.description" class="mt-2 text-sm text-slate-500" v-text="form.description"/>
                <div class="mt-3 text-xs text-slate-400" v-text="tm('term.procedures')"/>
                <div v-if="form.procedures?.length" class="flex flex-wrap gap-1 mt-1">
                    <span v-for="p in form.procedures" :key="p.id" class="rounded bg-violet-100 text-violet-700 px-2 py-0.5 text-xs"
                          :title="tm(`term.procedureAccessModes.${p.pivot?.access_mode ?? 'form'}`)">
                        <font-awesome-icon v-if="(p.pivot?.access_mode ?? 'form') !== 'form'" icon="lock" class="mr-1"/>{{ `${p.document_type?.name ? p.document_type.name + ': ' : ''}${p.code} ${p.name}` }}
                    </span>
                </div>
                <div v-else class="text-xs text-slate-500 mt-1" v-text="tm('term.noProceduresAssigned')"/>
            </div>
            <div class="rounded-xl bg-white dark:bg-slate-800 p-4 shadow-sm">
                <div class="text-xs text-slate-400" v-text="tm('term.currentVersion')"/>
                <div class="text-2xl font-bold text-slate-700 dark:text-slate-200" v-text="current ? `v${current.version}` : '-'"/>
                <div v-if="current" class="text-xs text-slate-400" v-text="`${format.dateTime(current.published_at)} · ${current.publisher ?? ''}`"/>
                <div class="text-xs mt-1" :class="form.is_active ? 'text-emerald-600' : 'text-slate-400'"
                     v-text="form.is_active ? tm('term.active') : tm('term.passive')"/>
            </div>
            <div class="rounded-xl bg-white dark:bg-slate-800 p-4 shadow-sm">
                <div class="text-xs text-slate-400" v-text="tm('term.points')"/>
                <div v-if="form.quality_points.length" class="flex flex-wrap gap-1 mt-1">
                    <span v-for="p in form.quality_points" :key="p.id" class="rounded bg-sky-100 text-sky-700 px-2 py-0.5 text-xs" v-text="`${p.code} ${p.name}`"/>
                </div>
                <div v-else class="text-sm text-slate-400">-</div>
                <div class="text-xs text-slate-400 mt-2" v-text="`${tm('term.measurementsCount')}: ${form.measurements_count}`"/>
            </div>
        </div>

        <!-- Designer -->
        <div v-if="draft" class="grid grid-cols-1 xl:grid-cols-5 gap-6">
            <div class="xl:col-span-3 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-700 dark:text-slate-200">
                        {{ tm('title.designer') }}
                        <span class="ml-2 rounded bg-amber-100 text-amber-700 px-2 py-0.5 text-xs" v-text="`v${draft.version} ${tm('term.draft')}`"/>
                    </h2>
                    <simple-button color="blue" @click="addField">
                        <font-awesome-icon icon="plus" class="mr-2"/>
                        <span v-text="tm('action.addField')"/>
                    </simple-button>
                </div>

                <p v-if="!design.fields.length" class="rounded-lg bg-slate-50 dark:bg-slate-800 p-4 text-sm text-slate-500" v-text="tm('term.noFields')"/>

                <div v-for="(field, i) in design.fields" :key="`f${i}`" class="rounded-xl bg-white dark:bg-slate-800 shadow-sm p-4">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-mono text-slate-400" v-text="`${i + 1}. ${field.key || '…'}`"/>
                        <div class="flex gap-1">
                            <button type="button" class="px-2 text-slate-400 hover:text-slate-700" @click="moveField(i, -1)">
                                <font-awesome-icon icon="arrow-up"/>
                            </button>
                            <button type="button" class="px-2 text-slate-400 hover:text-slate-700" @click="moveField(i, 1)">
                                <font-awesome-icon icon="arrow-down"/>
                            </button>
                            <button type="button" class="px-2 text-rose-400 hover:text-rose-600" @click="removeField(i)">
                                <font-awesome-icon icon="trash"/>
                            </button>
                        </div>
                    </div>
                    <Form full-size>
                        <FormSection bg-less grid>
                            <input-group class="col-span-6" :label="tm('term.label')" :errors="err(`fields.${i}.label`)">
                                <text-input v-model="field.label" @update:model-value="onLabel(field)"/>
                            </input-group>
                            <input-group class="col-span-4" :label="tm('term.type')" :errors="err(`fields.${i}.type`)">
                                <select-input v-model="field.type" :options="fieldTypes"/>
                            </input-group>
                            <input-group class="col-span-2" :label="tm('term.required')">
                                <switch-input v-model="field.required"/>
                            </input-group>

                            <template v-if="field.type === 'number'">
                                <input-group class="col-span-3" :label="tm('term.unit')">
                                    <text-input v-model="field.unit" placeholder="g/cm³"/>
                                </input-group>
                                <input-group class="col-span-3" :label="tm('term.specMin')" :errors="err(`fields.${i}.spec_min`)">
                                    <text-input v-model="field.spec_min" input-type="number" step="any"/>
                                </input-group>
                                <input-group class="col-span-3" :label="tm('term.specMax')" :errors="err(`fields.${i}.spec_max`)">
                                    <text-input v-model="field.spec_max" input-type="number" step="any"/>
                                </input-group>
                                <input-group class="col-span-3" :label="tm('term.target')">
                                    <text-input v-model="field.target" input-type="number" step="any"/>
                                </input-group>
                                <p class="col-span-12 text-xs text-slate-400" v-text="tm('term.specHint')"/>
                                <input-group class="col-span-3" :label="tm('term.min')" :errors="err(`fields.${i}.min`)">
                                    <text-input v-model="field.min" input-type="number" step="any"/>
                                </input-group>
                                <input-group class="col-span-3" :label="tm('term.max')" :errors="err(`fields.${i}.max`)">
                                    <text-input v-model="field.max" input-type="number" step="any"/>
                                </input-group>
                                <p class="col-span-6 self-end text-xs text-slate-400" v-text="tm('term.rangeHint')"/>
                            </template>

                            <input-group v-if="field.type === 'select'" class="col-span-12" :label="tm('term.options')" :errors="err(`fields.${i}.options`)">
                                <text-list-input v-model="field.options"/>
                            </input-group>

                            <input-group class="col-span-12" :label="tm('term.help')">
                                <text-input v-model="field.help"/>
                            </input-group>
                        </FormSection>
                    </Form>
                </div>

                <!-- Rules -->
                <div class="flex items-center justify-between mt-4">
                    <h2 class="text-lg font-semibold text-slate-700 dark:text-slate-200" v-text="tm('title.rules')"/>
                    <simple-button color="blue" @click="addRule">
                        <font-awesome-icon icon="plus" class="mr-2"/>
                        <span v-text="tm('action.addRule')"/>
                    </simple-button>
                </div>
                <p v-if="!design.rules.length" class="rounded-lg bg-slate-50 dark:bg-slate-800 p-4 text-sm text-slate-500" v-text="tm('term.noRules')"/>

                <div v-for="(rule, i) in design.rules" :key="`r${i}`" class="rounded-xl bg-white dark:bg-slate-800 shadow-sm p-4 border-l-4 border-amber-400">
                    <div class="flex justify-end">
                        <button type="button" class="px-2 text-rose-400 hover:text-rose-600" @click="design.rules.splice(i, 1)">
                            <font-awesome-icon icon="trash"/>
                        </button>
                    </div>
                    <Form full-size>
                        <FormSection bg-less grid>
                            <input-group class="col-span-12" :label="tm('term.ruleName')">
                                <text-input v-model="rule.name" placeholder="Düşük yoğunluk uyarısı"/>
                            </input-group>
                            <input-group class="col-span-5" :label="tm('term.field')" :errors="err(`rules.${i}.field`)">
                                <select-input v-model="rule.field" :options="fieldOptions"/>
                            </input-group>
                            <input-group class="col-span-4" :label="tm('term.operator')" :errors="err(`rules.${i}.operator`)">
                                <select-input v-model="rule.operator" :options="operatorOptionsFor(rule)"/>
                            </input-group>
                            <input-group v-if="operatorById[rule.operator]?.needs_value" class="col-span-3" :label="tm('term.value')" :errors="err(`rules.${i}.value`)">
                                <select-input v-if="fieldByKey(rule.field)?.type === 'boolean'" v-model="rule.value"
                                              :options="[{id: true, label: tm('term.yes')}, {id: false, label: tm('term.no')}]"/>
                                <select-input v-else-if="fieldByKey(rule.field)?.type === 'select'" v-model="rule.value"
                                              :options="(fieldByKey(rule.field)?.options ?? []).map(o => ({id: o, label: o}))"/>
                                <text-input v-else v-model="rule.value"/>
                            </input-group>

                            <input-group class="col-span-6" :label="tm('term.users')" :errors="err(`rules.${i}.user_ids`)">
                                <multi-select-input v-model="rule.user_ids" :options="userOptions" searchable/>
                            </input-group>
                            <input-group class="col-span-6" :label="tm('term.roles')">
                                <multi-select-input v-model="rule.role_ids" :options="roleOptions"/>
                            </input-group>
                            <input-group class="col-span-4" :label="tm('term.notifyPointManager')">
                                <switch-input v-model="rule.notify_point_manager"/>
                            </input-group>
                            <input-group class="col-span-2" :label="tm('term.sendMail')">
                                <switch-input v-model="rule.send_mail"/>
                            </input-group>
                            <input-group class="col-span-3" :label="tm('term.openProblem')">
                                <switch-input v-model="rule.open_problem"/>
                            </input-group>
                            <input-group class="col-span-3" :label="tm('term.priority')">
                                <select-input v-model="rule.priority" :options="priorityOptions"/>
                            </input-group>
                            <input-group class="col-span-12" :label="tm('term.message')">
                                <text-input v-model="rule.message" placeholder="Hattı durdurun, kalite birimine haber verin."/>
                            </input-group>
                        </FormSection>
                    </Form>
                </div>

                <!-- Save / publish -->
                <div class="rounded-xl bg-white dark:bg-slate-800 shadow-sm p-4">
                    <Form full-size>
                        <FormSection bg-less grid>
                            <input-group class="col-span-12" :label="tm('term.changeNote')" :errors="err('change_note')">
                                <text-area-input v-model="design.change_note"/>
                                <p class="text-xs text-slate-400 mt-1" v-text="tm('term.changeNoteHint')"/>
                            </input-group>
                        </FormSection>
                    </Form>
                    <p v-if="design.errors.version" class="text-sm text-rose-600 mb-2" v-text="design.errors.version"/>
                    <div class="flex justify-end gap-2 mt-2">
                        <simple-button color="neutral" @click="saveDraft" :loading="design.processing">
                            <font-awesome-icon icon="floppy-disk" class="mr-2"/>
                            <span v-text="tm('action.saveDraft')"/>
                        </simple-button>
                        <simple-button v-if="approvedRevision && design.fields.length" color="green" @click="publish">
                            <font-awesome-icon icon="paper-plane" class="mr-2"/>
                            <span v-text="tm('action.publish')"/>
                        </simple-button>
                    </div>
                </div>
            </div>

            <!-- Live preview -->
            <div class="xl:col-span-2">
                <div class="sticky top-4 rounded-xl bg-slate-50 dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-700 p-4">
                    <h3 class="font-semibold text-slate-600 dark:text-slate-300 mb-4" v-text="tm('title.preview')"/>
                    <div class="flex flex-col gap-4">
                        <template v-for="(field, i) in design.fields" :key="`p${i}`">
                            <field-input v-if="field.label" :field="previewField(field)" v-model="previewValues[field.key || i]"/>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- No draft: published version, read-only -->
        <div v-else class="rounded-xl bg-white dark:bg-slate-800 shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-slate-500" v-text="tm('term.readOnlyVersion')"/>
                <simple-button color="green" @click="openDraft">
                    <font-awesome-icon icon="code-branch" class="mr-2"/>
                    <span v-text="tm('action.newVersion')"/>
                </simple-button>
            </div>
            <div v-if="current" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <field-input v-for="field in current.fields" :key="field.key" :field="field" v-model="previewValues[field.key]"/>
            </div>
        </div>

        <!-- Versions -->
        <div class="mt-8 rounded-xl bg-white dark:bg-slate-800 shadow-sm overflow-x-auto">
            <h2 class="px-4 pt-4 text-lg font-semibold text-slate-700 dark:text-slate-200" v-text="tm('title.versions')"/>
            <table class="w-full text-sm mt-2">
                <thead class="bg-slate-50 dark:bg-slate-900 text-slate-500 text-left">
                <tr>
                    <th class="px-4 py-2" v-text="tm('term.version')"/>
                    <th class="px-4 py-2" v-text="tm('term.status')"/>
                    <th class="px-4 py-2" v-text="tm('term.createdBy')"/>
                    <th class="px-4 py-2" v-text="tm('term.publishedAt')"/>
                    <th class="px-4 py-2" v-text="tm('term.documentRevision')"/>
                    <th class="px-4 py-2" v-text="tm('term.changeNote')"/>
                    <th class="px-4 py-2"/>
                </tr>
                </thead>
                <tbody>
                <tr v-for="v in versions" :key="v.id" class="border-t border-slate-100 dark:border-slate-700">
                    <td class="px-4 py-2 font-semibold" v-text="`v${v.version}`"/>
                    <td class="px-4 py-2">
                        <span class="rounded px-2 py-0.5 text-xs"
                              :class="{
                                  'bg-emerald-100 text-emerald-700': v.status === 'published',
                                  'bg-amber-100 text-amber-700': v.status === 'draft',
                                  'bg-slate-100 text-slate-500': v.status === 'retired',
                              }"
                              v-text="tm(`term.versionStatuses.${v.status}`)"/>
                    </td>
                    <td class="px-4 py-2" v-text="v.creator ?? '-'"/>
                    <td class="px-4 py-2" v-text="v.published_at ? `${format.dateTime(v.published_at)} · ${v.publisher ?? ''}` : '-'"/>
                    <td class="px-4 py-2" v-text="v.document_revision != null ? `Rev. ${v.document_revision}` : '-'"/>
                    <td class="px-4 py-2 text-slate-500" v-text="v.change_note ?? '-'"/>
                    <td class="px-4 py-2 text-right">
                        <button type="button" class="text-sky-600 hover:underline" @click="shownVersion = v" v-text="tm('action.showVersion')"/>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

        <teleport to="body">
            <Modal v-model="showInfo" :header="tm('title.formInfo')" closeable close-button>
                <Form full-size>
                    <FormSection bg-less grid>
                        <input-group class="col-span-4" :label="tm('term.code')" :errors="info.errors.code ? [{$message: info.errors.code}] : []">
                            <text-input v-model="info.code"/>
                        </input-group>
                        <input-group class="col-span-8" :label="tm('term.name')" :errors="info.errors.name ? [{$message: info.errors.name}] : []">
                            <text-input v-model="info.name"/>
                        </input-group>
                        <input-group class="col-span-12" :label="tm('term.document')">
                            <select-input v-model="info.document_id" :options="documentOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-12" :label="tm('term.procedures')"
                                     :errors="info.errors.procedure_ids ? [{$message: info.errors.procedure_ids}] : []">
                            <multi-select-input v-model="info.procedure_ids" :options="procedureOptions" searchable/>
                            <p class="text-xs text-slate-400 mt-1" v-text="tm('term.proceduresHint')"/>
                        </input-group>
                        <!--Who may open each procedure-->
                        <div v-for="id in info.procedure_ids" :key="id" class="col-span-12 rounded-lg border border-slate-200 dark:border-slate-700 p-3 flex flex-col gap-2">
                            <div class="text-sm font-medium" v-text="procedureLabel(id)"/>
                            <input-group :label="tm('term.procedureAccess')" :errors="info.errors[`procedure_access.${id}.user_ids`] ? [{$message: info.errors[`procedure_access.${id}.user_ids`]}] : []">
                                <select-input v-model="info.procedure_access[id].mode" :options="accessModeOptions"/>
                                <p class="text-xs text-slate-400 mt-1" v-text="tm(`term.procedureAccessHints.${info.procedure_access[id].mode}`)"/>
                            </input-group>
                            <div v-if="info.procedure_access[id].mode === 'custom'" class="grid grid-cols-2 gap-2">
                                <input-group :label="tm('term.users')">
                                    <multi-select-input v-model="info.procedure_access[id].user_ids" :options="userOptions" searchable/>
                                </input-group>
                                <input-group :label="tm('term.roles')">
                                    <multi-select-input v-model="info.procedure_access[id].role_ids" :options="roleOptions"/>
                                </input-group>
                            </div>
                        </div>
                        <input-group class="col-span-8" :label="tm('term.department')">
                            <select-input v-model="info.department_id" :options="departmentOptions" searchable/>
                        </input-group>
                        <input-group class="col-span-4" :label="tm('term.active')">
                            <switch-input v-model="info.is_active"/>
                        </input-group>
                        <input-group class="col-span-12" :label="tm('term.description')">
                            <text-area-input v-model="info.description"/>
                        </input-group>
                    </FormSection>
                </Form>
                <template #footer>
                    <SimpleButton :label="t('action.update')" color="green" @click="saveInfo" :loading="info.processing"/>
                </template>
            </Modal>

            <Modal :model-value="!!shownVersion" @update:model-value="shownVersion = null" closeable close-button
                   :header="shownVersion ? `v${shownVersion.version} · ${tm(`term.versionStatuses.${shownVersion.status}`)}` : ''">
                <div v-if="shownVersion" class="flex flex-col gap-4">
                    <field-input v-for="field in shownVersion.fields" :key="field.key" :field="field" :model-value="null"/>
                    <div v-if="shownVersion.rules.length">
                        <h3 class="font-semibold mb-2" v-text="tm('title.rules')"/>
                        <ul class="text-sm list-disc pl-5 space-y-1">
                            <li v-for="rule in shownVersion.rules" :key="rule.key">
                                <b v-text="ruleText(rule, shownVersion.fields)"/> → {{ recipientText(rule) }}
                                <span v-if="rule.send_mail" class="text-slate-400"> (+ e-posta)</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </Modal>
        </teleport>
    </app-layout>
</template>

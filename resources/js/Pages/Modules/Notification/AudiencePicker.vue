<script setup>
/*
 * Who receives a notification: everyone / my department / chosen departments
 * and people / a saved list, minus excluded departments and people.
 * Shows a live count of the resolved audience and saves the choice as a list.
 */
import {computed, ref, watch} from "vue";
import {router} from "@inertiajs/vue3";
import axios from "axios";
import InputGroup from "@/Components/Form/InputGroup.vue";
import TextInput from "@/Components/Form/TextInput.vue";
import SelectInput from "@/Components/Form/SelectInput.vue";
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Translates from "./translates";

const {t, tm} = Translates();

const model = defineModel({type: Object, required: true})

const props = defineProps({
    audience: {type: Object, required: true},
    error: {type: String, default: null},
})

const userOptions = computed(() => props.audience.users.map(u => ({id: u.id, label: u.name})))
const departmentOptions = computed(() => props.audience.departments.map(d => ({id: d.id, label: d.name})))
const listOptions = computed(() => (props.audience.lists ?? []).map(l => ({id: l.id, label: l.name})))

const modes = computed(() => [
    {id: 'all', icon: 'users', label: props.audience.all ? tm('audience.all') : tm('audience.allTeam'), hint: tm('audience.allHint')},
    {id: 'my_department', icon: 'building', label: tm('audience.myDepartment'), hint: tm('audience.myDepartmentHint')},
    {id: 'custom', icon: 'list-check', label: tm('audience.custom'), hint: tm('audience.customHint')},
    ...(listOptions.value.length ? [{id: 'list', icon: 'bookmark', label: tm('audience.list'), hint: tm('audience.listHint')}] : []),
])

const showExclusions = ref(model.value.exclude_department_ids.length > 0 || model.value.exclude_user_ids.length > 0)

/* Live count of who the current choice reaches */
const preview = ref({count: null, names: [], error: null, loading: false})
let timer = null
const refreshPreview = () => {
    clearTimeout(timer)
    timer = setTimeout(async () => {
        preview.value.loading = true
        try {
            const {data} = await axios.post(route('notification.sent.preview'), {audience: model.value})
            preview.value = {count: data.count, names: data.names ?? [], error: data.error ?? null, loading: false}
        } catch (e) {
            preview.value = {count: null, names: [], error: null, loading: false}
        }
    }, 350)
}
watch(model, refreshPreview, {deep: true, immediate: true})

/* Save the current choice as a named list */
const listName = ref('')
const savingList = ref(false)
const saveList = () => {
    if (!listName.value.trim()) return
    savingList.value = true
    router.post(route('notification.sent.lists.store'), {name: listName.value, audience: {...model.value, mode: model.value.mode}}, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => listName.value = '',
        onFinish: () => savingList.value = false,
    })
}
const deleteList = (id) => {
    if (!confirm(tm('audience.deleteListConfirm'))) return
    router.delete(route('notification.sent.lists.destroy', id), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            if (model.value.list_id === id) model.value.list_id = null
        },
    })
}
</script>

<template>
    <div class="col-span-12 space-y-3">
        <p class="text-sm font-medium" v-text="tm('audience.whoReceives')"/>

        <!-- Mode -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2">
            <button v-for="m in modes" :key="m.id" type="button"
                    class="text-left rounded-lg border p-3 transition"
                    :class="model.mode === m.id
                        ? 'border-sky-500 bg-sky-50 dark:bg-sky-900/30 ring-1 ring-sky-500'
                        : 'border-slate-200 dark:border-slate-600 hover:border-sky-300'"
                    @click="model.mode = m.id">
                <font-awesome-icon :icon="m.icon" class="mr-1.5" :class="model.mode === m.id ? 'text-sky-600' : 'text-slate-400'"/>
                <span class="text-sm font-medium" v-text="m.label"/>
                <p class="text-xs text-slate-400 mt-1" v-text="m.hint"/>
            </button>
        </div>

        <!-- Custom: departments and/or people -->
        <div v-if="model.mode === 'custom'" class="grid grid-cols-12 gap-3">
            <input-group class="col-span-12 md:col-span-6" labelFor="department_ids" :label="tm('term.departments')">
                <multi-select-input v-model="model.department_ids" :options="departmentOptions"/>
                <p class="text-xs text-slate-400 mt-1" v-text="tm('term.departmentsHint')"/>
            </input-group>
            <input-group class="col-span-12 md:col-span-6" labelFor="user_ids" :label="tm('term.people')">
                <multi-select-input v-model="model.user_ids" :options="userOptions"/>
                <p class="text-xs text-slate-400 mt-1" v-text="tm('audience.peopleHint')"/>
            </input-group>
        </div>

        <!-- Saved list -->
        <div v-if="model.mode === 'list'" class="space-y-2">
            <input-group labelFor="list_id" :label="tm('audience.list')">
                <select-input v-model="model.list_id" :options="listOptions"/>
            </input-group>
            <div class="flex flex-wrap gap-2">
                <span v-for="l in listOptions" :key="l.id"
                      class="inline-flex items-center gap-1 text-xs rounded-full bg-slate-100 dark:bg-slate-600 px-2 py-1">
                    {{ l.label }}
                    <button type="button" class="text-slate-400 hover:text-rose-600" :title="tm('audience.deleteList')"
                            @click="deleteList(l.id)">
                        <font-awesome-icon icon="xmark"/>
                    </button>
                </span>
            </div>
        </div>

        <!-- Exclusions -->
        <div>
            <button type="button" class="text-sm text-sky-600 hover:underline" @click="showExclusions = !showExclusions">
                <font-awesome-icon :icon="showExclusions ? 'chevron-up' : 'chevron-down'" class="mr-1"/>
                {{ tm('audience.exclusions') }}
                <span v-if="model.exclude_department_ids.length + model.exclude_user_ids.length"
                      class="ml-1 text-xs rounded-full bg-rose-100 text-rose-700 px-2"
                      v-text="model.exclude_department_ids.length + model.exclude_user_ids.length"/>
            </button>
            <div v-if="showExclusions" class="grid grid-cols-12 gap-3 mt-2">
                <input-group class="col-span-12 md:col-span-6" labelFor="exclude_department_ids" :label="tm('audience.excludeDepartments')">
                    <multi-select-input v-model="model.exclude_department_ids" :options="departmentOptions"/>
                </input-group>
                <input-group class="col-span-12 md:col-span-6" labelFor="exclude_user_ids" :label="tm('audience.excludePeople')">
                    <multi-select-input v-model="model.exclude_user_ids" :options="userOptions"/>
                </input-group>
            </div>
        </div>

        <!-- Live count -->
        <div class="rounded-lg px-3 py-2 text-sm flex flex-wrap items-center gap-2"
             :class="(error || preview.error || preview.count === 0) ? 'bg-rose-50 text-rose-700 dark:bg-rose-900/30' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30'">
            <font-awesome-icon :icon="preview.loading ? 'spinner' : 'users'" :spin="preview.loading"/>
            <template v-if="error || preview.error">
                <span v-text="error || preview.error"/>
            </template>
            <template v-else-if="preview.count !== null">
                <span class="font-semibold" v-text="t('audience.reaches', {count: preview.count})"/>
                <span v-if="preview.names.length" class="text-xs opacity-80">
                    {{ preview.names.join(', ') }}<template v-if="preview.count > preview.names.length">, …</template>
                </span>
            </template>
        </div>

        <!-- Save as list -->
        <div v-if="model.mode !== 'list'" class="flex items-end gap-2">
            <input-group class="flex-1" labelFor="list_name" :label="tm('audience.saveAsList')">
                <text-input v-model="listName" :placeholder="tm('audience.listNamePlaceholder')"/>
            </input-group>
            <simple-button color="neutral" :disabled="!listName.trim()" :loading="savingList" @click="saveList">
                <font-awesome-icon icon="floppy-disk" class="mr-1"/>
                <span v-text="tm('audience.save')"/>
            </simple-button>
        </div>
    </div>
</template>

<script setup>
/*
 * Who can see and edit this document, and why: its maker, administrators, the authorities of its type, the members of its
 * distribution points and the people named for this document alone. The people who manage the document name people for it
 * (to see, or to see and edit) and can close it to everyone else.
 */
import {computed, ref, watch} from "vue";
import axios from "axios";
import SelectInput from "@/Components/Form/SelectInput.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Badge from "@/Components/Badge/Badge.vue";
import Translates from "../translates";

const {t} = Translates();

const props = defineProps({
    documentId: {type: Number, required: true},
    canManage: {type: Boolean, default: false},
})

const open = ref(false)
const loading = ref(false)
const error = ref('')
const data = ref(null)

const person = ref(null)
const level = ref('view')

const apply = (response) => { data.value = response.data; error.value = '' }
const fail = (e) => { error.value = e.response?.data?.message ?? t('access.failed') }

const load = () => {
    loading.value = true
    return axios.get(route('document-access.index', props.documentId)).then(apply).catch(fail).finally(() => loading.value = false)
}
watch(open, (value) => { if (value && !data.value) load() })

const people = computed(() => data.value?.people ?? [])
const named = computed(() => people.value.filter((p) => p.named))
/*People who can be named: not those already named for the document*/
const candidates = computed(() => (data.value?.candidates ?? []).filter((c) => !named.value.some((p) => p.id === c.id)))

const add = () => {
    if (!person.value) return
    axios.post(route('document-access.store', props.documentId), {user_id: person.value, can_edit: level.value === 'edit'})
        .then((r) => { apply(r); person.value = null; level.value = 'view' }).catch(fail)
}
const remove = (p) => axios.delete(route('document-access.destroy', p.access_id)).then(apply).catch(fail)
const restrict = (restricted) => axios.put(route('document-access.restrict', props.documentId), {restricted}).then(apply).catch(fail)

</script>

<template>
    <div class="mt-4 border-t border-slate-200 pt-3 dark:border-slate-700">
        <button type="button" class="flex w-full items-center justify-between gap-2 text-left" @click="open = !open">
            <h5 class="text-xs font-semibold uppercase tracking-wide text-slate-400" v-text="t('access.title')"></h5>
            <span class="text-xs text-slate-500">{{ open ? t('access.hide') : t('access.show') }}</span>
        </button>

        <div v-if="open" class="mt-2 flex flex-col gap-3 text-sm">
            <p v-if="loading && !data" class="text-slate-500" v-text="t('access.loading')"></p>
            <p v-if="error" class="text-red-600" v-text="error"></p>

            <template v-if="data">
                <p class="text-xs text-slate-500" v-text="t('access.info')"></p>

                <label v-if="data.can_manage" class="flex items-start gap-2">
                    <input type="checkbox" class="mt-0.5 rounded border-slate-300" :checked="data.restricted" @change="restrict($event.target.checked)"/>
                    <span>
                        <span class="font-medium" v-text="t('access.restricted')"></span>
                        <span class="block text-xs text-slate-500" v-text="t('access.restrictedHelp')"></span>
                    </span>
                </label>
                <Badge v-else-if="data.restricted" color="orange">{{ t('access.restrictedBadge') }}</Badge>

                <div v-if="data.can_manage" class="flex flex-wrap items-end gap-2">
                    <div class="min-w-[14rem] flex-1">
                        <SelectInput v-model="person" :options="candidates" searchable optionLabel="name" :selectText="t('access.selectPerson')"/>
                    </div>
                    <select v-model="level" class="h-9 rounded-lg border-slate-300 text-sm dark:border-slate-600 dark:bg-slate-900/30">
                        <option value="view">{{ t('access.levelView') }}</option>
                        <option value="edit">{{ t('access.levelEdit') }}</option>
                    </select>
                    <SimpleButton :label="t('access.add')" size="slim" :disabled="!person" @click="add"/>
                </div>

                <div class="overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 dark:bg-slate-800">
                        <tr><th class="p-2">{{ t('access.colPerson') }}</th><th class="p-2">{{ t('access.colReason') }}</th><th class="p-2">{{ t('access.colLevel') }}</th><th v-if="data.can_manage" class="p-2"></th></tr>
                        </thead>
                        <tbody>
                        <tr v-for="p in people" :key="p.id" class="border-t border-slate-100 dark:border-slate-700">
                            <td class="p-2 font-medium">{{ p.name }}</td>
                            <td class="p-2"><span v-for="reason in p.reasons" :key="reason" class="mr-1 inline-block rounded bg-slate-100 px-1.5 py-0.5 dark:bg-slate-700">{{ reason }}</span></td>
                            <td class="p-2">{{ p.can_edit ? t('access.canEdit') : t('access.canView') }}</td>
                            <td v-if="data.can_manage" class="p-2 text-right">
                                <button v-if="p.access_id" type="button" class="text-rose-600 hover:text-rose-800" @click="remove(p)">{{ t('access.remove') }}</button>
                            </td>
                        </tr>
                        <tr v-if="!people.length"><td colspan="4" class="p-3 text-center text-slate-400">{{ t('access.nobody') }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-slate-400" v-text="t('access.count', {count: people.length})"></p>
            </template>
        </div>
    </div>
</template>

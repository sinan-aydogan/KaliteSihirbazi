<script setup>
/* One audit entry's field changes: old → new, collapsed after a few rows. */
import {computed, ref} from "vue";
import {useI18n} from "vue-i18n";

const {t} = useI18n();
const props = defineProps({
    entry: {type: Object, required: true},
    limit: {type: Number, default: 6},
})

const expanded = ref(false)
const rows = computed(() => expanded.value ? props.entry.changes : props.entry.changes.slice(0, props.limit))
const hidden = computed(() => props.entry.changes.length - rows.value.length)
const onlyNew = computed(() => ['created'].includes(props.entry.event))
const show = (change, value) => {
    if (value === null || value === undefined || value === '') return '—'
    return change.kind === 'datetime' ? new Date(value).toLocaleString('tr-TR') : value
}
const onlyOld = computed(() => ['deleted', 'trashed'].includes(props.entry.event))
</script>

<template>
    <div v-if="entry.changes.length" class="text-sm">
        <table class="w-full table-fixed">
            <tbody>
            <tr v-for="c in rows" :key="c.field" class="border-t border-slate-100 dark:border-slate-700 align-top">
                <td class="w-1/4 py-1 pr-2 text-slate-500" v-text="c.label"/>
                <td v-if="onlyNew" class="py-1 break-words" colspan="2" v-text="show(c, c.new)"/>
                <td v-else-if="onlyOld" class="py-1 break-words line-through text-slate-400" colspan="2" v-text="show(c, c.old)"/>
                <template v-else>
                    <td class="py-1 pr-2 break-words text-rose-600/80 dark:text-rose-300 line-through decoration-rose-300" v-text="show(c, c.old)"/>
                    <td class="py-1 break-words text-emerald-700 dark:text-emerald-300" v-text="show(c, c.new)"/>
                </template>
            </tr>
            </tbody>
        </table>
        <button v-if="hidden > 0" type="button" class="mt-1 text-xs text-sky-600 hover:underline" @click="expanded = true"
                v-text="t('auditTrail.moreFields', {count: hidden})"/>
    </div>
    <p v-if="entry.reason" class="mt-1 text-xs text-slate-500">
        <b v-text="`${t('auditTrail.reason')}: `"/>{{ entry.reason }}
    </p>
</template>

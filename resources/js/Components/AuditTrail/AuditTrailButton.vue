<script setup>
/**
 * "Kayıt Geçmişi" button for detail pages: opens the record's audit trail
 * (its own changes and those of its child records) in a modal.
 * Usage: <audit-trail-button model="capa" :id="capa.id"/>  (model = alias in config/audit.php)
 */
import {ref} from "vue";
import axios from "axios";
import {useI18n} from "vue-i18n";
import Modal from "@/Components/Modal/Modal.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import AuditTrailChanges from "./AuditTrailChanges.vue";

const {t} = useI18n();
const props = defineProps({
    model: {type: String, required: true},
    id: {type: [Number, String], required: true},
})

const show = ref(false)
const entries = ref([])
const page = ref(1)
const hasMore = ref(false)
const loading = ref(false)
const error = ref(false)

const load = async (reset = false) => {
    if (reset) {
        page.value = 1
        entries.value = []
    }
    loading.value = true
    error.value = false
    try {
        const {data} = await axios.get(route('audit-trail.show', {model: props.model, id: props.id}), {params: {page: page.value}})
        entries.value.push(...data.data)
        hasMore.value = data.has_more
        page.value++
    } catch {
        error.value = true
    } finally {
        loading.value = false
    }
}

const open = () => {
    show.value = true
    load(true)
}

const formatDate = (value) => value ? new Date(value).toLocaleString('tr-TR') : '-'
const eventColor = (event) => ({
    created: 'bg-emerald-100 text-emerald-700',
    deleted: 'bg-rose-100 text-rose-700',
    trashed: 'bg-rose-100 text-rose-700',
}[event] ?? 'bg-sky-100 text-sky-700')
</script>

<template>
    <simple-button color="neutral" @click="open">
        <font-awesome-icon icon="clock-rotate-left" class="mr-2"/>
        <span v-text="t('auditTrail.button')"/>
    </simple-button>

    <teleport to="body">
        <Modal v-model="show" :header="t('auditTrail.title')" :sub-header="t('auditTrail.subTitle')" closeable close-button max-width="3xl">
            <div class="flex flex-col gap-3 max-h-[70vh] overflow-y-auto pr-1">
                <p v-if="error" class="text-rose-600 text-sm" v-text="t('auditTrail.loadError')"/>
                <p v-else-if="!loading && !entries.length" class="text-slate-400 text-sm py-6 text-center" v-text="t('auditTrail.empty')"/>

                <div v-for="entry in entries" :key="entry.id" class="rounded-lg border border-slate-200 dark:border-slate-700 p-3">
                    <div class="flex flex-wrap items-center gap-2 text-sm">
                        <span class="rounded px-2 py-0.5 text-xs font-medium" :class="eventColor(entry.event)" v-text="entry.event_label"/>
                        <span v-if="entry.is_child" class="rounded bg-slate-100 dark:bg-slate-700 px-2 py-0.5 text-xs"
                              v-text="`${entry.model_label} #${entry.record_id}`"/>
                        <span class="font-semibold" v-text="entry.user ?? '-'"/>
                        <span class="ml-auto text-xs text-slate-400" v-text="formatDate(entry.created_at)"/>
                    </div>
                    <audit-trail-changes class="mt-2" :entry="entry"/>
                </div>

                <div class="text-center">
                    <font-awesome-icon v-if="loading" icon="spinner" spin class="text-slate-400"/>
                    <button v-else-if="hasMore" type="button" class="text-sm text-sky-600 hover:underline" @click="load()"
                            v-text="t('auditTrail.loadMore')"/>
                </div>
            </div>
        </Modal>
    </teleport>
</template>

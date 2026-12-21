<script setup>
/**
 * Full-screen viewer for a form's procedures / work instructions on the
 * terminal. Each document is a tab; previewable files (PDF, image, text)
 * open inside the screen, others can be downloaded.
 */
import {computed, ref, watch} from "vue";
import Translates from "../translates";

const {tm} = Translates();

const props = defineProps({
    procedures: {type: Array, default: () => []},
    title: {type: String, default: ''},
})
const show = defineModel({type: Boolean, default: false})

const activeId = ref(null)
watch(show, (open) => {
    if (open && !props.procedures.some(p => p.id === activeId.value)) {
        activeId.value = props.procedures.find(p => p.available)?.id ?? props.procedures[0]?.id ?? null
    }
})
const active = computed(() => props.procedures.find(p => p.id === activeId.value))

const kind = (p) => {
    const mime = p?.mime ?? ''
    if (mime === 'application/pdf' || mime.startsWith('text/')) return 'frame'
    if (mime.startsWith('image/')) return 'image'
    return 'other'
}
const downloadUrl = (p) => `${p.url}${p.url.includes('?') ? '&' : '?'}download=1`
</script>

<template>
    <teleport to="body">
        <div v-if="show" class="fixed inset-0 z-50 flex flex-col bg-slate-900/80 p-2 sm:p-4" @keydown.esc="show = false">
            <div class="flex flex-col flex-1 min-h-0 rounded-2xl bg-white dark:bg-slate-800 overflow-hidden shadow-xl">
                <!-- Header -->
                <div class="flex items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-700 px-4 py-3">
                    <div class="min-w-0">
                        <div class="text-xs text-slate-400" v-text="title"/>
                        <div class="text-lg font-bold truncate" v-text="tm('term.procedures')"/>
                    </div>
                    <button type="button" @click="show = false"
                            class="shrink-0 rounded-xl bg-slate-100 dark:bg-slate-700 px-5 py-3 text-lg font-semibold">
                        <font-awesome-icon icon="xmark" class="mr-2"/>{{ tm('action.close') }}
                    </button>
                </div>

                <!-- Tabs -->
                <div v-if="procedures.length > 1" class="flex gap-2 overflow-x-auto border-b border-slate-200 dark:border-slate-700 px-3 py-2">
                    <button v-for="p in procedures" :key="p.id" type="button" @click="activeId = p.id"
                            class="shrink-0 rounded-xl px-4 py-2 text-left"
                            :class="p.id === activeId ? 'bg-sky-600 text-white' : 'bg-slate-100 dark:bg-slate-700'">
                        <template v-if="p.locked">
                            <div class="font-semibold"><font-awesome-icon icon="lock" class="mr-2"/>{{ tm('term.procedureLockedTab') }}</div>
                        </template>
                        <template v-else>
                            <div class="text-xs opacity-80" v-text="p.type ? `${p.type} · ${p.code}` : p.code"/>
                            <div class="font-semibold" v-text="p.name"/>
                        </template>
                    </button>
                </div>

                <!-- Body -->
                <div class="flex-1 min-h-0 bg-slate-100 dark:bg-slate-900">
                    <div v-if="!active" class="p-8 text-center text-slate-500" v-text="tm('term.noProcedures')"/>
                    <div v-else-if="active.locked" class="p-8 text-center text-slate-600 dark:text-slate-300">
                        <font-awesome-icon icon="lock" class="mr-2"/><span v-text="tm('term.procedureLocked')"/>
                    </div>
                    <div v-else-if="!active.available" class="p-8 text-center text-amber-700"
                         v-text="tm('term.procedureUnavailable')"/>
                    <iframe v-else-if="kind(active) === 'frame'" :key="active.id" :src="active.url"
                            class="w-full h-full bg-white" :title="active.name ?? ''"/>
                    <div v-else-if="kind(active) === 'image'" class="h-full overflow-auto flex items-start justify-center p-4">
                        <img :src="active.url" :alt="active.name" class="max-w-full"/>
                    </div>
                    <div v-else class="p-8 flex flex-col items-center gap-4 text-center">
                        <p class="text-slate-600 dark:text-slate-300" v-text="tm('term.cannotPreview')"/>
                        <a :href="downloadUrl(active)" class="rounded-xl bg-sky-600 text-white px-6 py-3 text-lg font-semibold">
                            <font-awesome-icon icon="download" class="mr-2"/>{{ active.file_name ?? tm('action.download') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </teleport>
</template>

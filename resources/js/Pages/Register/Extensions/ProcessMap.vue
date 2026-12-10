<script setup>
import {computed, ref} from "vue"
import {router} from "@inertiajs/vue3"

/* Process map: management on top, core processes in the middle as a value chain, support below.
   Hovering a process highlights the ones it exchanges inputs and outputs with. */
const props = defineProps({register: Object, extra: Object})

const ROW = {
    management: 'border-purple-200 bg-purple-50 dark:bg-purple-900/20',
    core: 'border-sky-200 bg-sky-50 dark:bg-sky-900/20',
    support: 'border-emerald-200 bg-emerald-50 dark:bg-emerald-900/20',
}
const hovered = ref(null)
const all = computed(() => (props.extra.map ?? []).flatMap(r => r.items))
const linked = computed(() => {
    const p = all.value.find(x => x.id === hovered.value)
    if (!p) return new Set()
    const ids = new Set([...(p.upstream_ids ?? []), ...(p.downstream_ids ?? [])].map(Number))
    // links declared on the other side count too
    all.value.forEach(x => {
        if ((x.upstream_ids ?? []).map(Number).includes(p.id) || (x.downstream_ids ?? []).map(Number).includes(p.id)) ids.add(x.id)
    })
    return ids
})
const tone = (id) => hovered.value === null ? '' : id === hovered.value ? 'ring-2 ring-sky-500' : linked.value.has(id) ? 'ring-2 ring-amber-400' : 'opacity-40'
const open = (id) => router.visit(route(`${props.register.key}.show`, id))
</script>

<template>
    <div class="flex gap-3 items-stretch">
        <div class="hidden md:flex items-center"><span class="[writing-mode:vertical-rl] rotate-180 text-xs text-slate-500">Müşteri ve ilgili taraf şartları →</span></div>
        <div class="flex-1 space-y-3">
            <div v-for="row in extra.map" :key="row.id" class="rounded-lg border p-3" :class="ROW[row.id]">
                <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">{{ row.label }}</h3>
                <div class="flex flex-wrap items-center gap-2">
                    <template v-for="(p, i) in row.items" :key="p.id">
                        <button type="button" class="px-3 py-2 rounded-md bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-sm text-left transition"
                                :class="tone(p.id)" @mouseenter="hovered = p.id" @mouseleave="hovered = null" @click="open(p.id)">
                            <span class="block text-[10px] text-slate-400">{{ p.code }}</span>{{ p.name }}
                        </button>
                        <font-awesome-icon v-if="row.id === 'core' && i < row.items.length - 1" icon="chevron-right" class="text-sky-400"/>
                    </template>
                    <span v-if="!row.items.length" class="text-sm text-slate-400">Kayıt yok</span>
                </div>
            </div>
        </div>
        <div class="hidden md:flex items-center"><span class="[writing-mode:vertical-rl] text-xs text-slate-500">→ Müşteri memnuniyeti</span></div>
    </div>
</template>

<script setup>
import {computed, ref} from "vue"
import {useForm, usePage} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"

/* 5 Whys chain and fishbone (6M) diagram of a CAPA; the conclusion is saved as the root cause */
const props = defineProps({capa: Object})

const CATEGORIES = [
    {id: 'man', label: 'İnsan', icon: 'user'},
    {id: 'machine', label: 'Makine', icon: 'gears'},
    {id: 'method', label: 'Yöntem', icon: 'list-check'},
    {id: 'material', label: 'Malzeme', icon: 'cube'},
    {id: 'measurement', label: 'Ölçüm', icon: 'ruler'},
    {id: 'environment', label: 'Çevre / ortam', icon: 'leaf'},
]

const saved = computed(() => props.capa.root_cause_analysis ?? {whys: [], fishbone: {}})
const closed = computed(() => String(props.capa.status ?? '').startsWith('closed'))
const canEdit = computed(() => !closed.value && (usePage().props.auth?.permissions ?? []).includes('capa.update'))
const hasData = computed(() => (saved.value.whys?.length ?? 0) > 0 || CATEGORIES.some(c => saved.value.fishbone?.[c.id]?.length))

const tab = ref('whys')
const editing = ref(false)
const form = useForm({whys: [], fishbone: {}, root_cause: ''})

const startEdit = () => {
    const whys = [...(saved.value.whys ?? [])]
    while (whys.length < 5) whys.push('')
    form.whys = whys
    form.fishbone = Object.fromEntries(CATEGORIES.map(c => [c.id, [...(saved.value.fishbone?.[c.id] ?? []), '']]))
    form.root_cause = props.capa.root_cause ?? ''
    form.clearErrors()
    editing.value = true
}
const addCause = (id) => form.fishbone[id].push('')
// The last answered "why" is the usual root cause
const useLastWhy = () => {
    const last = [...form.whys].reverse().find(w => w && w.trim())
    if (last) form.root_cause = last
}
const save = () => form.put(route('capa.root-cause-analysis', props.capa.id), {preserveScroll: true, onSuccess: () => editing.value = false})
</script>

<template>
    <div class="bg-slate-100 dark:bg-slate-600 rounded-lg p-6 mb-6">
        <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
            <div class="flex items-center gap-4">
                <h3 class="font-bold">Kök Neden Analizi</h3>
                <div class="flex rounded-md overflow-hidden border border-slate-300 dark:border-slate-500 text-sm">
                    <button type="button" class="px-3 py-1" :class="tab === 'whys' ? 'bg-sky-600 text-white' : 'bg-white dark:bg-slate-700'" @click="tab = 'whys'">5 Neden</button>
                    <button type="button" class="px-3 py-1" :class="tab === 'fishbone' ? 'bg-sky-600 text-white' : 'bg-white dark:bg-slate-700'" @click="tab = 'fishbone'">Balık Kılçığı (6M)</button>
                </div>
            </div>
            <div class="flex gap-2" v-if="canEdit">
                <simple-button v-if="!editing" color="blue" @click="startEdit">
                    <font-awesome-icon icon="pen" class="mr-2"/>{{ hasData ? 'Düzenle' : 'Analiz Başlat' }}
                </simple-button>
                <template v-else>
                    <simple-button color="neutral" @click="editing = false">Vazgeç</simple-button>
                    <simple-button color="green" :loading="form.processing" @click="save">Kaydet</simple-button>
                </template>
            </div>
        </div>

        <!-- 5 Whys -->
        <div v-if="tab === 'whys'">
            <p class="text-sm text-slate-500 dark:text-slate-300 mb-3"><b>Problem:</b> {{ capa.title }}</p>
            <ol v-if="editing" class="space-y-2">
                <li v-for="(w, i) in form.whys" :key="i" class="flex items-center gap-2">
                    <span class="w-24 shrink-0 text-sm font-semibold text-slate-600 dark:text-slate-200">{{ i + 1 }}. Neden?</span>
                    <input v-model="form.whys[i]" type="text" class="flex-1 rounded-md border-slate-300 dark:bg-slate-700 dark:border-slate-500 text-sm"
                           :placeholder="i === 0 ? 'Problem neden oluştu?' : 'Bu neden oluştu?'"/>
                </li>
                <li><button type="button" class="text-xs text-sky-600" @click="form.whys.push('')" v-if="form.whys.length < 7">+ Bir neden daha</button></li>
            </ol>
            <ol v-else-if="saved.whys?.length" class="space-y-1">
                <li v-for="(w, i) in saved.whys" :key="i" class="flex items-start gap-2 text-sm" :style="{paddingLeft: i * 16 + 'px'}">
                    <font-awesome-icon icon="arrow-turn-up" class="rotate-90 mt-1 text-slate-400" v-if="i > 0"/>
                    <span class="font-semibold text-slate-500 shrink-0">{{ i + 1 }}.</span>
                    <span :class="i === saved.whys.length - 1 ? 'font-semibold text-rose-600 dark:text-rose-300' : ''">{{ w }}</span>
                </li>
            </ol>
            <p v-else class="text-sm text-slate-400">Henüz 5 Neden analizi yapılmadı.</p>
        </div>

        <!-- Fishbone -->
        <div v-else>
            <div class="flex items-stretch gap-2">
                <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div v-for="c in CATEGORIES" :key="c.id" class="rounded-md bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-500 p-3">
                        <h4 class="text-sm font-semibold mb-2 flex items-center gap-2"><font-awesome-icon :icon="c.icon" class="text-slate-400"/>{{ c.label }}</h4>
                        <template v-if="editing">
                            <input v-for="(cause, i) in form.fishbone[c.id]" :key="i" v-model="form.fishbone[c.id][i]" type="text"
                                   class="w-full mb-1 rounded-md border-slate-300 dark:bg-slate-800 dark:border-slate-500 text-sm" placeholder="Olası neden"/>
                            <button type="button" class="text-xs text-sky-600" @click="addCause(c.id)">+ Neden ekle</button>
                        </template>
                        <ul v-else class="text-sm list-disc pl-4 space-y-0.5">
                            <li v-for="(cause, i) in saved.fishbone?.[c.id] ?? []" :key="i">{{ cause }}</li>
                            <li v-if="!(saved.fishbone?.[c.id]?.length)" class="list-none -ml-4 text-slate-400">-</li>
                        </ul>
                    </div>
                </div>
                <div class="hidden md:flex items-center">
                    <font-awesome-icon icon="chevron-right" class="text-slate-400 text-2xl"/>
                    <div class="ml-2 w-40 rounded-md bg-rose-600 text-white text-sm p-3">{{ capa.title }}</div>
                </div>
            </div>
        </div>

        <!-- Conclusion -->
        <div v-if="editing" class="mt-4">
            <div class="flex items-center justify-between mb-1">
                <label class="text-sm font-semibold">Sonuç: kök neden</label>
                <button type="button" class="text-xs text-sky-600" @click="useLastWhy">Son "neden"i kullan</button>
            </div>
            <textarea v-model="form.root_cause" rows="2" class="w-full rounded-md border-slate-300 dark:bg-slate-700 dark:border-slate-500 text-sm"/>
            <p v-for="(msg, key) in form.errors" :key="key" class="text-xs text-rose-600">{{ msg }}</p>
        </div>
    </div>
</template>

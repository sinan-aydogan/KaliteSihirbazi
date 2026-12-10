<script setup>
import {computed, ref} from "vue"
import {Link, usePage} from "@inertiajs/vue3"
import AppLayout from '@/Layouts/AppLayout.vue';
import Grid from "@/Layouts/Grid.vue";
import DataWidget from "@/Layouts/DataWidget.vue";

const props = defineProps({
    myWork: {type: Object, default: () => ({items: [], counts: {}, unreadNotifications: 0})},
    summary: {type: Array, default: () => []},
    quickActions: {type: Array, default: () => []},
})

const user = computed(() => usePage().props.auth?.user)
const greeting = computed(() => {
    const h = new Date().getHours()
    return h < 12 ? 'Günaydın' : h < 18 ? 'İyi günler' : 'İyi akşamlar'
})

/* Kinds of work, in the order people usually deal with them */
const TYPES = {
    document_read: {label: 'Okunacak doküman', icon: 'file', color: 'text-sky-600'},
    document_approval: {label: 'Doküman onayı', icon: 'file-signature', color: 'text-indigo-600'},
    capa: {label: 'DÖF', icon: 'highlighter', color: 'text-orange-600'},
    capa_action: {label: 'DÖF aksiyonu', icon: 'list-check', color: 'text-orange-600'},
    audit: {label: 'Denetim', icon: 'clipboard-check', color: 'text-teal-600'},
    training: {label: 'Eğitim', icon: 'graduation-cap', color: 'text-emerald-600'},
    training_effectiveness: {label: 'Eğitim etkinliği', icon: 'graduation-cap', color: 'text-teal-600'},
    review_decision: {label: 'YGG kararı', icon: 'people-group', color: 'text-purple-600'},
    risk: {label: 'Risk gözden geçirme', icon: 'triangle-exclamation', color: 'text-red-600'},
    kaizen: {label: 'Kaizen', icon: 'lightbulb', color: 'text-amber-500'},
    notification: {label: 'Bildirim yanıtı', icon: 'bell', color: 'text-slate-500'},
}
// Register items (İSG, çevre, ...) bring their own label and icon
const typeOf = (item) => TYPES[item.type] ?? {label: item.label ?? item.type, icon: item.icon ?? 'circle', color: 'text-teal-600'}

const filter = ref('all')
const filters = computed(() => Object.keys(props.myWork.counts).map(k => ({id: k, label: typeOf(props.myWork.items.find(i => i.type === k) ?? {type: k}).label, count: props.myWork.counts[k]})))
const items = computed(() => filter.value === 'all' ? props.myWork.items : props.myWork.items.filter(i => i.type === filter.value))
const overdueCount = computed(() => props.myWork.items.filter(i => i.overdue).length)
const dueSoonCount = computed(() => props.myWork.items.filter(i => {
    if (!i.due_date || i.overdue) return false
    return (new Date(i.due_date) - new Date()) / 86400000 <= 7
}).length)

const formatDate = (v) => v ? new Date(v).toLocaleDateString('tr-TR') : ''
</script>

<template>
    <AppLayout title="Ana Sayfa">
        <div class="space-y-6">
            <!-- Greeting -->
            <div>
                <h1 class="text-xl font-semibold text-slate-800 dark:text-slate-100">{{ greeting }}, {{ user?.name }}</h1>
                <p class="text-sm text-slate-500">Sizi bekleyen işler aşağıda. Termini geçenler en üstte.</p>
            </div>

            <!-- My numbers -->
            <grid :large="4" :medium="2" :small="1">
                <data-widget indicator-color="orange" title="Bekleyen işlerim" sub-title="Tüm modüller" :value="myWork.items.length" bg-icon="list-check"/>
                <data-widget indicator-color="red" title="Termini geçen" sub-title="Hemen ilgilenin" :value="overdueCount" bg-icon="hourglass-half"/>
                <data-widget indicator-color="blue" title="7 gün içinde" sub-title="Yaklaşan terminler" :value="dueSoonCount" bg-icon="calendar"/>
                <data-widget indicator-color="neutral" title="Okunmamış bildirim" sub-title="Bildirim kutusu" :value="myWork.unreadNotifications" bg-icon="bell"/>
            </grid>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Work list -->
                <section class="xl:col-span-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <header class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mr-2">İşlerim</h2>
                        <button class="px-2.5 py-0.5 rounded-full text-xs border"
                                :class="filter === 'all' ? 'bg-sky-600 border-sky-600 text-white' : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300'"
                                @click="filter = 'all'">Tümü ({{ myWork.items.length }})
                        </button>
                        <button v-for="f in filters" :key="f.id" class="px-2.5 py-0.5 rounded-full text-xs border"
                                :class="filter === f.id ? 'bg-sky-600 border-sky-600 text-white' : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300'"
                                @click="filter = f.id">{{ f.label }} ({{ f.count }})
                        </button>
                    </header>
                    <ul v-if="items.length" class="divide-y divide-slate-100 dark:divide-slate-700">
                        <li v-for="(item, i) in items" :key="i">
                            <component :is="item.url ? Link : 'div'" :href="item.url" class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/40">
                                <font-awesome-icon :icon="typeOf(item).icon" class="mt-1 w-4" :class="typeOf(item).color"/>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">
                                        <span v-if="item.code" class="text-slate-500 mr-1">{{ item.code }}</span>{{ item.title }}
                                    </div>
                                    <div class="text-xs text-slate-500">{{ typeOf(item).label }} · {{ item.reason }}</div>
                                </div>
                                <span v-if="item.due_date" class="text-xs whitespace-nowrap px-2 py-0.5 rounded"
                                      :class="item.overdue ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300'">
                                    {{ item.overdue ? 'Gecikti · ' : '' }}{{ formatDate(item.due_date) }}
                                </span>
                            </component>
                        </li>
                    </ul>
                    <div v-else class="px-4 py-10 text-center text-sm text-slate-500">
                        <font-awesome-icon icon="check-double" class="text-2xl text-emerald-500 mb-2"/>
                        <div>Bekleyen işiniz yok.</div>
                    </div>
                </section>

                <!-- Quick actions and organisation summary -->
                <div class="space-y-6">
                    <section v-if="quickActions.length" class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
                        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-3">Hızlı işlemler</h2>
                        <div class="grid grid-cols-2 gap-2">
                            <Link v-for="a in quickActions" :key="a.url" :href="a.url"
                                  class="flex items-center gap-2 rounded border border-slate-200 dark:border-slate-700 px-3 py-2 text-sm hover:border-sky-500 hover:text-sky-600">
                                <font-awesome-icon :icon="a.icon" class="w-4"/>{{ a.label }}
                            </Link>
                        </div>
                    </section>

                    <section v-if="summary.length" class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
                        <h2 class="font-semibold text-slate-700 dark:text-slate-200 mb-3">Kurum özeti</h2>
                        <ul class="space-y-2">
                            <li v-for="tile in summary" :key="tile.key">
                                <Link :href="tile.url" class="flex items-center justify-between text-sm hover:text-sky-600">
                                    <span>{{ tile.label }}</span>
                                    <span class="font-semibold px-2 py-0.5 rounded"
                                          :class="{
                                              'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300': tile.tone === 'red' && tile.value > 0,
                                              'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300': tile.tone === 'orange' && tile.value > 0,
                                              'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300': tile.tone === 'blue' && tile.value > 0,
                                              'bg-slate-100 text-slate-500 dark:bg-slate-700': tile.value === 0,
                                          }">{{ tile.value }}</span>
                                </Link>
                            </li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

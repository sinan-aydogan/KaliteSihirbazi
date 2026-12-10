<script setup>
import SettingLayout from "@/Layouts/SettingLayout.vue"
import {computed, ref} from "vue"
import Menu from "./menu"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import {useFormat} from "@/Stores/useFormat.js"

/* Superseded revisions and the end of their retention */
const props = defineProps({rows: {type: Array, default: () => []}, expiredCount: {type: Number, default: 0}})
const {links} = Menu()
const format = useFormat()
const onlyExpired = ref(props.expiredCount > 0)
const list = computed(() => onlyExpired.value ? props.rows.filter(r => r.expired) : props.rows)
</script>

<template>
    <SettingLayout :links="links" title="Saklama Süreleri" sub-title="Geçersiz revizyonların saklanma süresi (ISO 9001 7.5.3.2)">
        <template #actionArea>
            <simple-button type="route" :link="route('document.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span>Geri Dön</span>
            </simple-button>
        </template>

        <div class="rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <p class="text-sm text-slate-600 dark:text-slate-300">
                    Süreler doküman türünde tanımlanır ve revizyonun geçersiz olduğu tarihten başlar. Süresi dolan revizyon kendiliğinden silinmez; imha kararı dokümanı yönetenlerindir.
                </p>
                <label class="text-sm flex items-center gap-2"><input v-model="onlyExpired" type="checkbox" class="rounded"/>Yalnızca süresi dolanlar ({{ expiredCount }})</label>
            </div>
            <p v-if="!list.length" class="text-sm text-slate-500">Gösterilecek revizyon yok.</p>
            <table v-else class="w-full text-sm">
                <thead class="text-slate-500 text-left">
                <tr><th class="py-1">Doküman</th><th>Tür</th><th>Revizyon</th><th>Geçersiz olduğu tarih</th><th>Saklama sonu</th></tr>
                </thead>
                <tbody>
                <tr v-for="r in list" :key="r.id" class="border-t border-slate-100 dark:border-slate-700">
                    <td class="py-1.5"><span class="font-semibold">{{ r.code }}</span> {{ r.name }}</td>
                    <td>{{ r.type }}</td>
                    <td>Rev. {{ r.version }}</td>
                    <td>{{ format.date(r.obsoleted_at) }}</td>
                    <td :class="r.expired ? 'text-red-600 font-semibold' : ''">{{ format.date(r.retention_until) }}<span v-if="r.expired"> (doldu)</span></td>
                </tr>
                </tbody>
            </table>
        </div>
    </SettingLayout>
</template>

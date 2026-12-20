<script setup>
/*
 * Header widget: the model servers (chat / embedding) running on this machine, each with a stop button.
 * Hidden while nothing runs. Only mounted for users the "manage-local-services" gate lets in.
 */
import {computed, onBeforeUnmount, onMounted, ref} from "vue";
import axios from "axios";
import {onClickOutside} from "@vueuse/core";
import {useI18n} from "vue-i18n";
import {useNotification} from "@/Stores/useNotification.js";
import {useFormat} from "@/Stores/useFormat.js";

const {t} = useI18n();
const notification = useNotification();
const format = useFormat();

const POLL_MS = 15000;

const open = ref(false);
const services = ref([]);
const stopping = ref([]);
const root = ref(null);

const load = async () => {
    try {
        const {data} = await axios.get(route('local-services.index'));
        services.value = data.services;
        if (!data.services.length) open.value = false;
    } catch (e) {
        // transient failure or no access: keep the last list, the next poll retries
    }
};

const stop = async (service) => {
    if (stopping.value.includes(service.role)) return;
    stopping.value.push(service.role);
    try {
        const {data} = await axios.delete(route('local-services.stop', service.role));
        services.value = data.services;
        if (!data.services.length) open.value = false;
    } catch (e) {
        notification.add({type: 'error', content: t('localServices.failed')});
    } finally {
        stopping.value = stopping.value.filter((role) => role !== service.role);
    }
};

const stopAll = async () => {
    for (const service of [...services.value]) await stop(service);
};

const sinceLabel = (service) => service.started_at ? format.dateTime(new Date(service.started_at * 1000).toISOString()) : '—';
const memoryLabel = (service) => service.memory_mb === null || service.memory_mb === undefined
    ? '—'
    : (service.memory_mb >= 1024 ? (service.memory_mb / 1024).toFixed(1) + ' GB' : service.memory_mb + ' MB');

onClickOutside(root, () => open.value = false);

let timer = null;
onMounted(() => {
    load();
    timer = setInterval(() => {
        if (document.visibilityState === 'visible') load();
    }, POLL_MS);
});
onBeforeUnmount(() => clearInterval(timer));

const count = computed(() => services.value.length);
</script>

<template>
    <div v-if="count" ref="root" class="relative">
        <button type="button" @click="open = !open"
                class="relative flex items-center justify-center w-8 h-8 text-emerald-600 dark:text-emerald-400 hover:scale-110 active:scale-90 transition duration-300"
                :title="t('localServices.title')">
            <font-awesome-icon icon="brain" class="w-5 h-5"/>
            <span class="absolute -top-1 -right-1 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-emerald-500 text-white text-[10px] leading-[1.1rem] text-center"
                  v-text="count"/>
        </button>

        <div v-if="open"
             class="absolute right-0 mt-2 w-80 z-50 rounded-lg border dark:border-slate-500 bg-white dark:bg-slate-700 shadow-lg">
            <div class="flex items-center justify-between px-4 py-2 border-b dark:border-slate-600">
                <span class="font-semibold text-sm" v-text="t('localServices.title')"/>
                <button v-if="count > 1" type="button" class="text-xs text-rose-600 hover:underline"
                        @click="stopAll" v-text="t('localServices.stopAll')"/>
            </div>
            <ul>
                <li v-for="service in services" :key="service.role"
                    class="flex items-start gap-3 px-4 py-3 border-b last:border-b-0 dark:border-slate-600">
                    <span class="mt-1.5 w-2 h-2 rounded-full flex-none bg-emerald-500 animate-pulse"/>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold truncate" v-text="service.model"/>
                        <p class="text-xs text-slate-500 dark:text-slate-300" v-text="t('localServices.' + service.role)"/>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ t('localServices.port') }} {{ service.port }} · {{ t('localServices.memory') }} {{ memoryLabel(service) }}
                        </p>
                        <p class="text-xs text-slate-400">{{ t('localServices.since') }}: {{ sinceLabel(service) }}</p>
                    </div>
                    <button type="button" :disabled="stopping.includes(service.role)" @click="stop(service)"
                            class="flex-none flex items-center gap-1 px-2 py-1 rounded border border-rose-300 text-rose-600 text-xs hover:bg-rose-50 dark:hover:bg-slate-600 disabled:opacity-50">
                        <font-awesome-icon icon="stop" class="w-3 h-3"/>
                        <span v-text="stopping.includes(service.role) ? t('localServices.stopping') : t('localServices.stop')"/>
                    </button>
                </li>
            </ul>
            <p class="px-4 py-2 text-[11px] text-slate-400 border-t dark:border-slate-600" v-text="t('localServices.hint')"/>
        </div>
    </div>
</template>

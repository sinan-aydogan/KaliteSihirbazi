<script setup>
/*
 * Header bell: unread badge + latest notifications. The count comes with every
 * Inertia page (shared prop) and is refreshed by polling the feed endpoint.
 */
import {computed, onBeforeUnmount, onMounted, ref, watch} from "vue";
import {Link, router, usePage} from "@inertiajs/vue3";
import {onClickOutside} from "@vueuse/core";
import axios from "axios";
import {useFormat} from "@/Stores/useFormat.js";
import {useI18n} from "vue-i18n";

const {t} = useI18n();
const format = useFormat();
const page = usePage();

const POLL_MS = 60000;

const open = ref(false);
const unread = ref(page.props.notifications?.unread ?? 0);
const items = ref([]);
const loaded = ref(false);
const root = ref(null);

watch(() => page.props.notifications?.unread, (value) => {
    if (value !== undefined) unread.value = value;
});

const load = async () => {
    try {
        const {data} = await axios.get(route('notification.feed'));
        unread.value = data.unread;
        items.value = data.items;
        loaded.value = true;
    } catch (e) {
        // Network blips are ignored; the next poll retries
    }
};

const toggle = () => {
    open.value = !open.value;
    if (open.value) load();
};

const go = (item) => {
    open.value = false;
    router.visit(route('notification.show', item.id));
};

onClickOutside(root, () => open.value = false);

let timer = null;
onMounted(() => {
    timer = setInterval(() => {
        if (document.visibilityState === 'visible') load();
    }, POLL_MS);
});
onBeforeUnmount(() => clearInterval(timer));

const badge = computed(() => unread.value > 99 ? '99+' : unread.value);
</script>

<template>
    <div ref="root" class="relative">
        <button type="button" @click="toggle"
                class="relative flex items-center justify-center w-8 h-8 text-gray-600 dark:text-slate-200 hover:scale-110 active:scale-90 transition duration-300"
                :title="t('mainMenu.notifications')">
            <font-awesome-icon icon="bell" class="w-5 h-5"/>
            <span v-if="unread"
                  class="absolute -top-1 -right-1 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-rose-500 text-white text-[10px] leading-[1.1rem] text-center"
                  v-text="badge"/>
        </button>

        <div v-if="open"
             class="absolute right-0 mt-2 w-80 max-h-[28rem] overflow-y-auto z-50 rounded-lg border dark:border-slate-500 bg-white dark:bg-slate-700 shadow-lg">
            <div class="flex items-center justify-between px-4 py-2 border-b dark:border-slate-600">
                <span class="font-semibold text-sm" v-text="t('mainMenu.notifications')"/>
                <Link :href="route('notification.index')" class="text-xs text-sky-600" @click="open = false"
                      v-text="t('mainMenu.notificationInbox')"/>
            </div>
            <div v-if="loaded && !items.length" class="p-4 text-sm text-slate-500 text-center">—</div>
            <button v-for="item in items" :key="item.id" type="button" @click="go(item)"
                    class="w-full text-left px-4 py-3 border-b last:border-b-0 dark:border-slate-600 hover:bg-slate-50 dark:hover:bg-slate-600">
                <div class="flex items-start gap-2">
                    <span class="mt-1.5 w-2 h-2 rounded-full flex-none" :class="item.read_at ? 'bg-transparent' : 'bg-sky-500'"/>
                    <div class="min-w-0">
                        <p class="text-sm truncate" :class="item.read_at ? '' : 'font-semibold'" v-text="item.title"/>
                        <p class="text-xs text-slate-400">
                            <span v-text="item.category_label"/> · <span v-text="format.dateTime(item.created_at)"/>
                        </p>
                        <p v-if="item.pending_action" class="text-xs text-amber-600 mt-0.5">●</p>
                    </div>
                </div>
            </button>
        </div>
    </div>
</template>

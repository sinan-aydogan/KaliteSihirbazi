<script setup>
/*
 * Stripped-down layout for the quality point terminal: no menus, big touch
 * targets. Operators only see their point, its forms, and their entries.
 */
import {onBeforeMount, watch} from "vue";
import {Head, Link, router, usePage} from "@inertiajs/vue3";
import {useI18n} from "vue-i18n";
import dayjs from "dayjs";
import Theme from "@/Functions/Theme";
import Notification from "@/Components/Notification/Notification.vue";
import {useNotification} from "@/Stores/useNotification.js";
import {useFormat} from "@/Stores/useFormat.js";

defineProps({
    title: {type: String, default: ''},
    subTitle: {type: String, default: null},
    backLink: {type: String, default: null},
})

Theme();

const {locale} = useI18n({useScope: "global"});
const notification = useNotification();

const addNotification = () => {
    const message = usePage().props.flash.message
    if (message) {
        notification.add({type: message.type, content: message.content, _token: message._token})
    }
}

onBeforeMount(() => {
    locale.value = usePage().props.auth.user.language;
    dayjs.locale(locale.value)
    useFormat().init(usePage().props.formatSettings);
    addNotification();
});

watch(() => usePage().props.flash.message, addNotification)

const logout = () => router.post(route('logout'))
</script>

<template>
    <Head :title="title"/>
    <div class="min-h-screen bg-slate-100 dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        <header class="sticky top-0 z-20 bg-white dark:bg-slate-800 shadow">
            <div class="max-w-5xl mx-auto px-4 py-3 flex items-center gap-4">
                <Link v-if="backLink" :href="backLink"
                      class="flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700 text-xl">
                    <font-awesome-icon icon="arrow-left"/>
                </Link>
                <div class="flex-1 min-w-0">
                    <h1 class="text-xl md:text-2xl font-bold truncate" v-text="title"/>
                    <p v-if="subTitle" class="text-sm text-slate-500 truncate" v-text="subTitle"/>
                </div>
                <div class="text-right hidden sm:block">
                    <div class="font-semibold" v-text="$page.props.auth.user.name"/>
                    <div class="text-xs text-slate-400" v-text="dayjs().format('DD.MM.YYYY')"/>
                </div>
                <button type="button" @click="logout"
                        class="flex items-center justify-center w-12 h-12 rounded-full bg-rose-50 text-rose-600 dark:bg-rose-900/30 text-xl"
                        title="Çıkış">
                    <font-awesome-icon icon="right-from-bracket"/>
                </button>
            </div>
        </header>
        <main class="max-w-5xl mx-auto px-4 py-6">
            <slot/>
        </main>
    </div>
    <teleport to="body">
        <notification/>
    </teleport>
</template>

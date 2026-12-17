<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {router} from "@inertiajs/vue3";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Translates from "../translates";

const {t} = Translates();

const settingsMenu = [
    {key: 'interviewTypes', icon: 'video', iconWrapper: 'bg-sky-600', route: 'interview-type.index', color: 'blue'},
    {key: 'invitationMethods', icon: 'phone', iconWrapper: 'bg-emerald-600', route: 'interview-invitation-method.index', color: 'green'},
    {key: 'sources', icon: 'tags', iconWrapper: 'bg-violet-600', route: 'job-application-source.index', color: 'blue'},
    {key: 'outcomeReasons', icon: 'ban', iconWrapper: 'bg-rose-600', route: 'interview-outcome-reason.index', color: 'red'},
    {key: 'customFields', icon: 'list-check', iconWrapper: 'bg-amber-600', route: 'job-application-setting.custom-fields', color: 'orange'},
    {key: 'general', icon: 'gears', iconWrapper: 'bg-slate-600', route: 'job-application-setting.general', color: 'neutral'},
]
</script>

<template>
    <app-layout :title="t('title.settingsPage.title')" :sub-title="t('title.settingsPage.subTitle')">
        <template #actionArea>
            <simple-button type="route" :link="route('job-application.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span v-text="t('action.goBack')"/>
            </simple-button>
        </template>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="item in settingsMenu" :key="item.route"
                 class="cursor-pointer rounded-lg bg-white p-6 shadow transition-shadow hover:shadow-lg dark:bg-slate-600"
                 @click="router.visit(route(item.route))">
                <div class="mb-4 flex items-center">
                    <div :class="`mr-4 flex h-12 w-12 items-center justify-center rounded-lg text-white ${item.iconWrapper}`">
                        <font-awesome-icon :icon="item.icon" class="text-xl"/>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold" v-text="t(`settings.${item.key}.title`)"/>
                        <p class="text-sm text-gray-500" v-text="t(`settings.${item.key}.description`)"/>
                    </div>
                </div>
                <simple-button type="route" :link="route(item.route)" :color="item.color" full-size>
                    {{ t('settings.manage') }}
                    <font-awesome-icon icon="arrow-right" class="ml-2"/>
                </simple-button>
            </div>
        </div>
    </app-layout>
</template>

<script setup>
/* Functions */
import {usePage} from '@inertiajs/vue3';
import { ref, computed, watch } from "vue";
import { storeToRefs } from "pinia";
import { useSideMenuStore } from "@/Stores/useSideMenu.js";
import { onClickOutside } from '@vueuse/core'
import { Link } from "@inertiajs/vue3";

/* Components */
import MainMenuLinks from "@/Sources/mainMenu";
import useSettingMenu from "@/Sources/settingMenu.js";
import UserMenu from '@/Layouts/UserMenu.vue';

/*Emits*/
const emit = defineEmits(['hide'])

/*Breakpoints*/
import { breakpointsTailwind, useBreakpoints } from '@vueuse/core'

const breakpoints = useBreakpoints(breakpointsTailwind)

/*Links*/
const { links } = MainMenuLinks({roles: usePage().props.auth.roles, permissions: usePage().props.auth.permissions});

/*Pin (dock) SubMenu*/
const sideMenu = useSideMenuStore();
const { pinned, docked, largeScreen } = storeToRefs(sideMenu);

/*Show SubMenu*/
const subMenu = ref(null)
const showSubMenu = ref();
const subMenuVisible = computed(() => showSubMenu.value || docked.value);
const hideSubMenu = () => {
  if (!docked.value) {
    showSubMenu.value = false
  }
}
onClickOutside(subMenu, (event) => {
  hideSubMenu()
  if(breakpoints.isSmaller('md')){
    emit('hide')
  }
})

/*Active Main Menu*/
/*
 * The menu link a page belongs to. A detail or edit page (customer.show,
 * quality-form.draft.open ...) has no menu link of its own, so it belongs to
 * the link with the longest matching route-name prefix (customer.index ->
 * "customer."). An exact match always wins.
 */
const currentRoute = route().current() ?? '';
const routeScore = (link) => {
    if (!link || !currentRoute) return -1
    if (link === currentRoute) return Number.MAX_SAFE_INTEGER
    const prefix = link.replace(/\.[^.]+$/, '')
    return currentRoute.startsWith(prefix + '.') ? prefix.length : -1
}
/*
 * Module settings pages have route names of their own (vehicle-setting.index,
 * vehicle-type.index, problem-source-type.index ...). They belong to the link
 * whose resource name they start with ("vehicle" -> "vehicle-type").
 */
const familyScore = (link) => {
    if (!link || !currentRoute) return -1
    const base = link.split('.')[0]
    return currentRoute.split('.')[0].startsWith(base + '-') ? base.length : -1
}
const findLink = (score) => {
    let best = {main: undefined, sub: null, score: -1}
    links.value.forEach(ml => (ml.links ?? []).forEach(sl => {
        const value = score(sl.link)
        if (value > best.score) best = {main: ml.id, sub: sl.id, score: value}
    }))
    return best.score >= 0 ? best : null
}
/*
 * Settings pages (ai-provider, ai-agent, tag-type, global-setting, role ...)
 * live under the gear icon, not under any module in `links`, so they must
 * never highlight whichever module the user visited before: derived from
 * settingMenu.js itself (one source of truth) rather than a route-name list
 * kept in step with it by hand.
 */
const { links: settingLinks } = useSettingMenu()
const settingsResourcePrefixes = (() => {
    const prefixes = new Set()
    const collect = (link) => { if (link) prefixes.add(link.split('.')[0]) }
    settingLinks.value.forEach(group => (group.items ?? []).forEach(item => {
        collect(item.link)
        ;(item.links ?? []).forEach(sub => collect(sub.link))
    }))
    return [...prefixes]
})()
const isSettingsRoute = (() => {
    if (!currentRoute) return false
    const base = currentRoute.split('.')[0]
    return settingsResourcePrefixes.some(p => base === p || base.startsWith(p + '-'))
})()

/*
 * Pages that no link describes (a settings page reached from a module header,
 * a deleted-records page ...) keep the menu the user came from.
 */
const MENU_KEY = 'ks.activeMenu'
const remembered = () => {
    try { return JSON.parse(sessionStorage.getItem(MENU_KEY) ?? 'null') } catch { return null }
}
const activeLink = (() => {
    if (isSettingsRoute) {
        return {main: undefined, sub: null}
    }
    const found = findLink(routeScore) ?? findLink(familyScore)
    if (found) {
        sessionStorage.setItem(MENU_KEY, JSON.stringify({main: found.main, sub: found.sub}))
        return found
    }
    const last = remembered()
    const valid = last && links.value.some(ml => ml.id === last.main)
    return valid && currentRoute !== 'dashboard' ? last : {main: undefined, sub: null}
})()
const activeSubLinkId = activeLink.sub

const activeMainLink = ref(activeLink.main);
watch(activeMainLink, (value) => {
    sideMenu.hasActiveMenu = !!value
}, { immediate: true })

/*Logo Image*/
import { usePreferredDark } from '@vueuse/core'
const isDark = usePreferredDark()
const logoImage = computed(() => {
    let defaultLogos = {
        light: '/assets/images/default/darkLogo.svg',
        dark: '/assets/images/default/lightlogo.svg'
    };

    if (usePage().props.theme.mode === 'auto' || usePage().props.theme.mode === undefined) {
        return defaultLogos[isDark.value ? 'dark' : 'light'];
    }

    return usePage().props.theme.logoImage || defaultLogos[usePage().props.theme.mode];
});

</script>


<template>
  <div ref="subMenu" class="contents">
    <div class="relative box-border w-28 py-4 bg-slate-50 dark:bg-slate-800 z-20 flex flex-col border-r border-slate-300 dark:border-slate-600 px-4 h-screen"
    >
        <!-- Logo -->
        <Link :href="route('dashboard')" class="h-16 w-16 text-rose-600 mb-4 mx-auto">
        <img :src="logoImage" alt="Logo" class="h-16 w-16 object-cover"/>
        </Link>

      <!--Mobile Menu Hider-->
      <div class="flex sm:hidden items-center justify-center mb-4 bg-rose-500 rounded-full cursor-pointer" @click="$emit('hide')">
        <font-awesome-icon icon="left-long" size="xl"/>
      </div>

        <!-- Main Links -->
        <div
            class="flex flex-col flex-grow overflow-y-auto overflow-x-hidden scrollbar-thin scrollbar-thumb-rose-500 scrollbar-track-slate-200 overscroll-x-none pr-4 -mr-4 scroll-smooth">
            <!-- Link -->
            <template v-for="link in links" :key="link.id">
                <div @click="activeMainLink = link.id; showSubMenu = true" class="
            flex
            flex-col
            flex-shrink-0
            space-y-1
            items-center
            justify-center
            w-20
            py-2
            rounded-md
            text-center
            cursor-pointer
            select-none
          " :class="[
              { 'bg-rose-500 text-gray-50': activeMainLink === link.id || link.links.find(l => l.id === activeMainLink) },
              'transition duration-300',
          ]">
                    <!-- Icon -->
                    <font-awesome-icon :icon="link.icon" class="w-6 h-6" />
                    <!-- Label -->
                    <span class="text-[.65rem]">
                        {{  link.label  }}
                    </span>
                </div>
            </template>
        </div>
        <!-- Settings -->
        <Link :href="route('global-setting.index')"
            class="flex flex-shrink-0 justify-center items-center h-12 w-12 mx-auto border mb-4 rounded-full transition duration-300"
            :class="isSettingsRoute ? 'bg-rose-500 border-rose-500 text-gray-50' : 'bg-slate-100/75 border-slate-600 text-slate-600'">
        <font-awesome-icon icon="cog" class="w-6 h-6" />

        </Link>

        <!-- User Menu -->
        <div class="flex items-center justify-center">
            <user-menu />
        </div>
    </div>
    <!-- Sub Links -->

    <div class="fixed top-0 z-10 flex h-screen flex-col border-r border-t border-b dark:border-slate-600 px-4 w-56 bg-gradient-to-tl from-gray-800/75 to-gray-800 text-gray-50 rounded-r-md"
        :class="[
            subMenuVisible ? 'left-28' : '-left-56',
            docked ? 'rounded-r-none' : '',
            'transition-all duration-700'
        ]" @click="hideSubMenu">
        <!-- Firm Info -->
        <div class="flex flex-col h-20 justify-center items-center">
            <!-- Firm Name -->
            <span class="text-2xl font-bold"> Kalite Sihirbazı </span>
            <!-- Firm Slogan -->
            <span class="text-xs font-semibold"> Yaşam için kalite </span>
        </div>

        <!-- Sub Links -->
        <div v-if="activeMainLink" class="mt-6 space-y-1">
            <!-- Sub Link -->
            <template v-for="subLink in links.find(l => l.id === activeMainLink).links" :key="subLink.id">
                <Link :href="route(subLink.link)"
                    class="flex items-center space-x-2 p-2 rounded-md hover:bg-rose-600/75 cursor-pointer text-sm"
                    :class="[
                        { 'bg-rose-600/75': subLink.id === activeSubLinkId }
                    ]">
                <!-- Icon -->
                <font-awesome-icon :icon="subLink.icon" />
                <!-- Label -->
                <span>
                    {{  subLink.label  }}
                </span>
                </Link>
            </template>
        </div>

        <!-- Pin Button (large screens only) -->
        <button v-if="largeScreen" type="button"
                class="mt-auto mb-4 flex w-full items-center space-x-2 rounded-md p-2 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition duration-300"
                :class="{ 'bg-white/10 text-white': pinned }"
                :title="pinned ? 'Sabitlemeyi kaldır' : 'Menüyü sabitle'"
                :aria-pressed="pinned"
                @click.stop="sideMenu.togglePin()">
            <font-awesome-icon :icon="pinned ? 'thumbtack-slash' : 'thumbtack'" class="w-4" />
            <span>{{ pinned ? 'Sabitlemeyi kaldır' : 'Sabitle' }}</span>
        </button>
    </div>
  </div>
</template>

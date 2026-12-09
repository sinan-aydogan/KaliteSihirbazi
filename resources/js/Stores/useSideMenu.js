import { defineStore } from "pinia";
import { computed, ref } from "vue";
import { breakpointsTailwind, useBreakpoints } from "@vueuse/core";

/*
 * İkincil (flyout) menünün büyük ekranlarda sabitlenmesi.
 * `pinned` tercihi localStorage'da tutulur; sabitleme yalnızca lg ve üzeri
 * ekranlarda ve aktif bir ana menü seçiliyken devreye girer.
 */
export const useSideMenuStore = defineStore("sideMenu", () => {
    const pinned = ref(false);
    const hasActiveMenu = ref(false);

    const breakpoints = useBreakpoints(breakpointsTailwind);
    const largeScreen = breakpoints.greaterOrEqual("lg");

    const docked = computed(() => pinned.value && largeScreen.value && hasActiveMenu.value);

    const togglePin = () => {
        pinned.value = !pinned.value;
    };

    return { pinned, hasActiveMenu, largeScreen, docked, togglePin };
}, {
    persist: {
        pick: ["pinned"],
    },
});

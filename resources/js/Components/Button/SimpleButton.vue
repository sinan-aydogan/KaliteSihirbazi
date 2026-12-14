<script setup>
import {Link} from "@inertiajs/vue3";
import {computed} from 'vue'

const props = defineProps({
    type: {
        type: String,
        default: 'button',
    },
    color: {
        type: String,
        default: 'blue'
    },
    size: {
        type: String,
        default: null
    },
    disabled: {
        type: Boolean,
        default: false
    },
    fullSize: {
        type: Boolean,
        default: false
    },
    label: {
        type: String,
        default: ''
    },
    link: String,
    loading: Boolean,
    download: Boolean
})

const colors = {
    blue: 'bg-sky-600 hover:bg-sky-500 text-sky-50 focus:ring-sky-600',
    red: 'bg-rose-600 hover:bg-red-500 text-rose-50 focus:ring-rose-600',
    green: 'bg-green-600 hover:bg-green-500 text-green-50 focus:ring-green-600',
    orange: 'bg-amber-600 hover:bg-amber-500 hover:bg-amber-500 text-amber-50 focus:ring-amber-600',
    neutral: 'bg-slate-600 hover:bg-slate-500 dark:bg-slate-600/75 dark:hover:bg-slate-500/75 text-slate-50 focus:ring-slate-600',
    // Aliases kept for existing call sites that reached for an intuitive name this map didn't have
    gray: 'bg-slate-600 hover:bg-slate-500 dark:bg-slate-600/75 dark:hover:bg-slate-500/75 text-slate-50 focus:ring-slate-600',
    amber: 'bg-amber-600 hover:bg-amber-500 text-amber-50 focus:ring-amber-600',
    purple: 'bg-purple-600 hover:bg-purple-500 text-purple-50 focus:ring-purple-600',
}

const componentType = computed(() => {
    if (props['link'] && props.type === 'route') {
        return Link
    }
    if (props['link'] && props.type === 'external') {
        return 'a'
    }
    if (!props['link']) {
        return 'button'
    }
})
</script>

<template>
    <div class="flex" :class="fullSize ? 'w-full' : 'w-fit'">
        <component
            :is="componentType"
            :type="type"
            :href="link ? link : ''"
            class="flex min-h-[2rem] items-center justify-center gap-2 whitespace-nowrap rounded-md border border-transparent px-4 py-2 text-sm font-medium text-white shadow-sm tracking-widest transition focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:cursor-not-allowed disabled:border-slate-300 disabled:bg-slate-200 disabled:text-slate-500 disabled:opacity-100 disabled:shadow-none dark:disabled:border-slate-600 dark:disabled:bg-slate-700 dark:disabled:text-slate-400"
            :class="[
                    colors[color],
                    {
                        'h-8 px-2' : size === 'slim',
                        'w-full' : fullSize,
                        'bg-opacity-25 pointer-events-none': loading
                    }
                    ]"
            :disabled="disabled || loading"
            @click="$emit('handleClick')"
            :download="download"
            :target="download ? '_blank' : ''"
        >
            <!--Loading-->
            <div v-if="loading"
                 class="h-full aspect-square border-2 border-b-transparent animate-spin rounded-full opacity-100"></div>
            <!--Label-->
            <span v-text="label" v-if="label"/>
            <!--Label Slot-->
            <slot v-else></slot>
        </component>
    </div>
</template>

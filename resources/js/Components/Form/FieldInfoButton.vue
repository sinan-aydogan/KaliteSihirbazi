<script setup>
import {ref} from "vue"
import Modal from "@/Components/Modal/Modal.vue"

defineProps({
    title: {
        type: String,
        required: true,
    },
    text: {
        type: String,
        default: "",
    },
})

const show = ref(false)
</script>

<template>
    <button
        type="button"
        class="inline-flex size-4 items-center justify-center rounded-full text-slate-400 transition hover:text-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-400/50 dark:text-slate-500 dark:hover:text-sky-400"
        @click="show = true"
    >
        <font-awesome-icon icon="circle-info" class="size-full"/>
    </button>

    <teleport to="body">
        <Modal v-model="show" :header="title" closeable close-button size="md">
            <p class="whitespace-pre-line text-sm text-slate-600 dark:text-slate-300" v-text="text"/>
        </Modal>
    </teleport>
</template>

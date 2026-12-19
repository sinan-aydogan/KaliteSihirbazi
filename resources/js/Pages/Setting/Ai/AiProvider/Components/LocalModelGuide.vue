<script setup>
/**
 * The bundled guides for the built-in local models, shown from "Yerel Modelleri Yönet".
 * The text lives in docs/yerel-ai/*.md (read by people on GitHub too) and is bundled at build time.
 */
import {computed} from "vue"
import Modal from "@/Components/Modal/Modal.vue"
import renderMarkdown from "@/Functions/renderMarkdown.js"
import windowsGuide from "../../../../../../../docs/yerel-ai/windows-kurulum.md?raw"
import modelGuide from "../../../../../../../docs/yerel-ai/model-secimi.md?raw"

const props = defineProps({
    modelValue: {type: Boolean, default: false},
    // 'windows' | 'models'
    guide: {type: String, default: 'models'},
})
const emit = defineEmits(['update:modelValue'])

const show = computed({get: () => props.modelValue, set: (v) => emit('update:modelValue', v)})
const html = computed(() => renderMarkdown(props.guide === 'windows' ? windowsGuide : modelGuide))
</script>

<template>
    <teleport to="body">
        <Modal v-model="show" :header="guide === 'windows' ? 'Windows kurulum rehberi' : 'Model seçim rehberi'" closeable close-button size="3xl">
            <!-- the HTML comes from our own bundled Markdown, escaped by renderMarkdown -->
            <div class="text-sm leading-relaxed text-slate-700 dark:text-slate-200" v-html="html"/>
        </Modal>
    </teleport>
</template>

<script setup>
/**
 * Shows AI output as formatted text. One component for every place an AI answer is displayed,
 * so headings, lists, bold and tables look the same everywhere. The text is escaped by
 * renderMarkdown before any tag is produced, so model output can never inject HTML.
 */
import {computed, onBeforeUnmount, ref} from "vue"
import {useI18n} from "vue-i18n"
import renderMarkdown from "@/Functions/renderMarkdown.js"

const {t} = useI18n()

const props = defineProps({
    text: {type: String, default: ''},
    // a small "copy" button in the corner (copies the original Markdown text)
    copyable: {type: Boolean, default: true},
})

const html = computed(() => renderMarkdown(props.text))

const copied = ref(false)
let resetTimer = null

const copy = async () => {
    try {
        await navigator.clipboard.writeText(props.text)
    } catch {
        // clipboard API needs a secure context; fall back for plain-http intranet installs
        const area = document.createElement('textarea')
        area.value = props.text
        area.style.position = 'fixed'
        area.style.opacity = '0'
        document.body.appendChild(area)
        area.select()
        document.execCommand('copy')
        area.remove()
    }
    copied.value = true
    clearTimeout(resetTimer)
    resetTimer = setTimeout(() => copied.value = false, 2000)
}

onBeforeUnmount(() => clearTimeout(resetTimer))
</script>

<template>
    <div>
        <div v-if="copyable && text" class="mb-1 flex justify-end">
            <button type="button"
                    class="rounded px-2 py-1 text-xs text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                    :title="t('ai.copyText')" @click="copy">
                <font-awesome-icon :icon="copied ? 'check' : 'copy'"/>
                <span class="ml-1" v-text="copied ? t('ai.copied') : t('ai.copyText')"/>
            </button>
        </div>
        <!-- the HTML is produced by renderMarkdown, which escapes the source first -->
        <div class="break-words text-sm leading-relaxed [&>*:first-child]:mt-0 [&>*:last-child]:mb-0" v-html="html"/>
    </div>
</template>

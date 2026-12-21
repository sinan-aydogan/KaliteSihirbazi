<script setup>
/*
 * A controlled copy: the revision in force with a stamp on every sheet (who printed it, when, which revision) and a notice
 * that the copy is valid only on the day it was printed. A PDF is drawn page by page with pdf.js, an image as it is, so the
 * stamp is part of what the browser prints. The print is written to the document's access trail when the browser starts printing.
 */
import {computed, onBeforeUnmount, onMounted, ref} from "vue";
import axios from "axios";
import {Head} from "@inertiajs/vue3";
import {useFormat} from "@/Stores/useFormat";
import Translates from "./translates";
import * as pdfjs from "pdfjs-dist";
import pdfWorker from "pdfjs-dist/build/pdf.worker.min.mjs?url";

pdfjs.GlobalWorkerOptions.workerSrc = pdfWorker;

const {t} = Translates();
const format = useFormat();

const props = defineProps({
    document: {type: Object, required: true},
    kind: {type: String, required: true},
    fileUrl: {type: String, required: true},
    logUrl: {type: String, required: true},
    printedBy: {type: String, required: true},
    printedAt: {type: String, required: true},
})

const pages = ref([])   // data URLs of the drawn pages
const loading = ref(true)
const failed = ref('')

const printedAtText = computed(() => format.dateTime(props.printedAt))
const stamp = computed(() => t('print.stamp', {code: props.document.code, version: props.document.version, user: props.printedBy, date: printedAtText.value}))

const loadPdf = async () => {
    const pdf = await pdfjs.getDocument({url: props.fileUrl, withCredentials: true}).promise
    for (let number = 1; number <= pdf.numPages; number++) {
        const page = await pdf.getPage(number)
        const viewport = page.getViewport({scale: 2})
        const canvas = window.document.createElement('canvas')
        canvas.width = viewport.width
        canvas.height = viewport.height
        await page.render({canvasContext: canvas.getContext('2d'), viewport}).promise
        pages.value.push(canvas.toDataURL('image/jpeg', 0.92))
    }
}

onMounted(async () => {
    try {
        if (props.kind === 'pdf') await loadPdf()
        else pages.value.push(props.fileUrl)
    } catch {
        failed.value = t('print.failed')
    } finally {
        loading.value = false
    }
})

/*The print is recorded when the browser starts printing, whether through the button or the keyboard; once per print*/
let logged = false
const onBeforePrint = () => {
    if (logged) return
    logged = true
    axios.post(props.logUrl).catch(() => {})
}
const onAfterPrint = () => { logged = false }
window.addEventListener('beforeprint', onBeforePrint)
window.addEventListener('afterprint', onAfterPrint)
onBeforeUnmount(() => {
    window.removeEventListener('beforeprint', onBeforePrint)
    window.removeEventListener('afterprint', onAfterPrint)
})

const print = () => window.print()
const closeWindow = () => window.close()
</script>

<template>
    <Head :title="t('print.pageTitle', {code: document.code})"/>

    <div class="min-h-screen bg-slate-200 print:bg-white">
        <!--Toolbar: not printed-->
        <div class="print:hidden sticky top-0 z-10 flex items-center justify-between gap-3 bg-slate-800 px-4 py-3 text-white">
            <div class="text-sm">
                <div class="font-semibold">{{ document.code }} — {{ document.name }}</div>
                <div class="text-slate-300" v-text="t('print.hint', {version: document.version})"></div>
            </div>
            <div class="flex gap-2">
                <button type="button" class="rounded bg-slate-600 px-3 py-1.5 text-sm hover:bg-slate-500" @click="closeWindow">{{ t('print.close') }}</button>
                <button type="button" class="rounded bg-sky-600 px-4 py-1.5 text-sm font-medium hover:bg-sky-500 disabled:opacity-50" :disabled="loading || !pages.length" @click="print">{{ t('print.print') }}</button>
            </div>
        </div>

        <p v-if="loading" class="print:hidden p-8 text-center text-slate-600" v-text="t('print.preparing')"></p>
        <p v-else-if="failed" class="print:hidden p-8 text-center text-red-700">{{ failed }}</p>

        <div class="flex flex-col items-center gap-6 py-6 print:block print:gap-0 print:py-0">
            <section v-for="(page, index) in pages" :key="index" class="sheet relative overflow-hidden bg-white shadow print:shadow-none">
                <header class="stamp stamp-top">{{ stamp }}</header>
                <img :src="page" class="page-image" alt="">
                <div class="watermark" aria-hidden="true">{{ t('print.watermark') }}</div>
                <footer class="stamp stamp-bottom">
                    {{ t('print.validity', {date: printedAtText, page: index + 1, total: pages.length}) }}
                </footer>
            </section>
        </div>
    </div>
</template>

<style scoped>
.sheet { width: 210mm; height: 297mm; }
.page-image { position: absolute; inset: 11mm 6mm; width: calc(100% - 12mm); height: calc(100% - 22mm); object-fit: contain; }
.stamp { position: absolute; left: 0; right: 0; text-align: center; font: 600 8pt/1.2 ui-sans-serif, system-ui, sans-serif; color: #b91c1c; letter-spacing: .02em; }
.stamp-top { top: 4mm; }
.stamp-bottom { bottom: 4mm; font-weight: 400; color: #475569; font-size: 7pt; }
.watermark { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; transform: rotate(-35deg); font: 800 56pt/1 ui-sans-serif, system-ui, sans-serif; color: rgba(185, 28, 28, .07); pointer-events: none; white-space: nowrap; }
@media print {
    @page { size: A4; margin: 0; }
    .sheet { break-after: page; page-break-after: always; }
    .sheet:last-child { break-after: auto; page-break-after: auto; }
}
</style>

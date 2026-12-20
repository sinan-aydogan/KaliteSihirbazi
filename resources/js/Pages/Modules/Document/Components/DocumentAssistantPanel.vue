<script setup>
/*
 * The document agents' tools on the document screen: correct the text on instruction ("replace x with y"), ask a question,
 * translate, and explain what a revision changed. Everything they write is a proposal that a person reads; a correction
 * only becomes a new draft revision once the person has accepted the changes one by one.
 */
import {computed, onBeforeUnmount, ref} from "vue";
import {router} from "@inertiajs/vue3";
import axios from "axios";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue";
import {postEventStream} from "@/Functions/streamAi.js";

const props = defineProps({ai: {type: Object, required: true}})
const emit = defineEmits(['refresh'])

const assist = computed(() => props.ai.assist ?? {})
const tools = computed(() => [
    assist.value.revise && ['revise', 'Talimatla düzelt'],
    assist.value.ask && ['ask', 'Soru sor'],
    assist.value.translate && ['translate', 'Çevir'],
    assist.value.summary && ['summary', 'Ne değişti?'],
].filter(Boolean))

const tool = ref(null)
const busy = ref(false)
const error = ref('')
let controller = null
const open = (key) => { tool.value = tool.value === key ? null : key; error.value = '' }

const run = async (route_, payload, handlers) => {
    error.value = ''
    busy.value = true
    controller = new AbortController()
    try {
        await postEventStream(route_, payload, {signal: controller.signal, ...handlers})
    } catch (e) {
        if (e.name !== 'AbortError') error.value = e.message
    } finally {
        busy.value = false
    }
}
const stop = () => controller?.abort()
onBeforeUnmount(stop)

/*Correct on instruction*/
const instruction = ref('')
const proposal = ref(null)
const accepted = ref([])
const propose = () => run(route('document-version.ai-revise', props.ai.version_id), {instruction: instruction.value}, {
    onDone: (data) => {
        proposal.value = data
        accepted.value = data.changes.map((c) => c.status === 'ok')
    },
})
const reasons = {not_found: 'metinde bulunamadı', ambiguous: 'metinde birden çok yerde geçiyor', invalid: 'geçersiz değişiklik'}
const chosen = computed(() => proposal.value ? proposal.value.changes.filter((c, i) => accepted.value[i] && c.status === 'ok') : [])
const applying = ref(false)
const apply = () => {
    applying.value = true
    router.post(route('document-version.ai-revise-apply', props.ai.version_id), {
        instruction: instruction.value,
        changes: chosen.value.map(({find, replace, reason}) => ({find, replace, reason})),
    }, {
        preserveScroll: true,
        onSuccess: () => { proposal.value = null; instruction.value = ''; tool.value = null; emit('refresh') },
        onFinish: () => applying.value = false,
    })
}

/*Ask*/
const question = ref('')
const answer = ref('')
const ask = () => {
    answer.value = ''
    return run(route('document-version.ai-ask', props.ai.version_id), {question: question.value}, {
        onDelta: (piece) => answer.value += piece,
        onDone: (data) => answer.value = data.answer + (data.truncated ? '\n\n(Doküman uzun olduğu için soruyla ilgili bölümlere bakıldı.)' : ''),
    })
}

/*Translate*/
const language = ref('en')
const translation = ref('')
const progress = ref('')
const translate = () => {
    translation.value = ''
    progress.value = ''
    return run(route('document-version.ai-translate', props.ai.version_id), {language: language.value}, {
        onStatus: (s) => { if (s.state === 'piece') progress.value = `Bölüm ${s.index}/${s.total}` },
        onDelta: (piece) => translation.value += piece,
        onDone: (data) => { translation.value = data.text; progress.value = data.truncated ? 'Doküman çok uzun: yalnızca ilk bölümleri çevrildi.' : '' },
    })
}
const downloading = ref(false)
const downloadDocx = async () => {
    downloading.value = true
    try {
        const {data} = await axios.post(route('document-ai.docx'), {text: translation.value, title: 'Çeviri'}, {responseType: 'blob'})
        const url = URL.createObjectURL(data)
        const link = Object.assign(document.createElement('a'), {href: url, download: 'ceviri.docx'})
        link.click()
        URL.revokeObjectURL(url)
    } finally {
        downloading.value = false
    }
}

/*What changed*/
const summary = ref('')
const explain = () => {
    summary.value = ''
    return run(route('document-version.ai-change-summary', props.ai.version_id), {}, {
        onDelta: (piece) => summary.value += piece,
        onDone: (data) => { summary.value = data.text; emit('refresh') },
    })
}

const info = "Yapay zeka belge üzerinde dört iş yapabilir:\n• Talimatla düzelt: 'Kalibrasyon sıklığını altı ay yap' gibi bir talimat yazarsınız; hangi ifadenin neyle değişeceği tek tek listelenir. Siz kabul ettiklerinizle yeni bir revizyon TASLAĞI oluşur. Dosya metin tabanlı yeniden yazıldığından özgün biçimlendirme (tablo, görsel) korunmaz.\n• Soru sor: yanıt yalnızca doküman metnine dayanır.\n• Çevir: İngilizce/Türkçe çeviri; .docx olarak indirilebilir.\n• Ne değişti?: önceki sürümle farkı sade bir dille özetler ve revizyonla birlikte saklar.\n\nYapay zekanın yazdıkları öneridir; kontrol etmeden kullanmayın."
</script>

<template>
    <div v-if="tools.length" class="mt-4 flex flex-col gap-2 border-t border-slate-200 pt-3 dark:border-slate-700">
        <h5 class="flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-slate-400">
            <font-awesome-icon icon="wand-magic-sparkles"/> Yapay Zeka Asistanı
            <FieldInfoButton title="Yapay zeka asistanı" :text="info"/>
        </h5>
        <div class="flex flex-wrap gap-2">
            <SimpleButton v-for="[key, label] in tools" :key="key" size="slim" :color="tool === key ? 'blue' : 'neutral'" :label="label" @click="open(key)"/>
        </div>

        <!--Correct on instruction-->
        <div v-if="tool === 'revise'" class="flex flex-col gap-2">
            <textarea v-model="instruction" rows="2" :disabled="busy" placeholder="Örn: Kalibrasyon sıklığını yılda bir yerine altı ayda bir olarak düzelt."
                      class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
            <div class="flex items-center gap-2">
                <SimpleButton v-if="!busy" size="slim" color="blue" label="Değişiklikleri öner" :disabled="instruction.trim().length < 5" @click="propose"/>
                <SimpleButton v-else size="slim" color="red" label="Durdur" @click="stop"/>
                <span v-if="busy" class="flex items-center gap-2 text-xs text-slate-500"><font-awesome-icon icon="spinner" spin/> Hazırlanıyor…</span>
            </div>
            <template v-if="proposal">
                <p v-if="!proposal.readable" class="text-sm text-red-600">Yapay zekanın yanıtı okunamadı; talimatı daha açık yazıp yeniden deneyin.</p>
                <p v-else-if="!proposal.changes.length" class="text-sm text-slate-500">Bu talimat için metinde değiştirilecek bir yer bulunamadı.</p>
                <ul class="flex flex-col gap-2">
                    <li v-for="(change, i) in proposal.changes" :key="i" class="rounded border p-2 text-sm dark:border-slate-600" :class="change.status !== 'ok' ? 'opacity-60' : ''">
                        <label class="flex items-start gap-2">
                            <input v-model="accepted[i]" type="checkbox" :disabled="change.status !== 'ok'" class="mt-1 rounded"/>
                            <span class="min-w-0">
                                <span class="block rounded bg-red-50 px-1 text-red-800 line-through dark:bg-red-900/20 dark:text-red-200" v-text="change.find"/>
                                <span class="mt-1 block rounded bg-emerald-50 px-1 text-emerald-800 dark:bg-emerald-900/20 dark:text-emerald-200" v-text="change.replace"/>
                                <span v-if="change.reason" class="mt-1 block text-xs text-slate-500" v-text="change.reason"/>
                                <span v-if="change.status !== 'ok'" class="mt-1 block text-xs text-amber-700">Uygulanamaz: {{ reasons[change.status] }}</span>
                            </span>
                        </label>
                    </li>
                </ul>
                <p v-if="proposal.notes" class="text-xs text-slate-600 dark:text-slate-300">Yapay zeka notu: {{ proposal.notes }}</p>
                <p v-if="proposal.truncated" class="text-xs text-amber-700">Doküman uzun olduğu için yalnızca talimatla ilgili bölümlere bakıldı; başka yerlerde de değişiklik gerekebilir.</p>
                <SimpleButton v-if="chosen.length" size="slim" color="green" :loading="applying" :label="`Seçilen ${chosen.length} değişiklikle yeni revizyon taslağı oluştur`" @click="apply"/>
            </template>
        </div>

        <!--Ask-->
        <div v-if="tool === 'ask'" class="flex flex-col gap-2">
            <textarea v-model="question" rows="2" :disabled="busy" placeholder="Örn: Kalibrasyon sertifikaları nerede saklanır?"
                      class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
            <div class="flex items-center gap-2">
                <SimpleButton v-if="!busy" size="slim" color="blue" label="Sor" :disabled="question.trim().length < 3" @click="ask"/>
                <SimpleButton v-else size="slim" color="red" label="Durdur" @click="stop"/>
            </div>
            <p v-if="answer" class="whitespace-pre-line rounded bg-slate-50 p-2 text-sm dark:bg-slate-800" v-text="answer"/>
        </div>

        <!--Translate-->
        <div v-if="tool === 'translate'" class="flex flex-col gap-2">
            <div class="flex items-center gap-2 text-sm">
                <select v-model="language" :disabled="busy" class="h-9 rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600">
                    <option value="en">Türkçe → İngilizce</option>
                    <option value="tr">İngilizce → Türkçe</option>
                </select>
                <SimpleButton v-if="!busy" size="slim" color="blue" label="Çevir" @click="translate"/>
                <SimpleButton v-else size="slim" color="red" label="Durdur" @click="stop"/>
                <span v-if="progress" class="text-xs text-slate-500" v-text="progress"/>
            </div>
            <template v-if="translation">
                <textarea :value="translation" rows="10" readonly class="w-full rounded-lg border-slate-300 text-xs dark:bg-slate-900/30 dark:border-slate-600"/>
                <SimpleButton v-if="!busy" size="slim" color="neutral" :loading="downloading" label="Word (.docx) olarak indir" @click="downloadDocx"/>
            </template>
        </div>

        <!--What changed-->
        <div v-if="tool === 'summary'" class="flex flex-col gap-2">
            <p v-if="ai.change_summary && !summary" class="whitespace-pre-line rounded bg-slate-50 p-2 text-sm dark:bg-slate-800" v-text="ai.change_summary"/>
            <div class="flex items-center gap-2">
                <SimpleButton v-if="!busy" size="slim" color="blue" :label="ai.change_summary ? 'Özeti yenile' : 'Ne değişti özetini oluştur'" @click="explain"/>
                <SimpleButton v-else size="slim" color="red" label="Durdur" @click="stop"/>
            </div>
            <p v-if="summary" class="whitespace-pre-line rounded bg-slate-50 p-2 text-sm dark:bg-slate-800" v-text="summary"/>
        </div>

        <p v-if="error" class="text-sm text-red-600" v-text="error"/>
    </div>
</template>

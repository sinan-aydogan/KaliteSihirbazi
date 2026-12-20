<script setup>
/*
 * "Yapay zekayla hazırla" in the new-document form: the person writes what the document is for and what it should cover,
 * the drafting agent writes a draft (streamed), the person edits it. What is kept is saved as a .docx, the file of the
 * first revision, when the document is created without an uploaded file. It is a draft: a person reads it, and it
 * goes through the normal review and approval.
 */
import {computed, onBeforeUnmount, ref} from "vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import FieldInfoButton from "@/Components/Form/FieldInfoButton.vue";
import {postEventStream} from "@/Functions/streamAi.js";

const props = defineProps({
    modelValue: {type: String, default: ''},
    name: {type: String, default: ''},
    documentTypeId: {type: [Number, String], default: null},
    hasFile: {type: Boolean, default: false},
})
const emit = defineEmits(['update:modelValue'])

const open = ref(false)
const brief = ref('')
const busy = ref(false)
const error = ref('')
const examples = ref([])
let controller = null

const ready = computed(() => props.name.trim().length > 0 && props.documentTypeId && brief.value.trim().length >= 10)

const write = async () => {
    error.value = ''
    examples.value = []
    busy.value = true
    controller = new AbortController()
    emit('update:modelValue', '')
    let text = ''
    try {
        await postEventStream(route('document-ai.draft'), {name: props.name, document_type_id: props.documentTypeId, brief: brief.value}, {
            signal: controller.signal,
            onDelta: (piece) => { text += piece; emit('update:modelValue', text) },
            onDone: (data) => { emit('update:modelValue', data.text); examples.value = data.examples ?? [] },
        })
    } catch (e) {
        if (e.name !== 'AbortError') error.value = e.message
    } finally {
        busy.value = false
    }
}
const stop = () => controller?.abort()
onBeforeUnmount(stop)

const info = "Doküman adını ve türünü seçtikten sonra buraya dokümanın amacını ve içermesi gereken ana noktaları yazın (örn. 'Ölçüm cihazlarının yıllık kalibrasyon planı, sorumlular ve kayıtlar anlatılacak'). Yapay zeka, aynı türdeki onaylı dokümanlarınızın yapısını ve üslubunu örnek alarak bir taslak yazar.\n\nBilmediği ayrıntıları uydurmaz, [DOLDURULACAK: ...] diye işaretler; bunları doldurun. Taslak yalnızca bir başlangıçtır: kaydettiğinizde .docx dosyası olarak eklenir ve diğer dokümanlar gibi inceleme ve onaydan geçer."
</script>

<template>
    <div class="col-span-6 rounded-lg border border-violet-200 bg-violet-50/60 p-3 dark:border-violet-800 dark:bg-violet-900/10">
        <button type="button" class="flex w-full items-center justify-between text-left" @click="open = !open">
            <span class="flex items-center gap-2 text-sm font-semibold text-violet-800 dark:text-violet-200">
                <font-awesome-icon icon="wand-magic-sparkles"/> Yapay zekayla hazırla
                <FieldInfoButton title="Yapay zekayla doküman hazırlama" :text="info"/>
            </span>
            <font-awesome-icon :icon="open ? 'chevron-up' : 'chevron-down'" class="text-slate-400"/>
        </button>

        <div v-if="open" class="mt-3 flex flex-col gap-2">
            <p v-if="hasFile" class="rounded bg-amber-100 p-2 text-xs text-amber-800">Bir dosya seçtiniz; dosya yüklenirse taslak kullanılmaz. Taslağı kullanmak için dosyayı kaldırın.</p>
            <label class="text-xs font-medium">Dokümanın amacı ve içermesi gerekenler</label>
            <textarea v-model="brief" rows="3" :disabled="busy" placeholder="Örn: Ölçüm cihazlarının yıllık kalibrasyon planı hazırlanacak; sorumlular, kalibrasyon sertifikalarının saklanması ve uygunsuz çıkan cihazlar için yapılacaklar anlatılacak."
                      class="w-full rounded-lg border-slate-300 text-sm dark:bg-slate-900/30 dark:border-slate-600"/>
            <p v-if="!name || !documentTypeId" class="text-xs text-slate-500">Önce doküman adını ve türünü girin.</p>
            <div class="flex gap-2">
                <SimpleButton v-if="!busy" size="slim" color="purple" :disabled="!ready" @click="write">
                    <font-awesome-icon icon="wand-magic-sparkles" class="mr-2"/><span>{{ modelValue ? 'Taslağı yeniden yaz' : 'Taslağı yaz' }}</span>
                </SimpleButton>
                <SimpleButton v-else size="slim" color="red" label="Durdur" @click="stop"/>
                <span v-if="busy" class="flex items-center gap-2 text-xs text-slate-500"><font-awesome-icon icon="spinner" spin/> Yazılıyor…</span>
            </div>
            <p v-if="error" class="text-sm text-red-600" v-text="error"/>

            <template v-if="modelValue || busy">
                <label class="text-xs font-medium">Taslak (düzenleyebilirsiniz)</label>
                <textarea :value="modelValue" rows="12" :readonly="busy" @input="emit('update:modelValue', $event.target.value)"
                          class="w-full rounded-lg border-slate-300 font-mono text-xs dark:bg-slate-900/30 dark:border-slate-600"/>
                <p v-if="examples.length" class="text-xs text-slate-500">Örnek alınan onaylı dokümanlar: {{ examples.join(', ') }}</p>
                <p class="text-xs text-slate-500">Doküman oluşturulduğunda bu metin .docx dosyası olarak eklenir. "[DOLDURULACAK: …]" yerlerini doldurmayı unutmayın.</p>
            </template>
        </div>
    </div>
</template>

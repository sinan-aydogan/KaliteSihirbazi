<script setup>
import {ref} from "vue"
import {useForm} from "@inertiajs/vue3"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import Badge from "@/Components/Badge/Badge.vue"
import Modal from "@/Components/Modal/Modal.vue"
import {useFormat} from "@/Stores/useFormat.js"

/* Exam of the training: definition and results for managers, a link for participants */
const props = defineProps({educationId: {type: Number, required: true}, quiz: {type: Object, required: true}})
const format = useFormat()
const showEditor = ref(false)
const form = useForm({pass_score: 70, max_attempts: null, is_open: false, questions: []})

const newQuestion = () => ({text: '', options: ['', ''], correct: 0})
const openEditor = () => {
    const d = props.quiz.definition
    form.clearErrors()
    form.pass_score = d?.pass_score ?? 70
    form.max_attempts = d ? d.max_attempts : 3
    form.is_open = d?.is_open ?? false
    form.questions = d ? JSON.parse(JSON.stringify(d.questions)) : [newQuestion()]
    showEditor.value = true
}
const removeOption = (question, index) => {
    question.options.splice(index, 1)
    if (question.correct === index) question.correct = 0
    else if (question.correct > index) question.correct--
}
const save = () => form
    .transform(d => ({...d, max_attempts: d.max_attempts || null}))
    .put(route('education-quiz.update', props.educationId), {preserveScroll: true, onSuccess: () => showEditor.value = false})

const inputClass = 'w-full rounded-lg border-slate-300 dark:bg-slate-900/30 dark:border-slate-600 text-sm'
</script>

<template>
    <div v-if="quiz.canManage || quiz.canOpen" class="col-span-12">
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 shadow">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <h3 class="text-lg font-semibold">Sınav</h3>
                    <Badge v-if="quiz.definition" :color="quiz.definition.is_open ? 'green' : 'neutral'">{{ quiz.definition.is_open ? 'Açık' : 'Kapalı' }}</Badge>
                </div>
                <div class="flex gap-2">
                    <simple-button v-if="quiz.canOpen" type="route" :link="route('education-quiz.show', educationId)" color="green" size="sm">Sınavım</simple-button>
                    <simple-button v-if="quiz.canManage" color="blue" size="sm" @click="openEditor">{{ quiz.definition ? 'Sınavı düzenle' : 'Sınav oluştur' }}</simple-button>
                </div>
            </div>
            <template v-if="quiz.canManage">
                <p v-if="quiz.definition" class="text-sm text-slate-500 mt-2">
                    {{ quiz.definition.questions.length }} soru, geçme puanı {{ quiz.definition.pass_score }}, {{ quiz.definition.max_attempts ? `en çok ${quiz.definition.max_attempts} deneme` : 'deneme sınırı yok' }}.
                </p>
                <p v-else class="text-sm text-slate-500 mt-2">Sınav tanımlanırsa, katıldı olarak işaretlenen kişiler sınava kendi hesaplarından girer; puan ve başarı durumu kendiliğinden yazılır.</p>
                <div v-if="quiz.attempts.length" class="overflow-x-auto mt-3">
                    <table class="w-full text-sm">
                        <thead class="text-slate-500 text-left"><tr><th class="py-1">Katılımcı</th><th>Tarih</th><th>Puan</th><th>Sonuç</th></tr></thead>
                        <tbody>
                        <tr v-for="a in quiz.attempts" :key="a.id" class="border-t border-slate-100 dark:border-slate-700">
                            <td class="py-1.5">{{ a.user?.name }}</td>
                            <td>{{ format.dateTime(a.created_at) }}</td>
                            <td>{{ a.score }} / {{ a.pass_score }}</td>
                            <td><Badge :color="a.passed ? 'green' : 'red'">{{ a.passed ? 'Geçti' : 'Kaldı' }}</Badge></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </template>
        </div>
    </div>

    <teleport to="body">
        <Modal v-model="showEditor" header="Eğitim sınavı" closeable close-button>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <label>Geçme puanı (100 üzerinden)
                    <input v-model.number="form.pass_score" type="number" min="1" max="100" :class="inputClass"/>
                    <span class="text-red-600 text-xs">{{ form.errors.pass_score }}</span>
                </label>
                <label>Deneme hakkı (boş: sınırsız)
                    <input v-model.number="form.max_attempts" type="number" min="1" max="20" :class="inputClass"/>
                    <span class="text-red-600 text-xs">{{ form.errors.max_attempts }}</span>
                </label>
                <label class="flex items-center gap-2 sm:col-span-2"><input v-model="form.is_open" type="checkbox" class="rounded"/>Sınav katılımcılara açık</label>
            </div>
            <div v-for="(q, i) in form.questions" :key="i" class="mt-4 pt-3 border-t border-slate-200 dark:border-slate-700 text-sm">
                <div class="flex justify-between mb-1">
                    <span class="font-semibold">Soru {{ i + 1 }}</span>
                    <button type="button" class="text-red-600" @click="form.questions.splice(i, 1)">Soruyu sil</button>
                </div>
                <textarea v-model="q.text" rows="2" :class="inputClass" :aria-label="`Soru ${i + 1} metni`"/>
                <span class="text-red-600 text-xs">{{ form.errors[`questions.${i}.text`] }}</span>
                <p class="text-xs text-slate-500 mt-1">Doğru seçeneği soldaki işaretle belirtin.</p>
                <div v-for="(o, j) in q.options" :key="j" class="mt-1">
                    <div class="flex items-center gap-2">
                        <input v-model="q.correct" type="radio" :name="`correct-${i}`" :value="j" :aria-label="`Doğru seçenek ${j + 1}`"/>
                        <input v-model="q.options[j]" type="text" :class="inputClass" :aria-label="`Seçenek ${j + 1}`"/>
                        <button v-if="q.options.length > 2" type="button" class="text-slate-400 hover:text-red-600" aria-label="Seçeneği sil" @click="removeOption(q, j)"><font-awesome-icon icon="circle-xmark"/></button>
                    </div>
                    <span class="text-red-600 text-xs">{{ form.errors[`questions.${i}.options.${j}`] }}</span>
                </div>
                <button v-if="q.options.length < 6" type="button" class="text-sky-600 mt-1" @click="q.options.push('')">Seçenek ekle</button>
            </div>
            <p class="text-red-600 text-xs mt-2">{{ form.errors.questions }}</p>
            <simple-button class="mt-3" size="sm" color="blue" @click="form.questions.push(newQuestion())">Soru ekle</simple-button>
            <template #footer>
                <SimpleButton label="Kaydet" color="green" :loading="form.processing" @click="save"/>
            </template>
        </Modal>
    </teleport>
</template>

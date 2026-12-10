<script setup>
import SettingLayout from "@/Layouts/SettingLayout.vue"
import {useForm} from "@inertiajs/vue3"
import Menu from "../menu"
import FormSection from "@/Components/Form/FormSection.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import SelectInput from "@/Components/Form/SelectInput.vue"
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import FormActionMessage from "@/Components/Form/FormActionMessage.vue"

const {links} = Menu()
const props = defineProps({value: {type: String, default: 'off'}})
const form = useForm({value: props.value})
const options = [
    {id: 'off', label: 'Kapalı'},
    {id: 'on', label: 'Açık: şifreyle imza zorunlu'},
]
const save = () => form.post(route('capa-signature-setting.update'), {preserveScroll: true})
</script>

<template>
    <SettingLayout :links="links" title="DÖF Ayarları" sub-title="Elektronik imza">
        <template #actionArea>
            <simple-button type="route" :link="route('capa.index')">
                <font-awesome-icon icon="fa-solid fa-left-long" class="mr-2"/>
                <span>Geri Dön</span>
            </simple-button>
        </template>

        <FormSection title="Elektronik İmza"
                     description="Açık olduğunda DÖF etkinlik doğrulaması (kapatma) kullanıcının şifresiyle imzalanır; kim, ne zaman, hangi kararla imzaladığı kayıt altına alınır.">
            <div class="flex justify-between items-center">
                <div class="mr-4">
                    <input-group>
                        <select-input v-model="form.value" :options="options" option-key="id"/>
                    </input-group>
                </div>
                <transition mode="out-in" name="fade">
                    <SimpleButton v-if="form.value !== value" label="Kaydet" :loading="form.processing" @click="save"/>
                    <FormActionMessage v-else :on="form.recentlySuccessful">Kaydedildi.</FormActionMessage>
                </transition>
            </div>
        </FormSection>
    </SettingLayout>
</template>

<script setup>
import {Head, useForm, router} from '@inertiajs/vue3';
import AuthenticationCard from '@/Components/Account/AuthenticationCard.vue';
import AuthenticationCardLogo from '@/Components/Account/AuthenticationCardLogo.vue';
import InputError from '@/Components/Account/InputError.vue';
import InputLabel from '@/Components/Account/InputLabel.vue';
import PrimaryButton from '@/Components/Account/PrimaryButton.vue';
import TextInput from '@/Components/Account/TextInput.vue';

const form = useForm({
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.put(route('password.change.update'), {
        onFinish: () => form.reset(),
    });
};

const logout = () => router.post(route('logout'));
</script>

<template>
    <Head title="Parolanızı Belirleyin"/>

    <AuthenticationCard>
        <template #logo>
            <AuthenticationCardLogo/>
        </template>

        <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            Geçici bir parolayla giriş yaptınız. Devam etmek için kendi parolanızı belirleyin.
            Parolanızı kimseyle paylaşmayın.
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="password" value="Yeni parola"/>
                <TextInput id="password" v-model="form.password" type="password" class="mt-1 block w-full" required autocomplete="new-password" autofocus/>
                <InputError class="mt-2" :message="form.errors.password"/>
            </div>
            <div>
                <InputLabel for="password_confirmation" value="Yeni parola (tekrar)"/>
                <TextInput id="password_confirmation" v-model="form.password_confirmation" type="password" class="mt-1 block w-full" required autocomplete="new-password"/>
            </div>

            <div class="flex items-center justify-between mt-4">
                <button type="button" class="text-sm text-gray-500 underline" @click="logout">Çıkış yap</button>
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Parolayı Kaydet
                </PrimaryButton>
            </div>
        </form>
    </AuthenticationCard>
</template>

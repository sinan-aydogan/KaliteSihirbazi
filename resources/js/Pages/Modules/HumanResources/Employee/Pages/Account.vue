<script setup>
import {computed, watch} from "vue"
import {router, useForm} from "@inertiajs/vue3"
import ShowPage from '@/Pages/Modules/HumanResources/Employee/ShowPage.vue'
import SimpleButton from "@/Components/Button/SimpleButton.vue"
import InputGroup from "@/Components/Form/InputGroup.vue"
import TextInput from "@/Components/Form/TextInput.vue"
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue"
import Badge from "@/Components/Badge/Badge.vue"
import AccountCredentialsModal from "@/Components/Account/AccountCredentialsModal.vue"

const props = defineProps({
    employee: Object,
    userAccount: Object,
    suggested: Object,
    roles: {type: Array, default: () => []},
    roleTemplates: {type: Array, default: () => []},
    defaultRole: String,
    canManage: Boolean,
})

const roleOptions = computed(() => props.roles.map(name => ({name})))
const templateOf = (name) => props.roleTemplates.find(r => r.name === name)?.description

const form = useForm({
    username: props.suggested?.username ?? '',
    email: props.suggested?.email ?? '',
    roles: props.roles.includes(props.defaultRole) ? [props.defaultRole] : [],
})
const openAccount = () => form.post(route('employee.account.store', props.employee.id), {preserveScroll: true})

const rolesForm = useForm({roles: [...(props.userAccount?.roles ?? [])]})
// The page is reused after the account is opened: refresh the role field
watch(() => props.userAccount?.roles, (roles) => { rolesForm.roles = [...(roles ?? [])] })
const saveRoles = () => rolesForm.put(route('user-management.update-roles', props.userAccount.id), {preserveScroll: true})

const toggleActive = () => router.put(route('user-management.update-active', props.userAccount.id), {active: !props.userAccount.is_active}, {preserveScroll: true})
const resetPassword = () => {
    if (confirm('Yeni bir geçici parola oluşturulacak ve açık oturumlar kapatılacak. Devam edilsin mi?')) {
        router.post(route('user-management.reset-password', props.userAccount.id), {}, {preserveScroll: true})
    }
}
const formatDateTime = (v) => v ? new Date(v).toLocaleString('tr-TR', {dateStyle: 'short', timeStyle: 'short'}) : 'Hiç giriş yapmadı'
</script>

<template>
    <ShowPage :employee="employee">
        <account-credentials-modal/>

        <!-- No account yet -->
        <div v-if="!userAccount" class="max-w-2xl space-y-4">
            <div class="rounded-lg border border-slate-200 dark:border-slate-700 p-4 text-sm text-slate-600 dark:text-slate-300">
                Bu çalışanın kullanıcı hesabı yok. Hesap açıldığında geçici bir parola oluşturulur; çalışan ilk girişte
                kendi parolasını belirler. E-postası olmayan çalışanlar kullanıcı adıyla (varsayılan: sicil no) giriş yapar.
            </div>
            <template v-if="canManage">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input-group label="Kullanıcı adı" label-for="username">
                        <text-input v-model="form.username" placeholder="Sicil no"/>
                    </input-group>
                    <input-group label="E-posta (isteğe bağlı)" label-for="email">
                        <text-input v-model="form.email" type="email"/>
                    </input-group>
                </div>
                <input-group label="Roller" label-for="roles">
                    <multi-select-input v-model="form.roles" :options="roleOptions" option-key="name" option-label="name"/>
                </input-group>
                <ul class="text-xs text-slate-500 space-y-1">
                    <li v-for="r in form.roles" :key="r" v-show="templateOf(r)"><strong>{{ r }}:</strong> {{ templateOf(r) }}</li>
                </ul>
                <simple-button color="green" :loading="form.processing" @click="openAccount">
                    <font-awesome-icon icon="user-plus" class="mr-2"/>Hesap Aç
                </simple-button>
            </template>
            <p v-else class="text-sm text-slate-500">Hesap açmak için kullanıcı yönetimi yetkisi gerekir.</p>
        </div>

        <!-- Existing account -->
        <div v-else class="max-w-3xl space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <div class="text-slate-500">Durum</div>
                    <badge :color="userAccount.is_active ? 'green' : 'red'">{{ userAccount.is_active ? 'Aktif' : 'Pasif' }}</badge>
                    <badge v-if="userAccount.must_change_password" color="orange" class="ml-1">Geçici parola</badge>
                </div>
                <div>
                    <div class="text-slate-500">Kullanıcı adı</div>
                    <div class="font-medium">{{ userAccount.username ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-slate-500">E-posta</div>
                    <div class="font-medium break-all">{{ userAccount.email ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-slate-500">Son giriş</div>
                    <div class="font-medium">{{ formatDateTime(userAccount.last_login_at) }}</div>
                </div>
            </div>

            <div>
                <input-group label="Roller">
                    <multi-select-input v-model="rolesForm.roles" :options="roleOptions" option-key="name" option-label="name" :disabled="!canManage"/>
                </input-group>
                <ul class="text-xs text-slate-500 space-y-1 mt-2">
                    <li v-for="r in rolesForm.roles" :key="r" v-show="templateOf(r)"><strong>{{ r }}:</strong> {{ templateOf(r) }}</li>
                </ul>
            </div>

            <div v-if="canManage" class="flex flex-wrap gap-2">
                <simple-button color="green" :loading="rolesForm.processing" @click="saveRoles">
                    <font-awesome-icon icon="floppy-disk" class="mr-2"/>Rolleri Kaydet
                </simple-button>
                <simple-button color="orange" @click="resetPassword">
                    <font-awesome-icon icon="key" class="mr-2"/>Parolayı Sıfırla
                </simple-button>
                <simple-button :color="userAccount.is_active ? 'red' : 'blue'" @click="toggleActive">
                    <font-awesome-icon :icon="userAccount.is_active ? 'user-lock' : 'user-check'" class="mr-2"/>
                    {{ userAccount.is_active ? 'Hesabı Pasif Yap' : 'Hesabı Aktif Et' }}
                </simple-button>
            </div>
        </div>
    </ShowPage>
</template>

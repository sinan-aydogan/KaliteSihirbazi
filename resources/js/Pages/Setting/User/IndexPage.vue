<script setup>
import {computed, ref} from "vue";
import {router, useForm} from "@inertiajs/vue3";
import {useI18n} from "vue-i18n";

/*Layouts*/
import SettingLayout from "@/Layouts/SettingLayout.vue";
import Menu from "@/Sources/settingMenu";

/*Components*/
import InnerTable from "@/Components/Table/InnerTable.vue";
import SimpleButton from "@/Components/Button/SimpleButton.vue";
import Badge from "@/Components/Badge/Badge.vue";
import Modal from "@/Components/Modal/Modal.vue";
import MultiSelectInput from "@/Components/Form/MultiSelectInput.vue";
import InputGroup from "@/Components/Form/InputGroup.vue";
import AccountCredentialsModal from "@/Components/Account/AccountCredentialsModal.vue";

const {t} = useI18n();
const {links} = Menu();

const props = defineProps({
    users: {type: Array, default: () => []},
    roles: {type: Array, default: () => []},
    roleTemplates: {type: Array, default: () => []},
    employeesWithoutAccount: {type: Array, default: () => []},
    defaultRole: String,
});

const roleOptions = props.roles.map((name) => ({name}));
const templateOf = (name) => props.roleTemplates.find(r => r.name === name)?.description

const headers = ref([
    {id: 'name', name: t('auth.name')},
    {id: 'login', name: 'Giriş'},
    {id: 'roles', name: t('settingMenu.roles')},
    {id: 'status', name: 'Durum'},
    {id: 'last_login_at', name: 'Son Giriş'},
    {id: 'actions', name: '', align: 'right'},
]);

/* Filter */
const filter = ref('all')
const filteredUsers = computed(() => props.users.filter(u => {
    if (filter.value === 'active') return u.is_active
    if (filter.value === 'passive') return !u.is_active
    if (filter.value === 'noRole') return !u.roles.length
    return true
}))

/* Roles */
const showModal = ref(false);
const form = useForm({
    id: null,
    roles: [],
});

const openManageRoles = (row) => {
    form.id = row.id;
    form.roles = [...row.roles];
    showModal.value = true;
};

const handleSubmit = () => {
    form.put(route('user-management.update-roles', {user: form.id}), {
        onSuccess: () => {
            showModal.value = false;
        },
    });
};

/* Active / password */
const toggleActive = (row) => router.put(route('user-management.update-active', row.id), {active: !row.is_active}, {preserveScroll: true})
const resetPassword = (row) => {
    if (confirm(`${row.name} için yeni bir geçici parola oluşturulacak ve açık oturumları kapatılacak. Devam edilsin mi?`)) {
        router.post(route('user-management.reset-password', row.id), {}, {preserveScroll: true})
    }
}

/* Open accounts for employees */
const showOpen = ref(false)
const openForm = useForm({employee_ids: []})
const allSelected = computed(() => openForm.employee_ids.length === props.employeesWithoutAccount.length && openForm.employee_ids.length > 0)
const toggleAll = () => {
    openForm.employee_ids = allSelected.value ? [] : props.employeesWithoutAccount.map(e => e.id)
}
const openAccounts = () => openForm.post(route('user-management.open-accounts'), {
    preserveScroll: true,
    onSuccess: () => {
        showOpen.value = false
        openForm.reset()
    },
})

const formatDateTime = (v) => v ? new Date(v).toLocaleString('tr-TR', {dateStyle: 'short', timeStyle: 'short'}) : '-'
</script>

<template>
    <setting-layout :title="t('settingMenu.users')" :sub-title="t('settingMenu.usersDesc')" :links="links">
        <template #actionArea>
            <simple-button color="green" @click="showOpen = true">
                <font-awesome-icon icon="user-plus" class="mr-2"/>
                Çalışanlara Hesap Aç ({{ employeesWithoutAccount.length }})
            </simple-button>
        </template>

        <account-credentials-modal/>

        <div class="flex flex-wrap gap-2 mb-3 text-sm">
            <button v-for="f in [{id: 'all', label: 'Tümü'}, {id: 'active', label: 'Aktif'}, {id: 'passive', label: 'Pasif'}, {id: 'noRole', label: 'Rolsüz'}]" :key="f.id"
                    class="px-3 py-1 rounded-full border"
                    :class="filter === f.id ? 'bg-sky-600 border-sky-600 text-white' : 'border-slate-300 dark:border-slate-600 text-slate-600 dark:text-slate-300'"
                    @click="filter = f.id">{{ f.label }}
            </button>
        </div>

        <InnerTable :data="filteredUsers" :headers="headers" :selectable="false">
            <!--Login-->
            <template #login="{props: row}">
                <div class="text-sm">
                    <div v-if="row.username" class="font-medium">{{ row.username }}</div>
                    <div class="text-slate-500 break-all">{{ row.email ?? '' }}</div>
                </div>
            </template>

            <!--Roles-->
            <template #roles="{props: row}">
                <div class="flex flex-wrap gap-1">
                    <Badge v-for="role in row.roles" :key="role" color="blue">{{ role }}</Badge>
                    <span v-if="!row.roles.length" class="text-slate-400 text-sm">{{ t('settingMenu.noRole') }}</span>
                </div>
            </template>

            <!--Status-->
            <template #status="{props: row}">
                <div class="flex flex-wrap gap-1">
                    <Badge :color="row.is_active ? 'green' : 'red'">{{ row.is_active ? 'Aktif' : 'Pasif' }}</Badge>
                    <Badge v-if="row.must_change_password" color="orange">Geçici parola</Badge>
                </div>
            </template>

            <template #last_login_at="{props: row}">
                <span class="text-sm">{{ formatDateTime(row.last_login_at) }}</span>
            </template>

            <!--Actions-->
            <template #actions="{props: row}">
                <div class="flex justify-end gap-3 text-sm whitespace-nowrap">
                    <button @click="openManageRoles(row)" class="hover:text-sky-600" :title="t('settingMenu.manageRoles')">
                        <font-awesome-icon icon="user-shield"/>
                    </button>
                    <button @click="resetPassword(row)" class="hover:text-amber-600" title="Parolayı sıfırla">
                        <font-awesome-icon icon="key"/>
                    </button>
                    <button @click="toggleActive(row)" :class="row.is_active ? 'hover:text-red-600' : 'hover:text-green-600'"
                            :title="row.is_active ? 'Hesabı pasif yap' : 'Hesabı aktif et'">
                        <font-awesome-icon :icon="row.is_active ? 'user-lock' : 'user-check'"/>
                    </button>
                </div>
            </template>
        </InnerTable>

        <teleport to="body">
            <Modal v-model="showModal" :header="t('settingMenu.manageRoles')" closeable close-button>
                <InputGroup :label="t('settingMenu.roles')" label-for="roles">
                    <MultiSelectInput v-model="form.roles" :options="roleOptions" optionKey="name" optionLabel="name"/>
                </InputGroup>
                <ul class="text-xs text-slate-500 space-y-1 mt-2">
                    <li v-for="r in form.roles" :key="r" v-show="templateOf(r)"><strong>{{ r }}:</strong> {{ templateOf(r) }}</li>
                </ul>
                <template #footer>
                    <SimpleButton :label="t('action.save')" color="green" @click="handleSubmit" :loading="form.processing"/>
                </template>
            </Modal>

            <Modal v-model="showOpen" header="Çalışanlara Hesap Aç" closeable close-button>
                <div class="space-y-3 text-sm">
                    <p class="text-slate-600 dark:text-slate-300">
                        Seçilen çalışanlara sicil numarası kullanıcı adı olacak şekilde hesap açılır ve
                        <strong>{{ defaultRole }}</strong> rolü verilir. Geçici parolalar bir kez gösterilir; ilk girişte değiştirilir.
                    </p>
                    <div v-if="employeesWithoutAccount.length" class="max-h-96 overflow-y-auto border border-slate-200 dark:border-slate-700 rounded">
                        <table class="w-full">
                            <thead class="sticky top-0 bg-slate-50 dark:bg-slate-800">
                            <tr class="text-left">
                                <th class="p-2 w-8"><input type="checkbox" :checked="allSelected" @change="toggleAll"></th>
                                <th class="p-2">Sicil</th>
                                <th class="p-2">Ad Soyad</th>
                                <th class="p-2">Birim</th>
                                <th class="p-2">E-posta</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="e in employeesWithoutAccount" :key="e.id" class="border-t border-slate-100 dark:border-slate-800">
                                <td class="p-2"><input type="checkbox" :value="e.id" v-model="openForm.employee_ids"></td>
                                <td class="p-2">{{ e.code }}</td>
                                <td class="p-2">{{ e.name }}</td>
                                <td class="p-2">{{ e.department ?? '-' }}</td>
                                <td class="p-2 text-slate-500">{{ e.email ?? '-' }}</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <p v-else class="text-slate-500">Hesabı olmayan çalışan yok.</p>
                </div>
                <template #footer>
                    <SimpleButton color="green" :loading="openForm.processing" :disabled="!openForm.employee_ids.length" @click="openAccounts">
                        <font-awesome-icon icon="user-plus" class="mr-2"/>{{ openForm.employee_ids.length }} Hesap Aç
                    </SimpleButton>
                </template>
            </Modal>
        </teleport>
    </setting-layout>
</template>

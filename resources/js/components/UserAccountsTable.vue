<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    endpoint: { type: String, required: true },
    storeEndpoint: { type: String, required: true },
    selectedEmployeeId: { type: Number, default: null },
});

const users = ref([]);
const roles = ref([]);
const employees = ref([]);
const filters = ref({ search: '', role: '' });
const manageable = ref(false);
const showForm = ref(false);
const editingUserId = ref(null);
const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    employee_id: '',
    role: '',
});
const formErrors = ref({});

const fetchUsers = async () => {
    const { data } = await window.axios.get(props.endpoint, { params: filters.value });
    users.value = data.users;
    roles.value = data.roles;
    employees.value = data.employees;
    manageable.value = data.manageable;

    if (! form.value.role && data.roles.length) {
        form.value.role = data.roles[0];
    }
};

const openCreateForm = () => {
    editingUserId.value = null;
    formErrors.value = {};
    form.value = {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        employee_id: props.selectedEmployeeId ?? '',
        role: roles.value[0] ?? 'Employee',
    };
    showForm.value = true;
};

const openEditForm = (user) => {
    editingUserId.value = user.id;
    formErrors.value = {};
    form.value = {
        name: user.name,
        email: user.email,
        password: '',
        password_confirmation: '',
        employee_id: user.employee_id ?? '',
        role: user.role ?? roles.value[0] ?? 'Employee',
    };
    showForm.value = true;
};

const saveUser = async () => {
    formErrors.value = {};

    try {
        if (editingUserId.value) {
            await window.axios.put(`${props.storeEndpoint}/${editingUserId.value}`, form.value);
        } else {
            await window.axios.post(props.storeEndpoint, form.value);
        }

        showForm.value = false;
        await fetchUsers();
    } catch (error) {
        formErrors.value = error.response?.data?.errors ?? {};
    }
};

const deleteUser = async (user) => {
    if (! confirm(`Delete ${user.name}'s account?`)) {
        return;
    }

    await window.axios.delete(`${props.storeEndpoint}/${user.id}`);
    await fetchUsers();
};

onMounted(async () => {
    await fetchUsers();

    if (props.selectedEmployeeId) {
        openCreateForm();
    }
});
</script>

<template>
    <div class="space-y-6">
        <section class="neo-card">
            <div class="grid gap-4 md:grid-cols-[1fr_220px_auto_auto]">
                <input v-model="filters.search" class="neo-input" placeholder="Search name or email" />
                <select v-model="filters.role" class="neo-input">
                    <option value="">All roles</option>
                    <option v-for="role in roles" :key="role" :value="role">{{ role }}</option>
                </select>
                <button class="neo-button-secondary" @click="fetchUsers">Filter</button>
                <button v-if="manageable" class="neo-button" @click="openCreateForm">Create User Account</button>
            </div>
        </section>

        <section class="neo-card overflow-x-auto">
            <table class="neo-table min-w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th v-if="manageable">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="user in users" :key="user.id">
                        <td>{{ user.name }}</td>
                        <td>{{ user.email }}</td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <span v-for="role in user.roles" :key="role" class="neo-badge bg-[var(--color-pink)]">{{ role }}</span>
                            </div>
                        </td>
                        <td>{{ user.department || 'N/A' }}</td>
                        <td>{{ user.employee_status || 'No employee record' }}</td>
                        <td v-if="manageable">
                            <div class="flex gap-2">
                                <button class="neo-button-secondary" @click="openEditForm(user)">Edit</button>
                                <button class="neo-button-danger" @click="deleteUser(user)">Delete</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <div v-if="showForm" class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4">
            <div class="neo-card w-full max-w-3xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl">{{ editingUserId ? 'Edit User Account' : 'Create User Account' }}</h2>
                        <p class="font-semibold">Create staff and employee accounts, then link them to employee records here.</p>
                    </div>
                    <button class="neo-button-danger" @click="showForm = false">Close</button>
                </div>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <input v-model="form.name" class="neo-input" placeholder="Full name" />
                    <input v-model="form.email" class="neo-input" placeholder="Email" />
                    <input v-model="form.password" type="password" class="neo-input" :placeholder="editingUserId ? 'New password (optional)' : 'Password'" />
                    <input v-model="form.password_confirmation" type="password" class="neo-input" :placeholder="editingUserId ? 'Confirm new password' : 'Confirm password'" />
                    <select v-model="form.role" class="neo-input">
                        <option disabled value="">Select role</option>
                        <option v-for="role in roles" :key="role" :value="role">{{ role }}</option>
                    </select>
                    <select v-model="form.employee_id" class="neo-input">
                        <option disabled value="">Select employee record</option>
                        <option v-for="employee in employees" :key="employee.id" :value="employee.id">{{ employee.label }}</option>
                    </select>
                </div>
                <div v-if="Object.keys(formErrors).length" class="neo-card-pink mt-4">
                    <p class="font-black uppercase">Please fix the user account form issues.</p>
                </div>
                <div class="mt-6 flex gap-3">
                    <button class="neo-button" @click="saveUser">{{ editingUserId ? 'Update Account' : 'Create Account' }}</button>
                    <button class="neo-button-secondary" @click="showForm = false">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</template>

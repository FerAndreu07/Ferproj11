<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    endpoint: { type: String, required: true },
    storeEndpoint: { type: String, required: true },
    userAccountsUrl: { type: String, required: true },
});

const employees = ref([]);
const departments = ref([]);
const positions = ref([]);
const assignments = ref([]);
const statuses = ref([]);
const filters = ref({ search: '', department_id: '', status: '', assignment: '' });
const selectedEmployee = ref(null);
const showResetDialog = ref(false);
const showForm = ref(false);
const loading = ref(true);
const permissions = ref({ can_edit_full: false, can_assign: false, can_delete: false, can_manage_users: false });
const editingEmployeeId = ref(null);
const formErrors = ref({});
const avatarPreview = ref('');
const avatarObjectUrl = ref(null);
const form = ref({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    address: '',
    position: '',
    hire_date: '',
    status: 'active',
    department_id: '',
    avatar: null,
});

const canEditFull = computed(() => permissions.value.can_edit_full);
const canAssign = computed(() => permissions.value.can_assign);
const canDelete = computed(() => permissions.value.can_delete);
const canManageUsers = computed(() => permissions.value.can_manage_users);

const fetchEmployees = async () => {
    loading.value = true;
    const { data } = await window.axios.get(props.endpoint, { params: filters.value });
    employees.value = data.employees;
    departments.value = data.filters.departments;
    positions.value = data.filters.positions;
    statuses.value = data.filters.statuses;
    assignments.value = data.filters.assignments;
    permissions.value = data.permissions;
    loading.value = false;
};

const resetFilters = () => {
    filters.value = { search: '', department_id: '', status: '', assignment: '' };
    showResetDialog.value = false;
    fetchEmployees();
};

const clearAvatarObjectUrl = () => {
    if (avatarObjectUrl.value) {
        URL.revokeObjectURL(avatarObjectUrl.value);
        avatarObjectUrl.value = null;
    }
};

const setAvatarPreview = (value = '') => {
    clearAvatarObjectUrl();
    avatarPreview.value = value;
};

const handleAvatarChange = (event) => {
    const [file] = event.target.files ?? [];
    form.value.avatar = file ?? null;

    if (! file) {
        setAvatarPreview(editingEmployeeId.value ? employees.value.find(({ id }) => id === editingEmployeeId.value)?.avatar_url ?? '' : '');
        return;
    }

    const nextPreview = URL.createObjectURL(file);
    avatarObjectUrl.value = nextPreview;
    avatarPreview.value = nextPreview;
};

const openEditForm = (employee) => {
    editingEmployeeId.value = employee.id;
    formErrors.value = {};
    form.value = {
        first_name: employee.first_name,
        last_name: employee.last_name,
        email: employee.email,
        phone: employee.phone ?? '',
        address: employee.address ?? '',
        position: employee.position,
        hire_date: employee.hire_date,
        status: employee.status,
        department_id: employee.department_id ?? '',
        avatar: null,
    };
    setAvatarPreview(employee.avatar_url ?? '');
    showForm.value = true;
};

const saveEmployee = async () => {
    formErrors.value = {};

    const payload = new FormData();
    const fields = canEditFull.value
        ? form.value
        : {
            department_id: form.value.department_id,
            status: form.value.status,
        };

    Object.entries(fields).forEach(([key, value]) => {
        if (value === null || value === '') {
            return;
        }

        payload.append(key, value);
    });

    payload.append('_method', 'PUT');

    try {
        await window.axios.post(`${props.storeEndpoint}/${editingEmployeeId.value}`, payload, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        showForm.value = false;
        setAvatarPreview('');
        await fetchEmployees();
    } catch (error) {
        formErrors.value = error.response?.data?.errors ?? {};
    }
};

const deleteEmployee = async (employee) => {
    if (! canDelete.value || ! confirm(`Delete ${employee.name}?`)) {
        return;
    }

    await window.axios.delete(`${props.storeEndpoint}/${employee.id}`);
    if (selectedEmployee.value?.id === employee.id) {
        selectedEmployee.value = null;
    }
    await fetchEmployees();
};

const setAccount = (employee) => {
    const url = new URL(props.userAccountsUrl, window.location.origin);
    url.searchParams.set('employee_id', employee.id);
    window.location.href = url.toString();
};

onMounted(fetchEmployees);
</script>

<template>
    <div class="space-y-6">
        <section class="neo-card space-y-4">
            <div class="grid gap-4 lg:grid-cols-[1.2fr_1fr_1fr_1fr_auto_auto]">
                <input v-model="filters.search" class="neo-input" placeholder="Search employees" />
                <select v-model="filters.department_id" class="neo-input">
                    <option value="">All departments</option>
                    <option v-for="department in departments" :key="department.id" :value="department.id">{{ department.name }}</option>
                </select>
                <select v-model="filters.status" class="neo-input">
                    <option value="">All statuses</option>
                    <option v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                </select>
                <select v-model="filters.assignment" class="neo-input">
                    <option value="">All assignments</option>
                    <option v-for="assignment in assignments" :key="assignment.value" :value="assignment.value">{{ assignment.label }}</option>
                </select>
                <button class="neo-button-secondary" @click="fetchEmployees">Filter</button>
                <button class="neo-button-danger" @click="showResetDialog = true">Reset</button>
            </div>
        </section>

        <section class="neo-card overflow-x-auto">
            <table class="neo-table min-w-full">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Account</th>
                        <th>Status</th>
                        <th>Email</th>
                        <th v-if="canAssign">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="loading">
                        <td :colspan="canAssign ? 7 : 6">Loading employees...</td>
                    </tr>
                    <tr v-for="employee in employees" :key="employee.id" class="cursor-pointer">
                        <td @click="selectedEmployee = employee">
                            <div class="flex items-center gap-3">
                                <img v-if="employee.avatar_url" :src="employee.avatar_url" :alt="employee.name" class="h-12 w-12 rounded-full border-4 border-black object-cover" />
                                <div v-else class="flex h-12 w-12 items-center justify-center rounded-full border-4 border-black bg-[var(--color-lemon)] text-sm font-black uppercase">
                                    {{ employee.initials }}
                                </div>
                                <div>
                                    <p class="font-black">{{ employee.name }}</p>
                                    <p class="text-xs font-semibold uppercase">{{ employee.assignment_status }}</p>
                                </div>
                            </div>
                        </td>
                        <td @click="selectedEmployee = employee">{{ employee.department }}</td>
                        <td @click="selectedEmployee = employee">{{ employee.position }}</td>
                        <td @click="selectedEmployee = employee">
                            <span v-if="employee.assignment_status === 'assigned'" class="neo-badge bg-[var(--color-sky)]">{{ employee.user }}</span>
                            <span v-else class="neo-badge bg-[var(--color-orange)]">Unassigned</span>
                        </td>
                        <td @click="selectedEmployee = employee"><span class="neo-badge bg-[var(--color-mint)]">{{ employee.status.replace('_', ' ') }}</span></td>
                        <td @click="selectedEmployee = employee">{{ employee.email }}</td>
                        <td v-if="canAssign">
                            <div class="flex gap-2">
                                <button class="neo-button-secondary" @click="openEditForm(employee)">{{ canEditFull ? 'Edit' : 'Manage' }}</button>
                                <button v-if="canManageUsers && !employee.user_id" class="neo-button" @click="setAccount(employee)">Set an Account</button>
                                <button v-if="canDelete" class="neo-button-danger" @click="deleteEmployee(employee)">Delete</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <div v-if="selectedEmployee" class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4">
            <div class="neo-card max-w-xl">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img v-if="selectedEmployee.avatar_url" :src="selectedEmployee.avatar_url" :alt="selectedEmployee.name" class="h-20 w-20 rounded-full border-4 border-black object-cover" />
                        <div v-else class="flex h-20 w-20 items-center justify-center rounded-full border-4 border-black bg-[var(--color-lemon)] text-lg font-black uppercase">
                            {{ selectedEmployee.initials }}
                        </div>
                        <div>
                            <h2 class="text-2xl">{{ selectedEmployee.name }}</h2>
                            <p class="font-semibold">{{ selectedEmployee.position }} in {{ selectedEmployee.department }}</p>
                        </div>
                    </div>
                    <button class="neo-button-danger" @click="selectedEmployee = null">Close</button>
                </div>
                <div class="mt-6 grid gap-3 md:grid-cols-2">
                    <p><span class="font-black uppercase">Email:</span> {{ selectedEmployee.email }}</p>
                    <p><span class="font-black uppercase">Phone:</span> {{ selectedEmployee.phone || 'N/A' }}</p>
                    <p><span class="font-black uppercase">Hire Date:</span> {{ selectedEmployee.hire_date_human }}</p>
                    <p><span class="font-black uppercase">Linked User:</span> {{ selectedEmployee.user || 'Unassigned' }}</p>
                    <p class="md:col-span-2"><span class="font-black uppercase">Address:</span> {{ selectedEmployee.address || 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div v-if="showForm" class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4">
            <div class="neo-card max-h-[90vh] w-full max-w-3xl overflow-y-auto">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl">{{ canEditFull ? 'Edit Employee' : 'Manage Department and Status' }}</h2>
                        <p class="font-semibold">{{ canEditFull ? 'Admins can edit full employee details here in Blade.' : 'HR Staff can manage the department and employee status here.' }}</p>
                    </div>
                    <button class="neo-button-danger" @click="showForm = false; setAvatarPreview('')">Close</button>
                </div>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <template v-if="canEditFull">
                        <div class="md:col-span-2 flex items-center gap-4">
                            <img v-if="avatarPreview" :src="avatarPreview" alt="Employee avatar preview" class="h-20 w-20 rounded-full border-4 border-black object-cover" />
                            <div v-else class="flex h-20 w-20 items-center justify-center rounded-full border-4 border-black bg-[var(--color-lemon)] text-xl font-black uppercase">
                                {{ (form.first_name?.[0] || '') + (form.last_name?.[0] || '') }}
                            </div>
                            <div class="flex-1">
                                <label class="mb-2 block text-sm font-black uppercase">Employee Image</label>
                                <input type="file" accept="image/png,image/jpeg,image/webp" class="neo-input" @change="handleAvatarChange" />
                                <p class="mt-2 text-xs font-semibold uppercase">PNG, JPG, or WEBP up to 2MB.</p>
                            </div>
                        </div>
                        <input v-model="form.first_name" class="neo-input" placeholder="First name" />
                        <input v-model="form.last_name" class="neo-input" placeholder="Last name" />
                        <input v-model="form.email" class="neo-input" placeholder="Email" />
                        <input v-model="form.phone" class="neo-input" placeholder="Phone" />
                        <select v-model="form.position" class="neo-input">
                            <option disabled value="">Select position</option>
                            <option v-for="position in positions" :key="position.value" :value="position.value">{{ position.label }}</option>
                        </select>
                        <input v-model="form.hire_date" type="date" class="neo-input" />
                    </template>

                    <select v-model="form.department_id" class="neo-input md:col-span-2">
                        <option disabled value="">Assign department</option>
                        <option v-for="department in departments" :key="department.id" :value="department.id">{{ department.name }}</option>
                    </select>
                    <select v-model="form.status" class="neo-input md:col-span-2">
                        <option v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                    </select>
                </div>
                <div v-if="Object.keys(formErrors).length" class="neo-card-pink mt-4">
                    <p class="font-black uppercase">Please fix the highlighted employee form issues.</p>
                </div>
                <div class="mt-6 flex gap-3">
                    <button class="neo-button" @click="saveEmployee">{{ canEditFull ? 'Update Employee' : 'Update Management' }}</button>
                    <button class="neo-button-secondary" @click="showForm = false; setAvatarPreview('')">Cancel</button>
                </div>
            </div>
        </div>

        <div v-if="showResetDialog" class="fixed inset-0 z-30 flex items-center justify-center bg-black/30 p-4">
            <div class="neo-card max-w-md bg-[var(--color-orange)]">
                <h2 class="text-xl">Clear all filters?</h2>
                <p class="mt-3 font-semibold">This will reset the employee table back to the full list.</p>
                <div class="mt-5 flex gap-3">
                    <button class="neo-button flex-1" @click="resetFilters">Yes, reset</button>
                    <button class="neo-button-secondary flex-1" @click="showResetDialog = false">Keep filters</button>
                </div>
            </div>
        </div>
    </div>
</template>

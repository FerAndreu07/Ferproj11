<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
    endpoint: { type: String, required: true },
    storeEndpoint: { type: String, required: true },
});

const search = ref('');
const departments = ref([]);
const manageable = ref(false);
const showForm = ref(false);
const editingDepartmentId = ref(null);
const form = ref({ name: '', description: '' });

const fetchDepartments = async () => {
    const { data } = await window.axios.get(props.endpoint, { params: { search: search.value } });
    departments.value = data.departments;
    manageable.value = data.manageable;
};

const openEditForm = (department) => {
    editingDepartmentId.value = department.id;
    form.value = { name: department.name, description: department.description ?? '' };
    showForm.value = true;
};

const saveDepartment = async () => {
    if (! editingDepartmentId.value) {
        return;
    }

    await window.axios.put(`${props.storeEndpoint}/${editingDepartmentId.value}`, form.value);

    showForm.value = false;
    await fetchDepartments();
};

const deleteDepartment = async (department) => {
    if (! confirm(`Delete ${department.name}?`)) {
        return;
    }

    await window.axios.delete(`${props.storeEndpoint}/${department.id}`);
    await fetchDepartments();
};

onMounted(fetchDepartments);
</script>

<template>
    <div class="space-y-6">
        <section class="neo-card">
            <div class="flex flex-col gap-3 md:flex-row md:items-center">
                <input v-model="search" class="neo-input flex-1" placeholder="Search departments" />
                <button class="neo-button-secondary" @click="fetchDepartments">Search</button>
            </div>
        </section>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article v-for="department in departments" :key="department.id" class="neo-card-blue">
                <h2 class="text-2xl">{{ department.name }}</h2>
                <p class="mt-3 font-semibold">{{ department.description }}</p>
                <p class="mt-5 inline-flex border-4 border-black bg-[var(--color-offwhite)] px-4 py-2 font-black uppercase">
                    {{ department.employees_count }} employees
                </p>
                <div v-if="manageable" class="mt-5 flex gap-2">
                    <button class="neo-button-secondary" @click="openEditForm(department)">Edit</button>
                    <button class="neo-button-danger" @click="deleteDepartment(department)">Delete</button>
                </div>
            </article>
        </div>

        <div v-if="showForm" class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4">
            <div class="neo-card w-full max-w-2xl">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl">Edit Department</h2>
                        <p class="font-semibold">Update department details here without entering Filament.</p>
                    </div>
                    <button class="neo-button-danger" @click="showForm = false">Close</button>
                </div>
                <div class="mt-6 space-y-4">
                    <input v-model="form.name" class="neo-input" placeholder="Department name" />
                    <textarea v-model="form.description" class="neo-input min-h-32" placeholder="Department description"></textarea>
                </div>
                <div class="mt-6 flex gap-3">
                    <button class="neo-button" @click="saveDepartment">Update Department</button>
                    <button class="neo-button-secondary" @click="showForm = false">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</template>

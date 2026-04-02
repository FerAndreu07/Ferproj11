<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    endpoint: { type: String, required: true },
});

const loading = ref(true);
const totals = ref({ employees: 0, departments: 0, active_users: 0 });
const recentEmployees = ref([]);
let refreshTimer = null;

const fetchStats = async () => {
    loading.value = true;
    const { data } = await window.axios.get(props.endpoint);
    totals.value = data.totals;
    recentEmployees.value = data.recent_employees;
    loading.value = false;
};

onMounted(async () => {
    await fetchStats();
    refreshTimer = window.setInterval(fetchStats, 30000);
});

onBeforeUnmount(() => {
    if (refreshTimer) {
        window.clearInterval(refreshTimer);
    }
});
</script>

<template>
    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-3">
            <article class="neo-card-yellow">
                <p class="text-xs font-black uppercase">Total Employees</p>
                <p class="mt-3 text-4xl font-black">{{ totals.employees }}</p>
            </article>
            <article class="neo-card-blue">
                <p class="text-xs font-black uppercase">Departments</p>
                <p class="mt-3 text-4xl font-black">{{ totals.departments }}</p>
            </article>
            <article class="neo-card-green">
                <p class="text-xs font-black uppercase">Active Users</p>
                <p class="mt-3 text-4xl font-black">{{ totals.active_users }}</p>
            </article>
        </div>

        <section class="neo-card">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl">Recent Employees</h2>
                    <p class="font-semibold">Newly added employees show up here so staff can spot fresh records quickly.</p>
                </div>
                <button class="neo-button-secondary" @click="fetchStats">Refresh</button>
            </div>

            <div v-if="loading" class="mt-6 font-black uppercase">Loading dashboard stats...</div>

            <div v-else-if="recentEmployees.length === 0" class="mt-6 neo-card-blue">
                <p class="text-lg font-black uppercase">No employees yet</p>
                <p class="mt-2 font-semibold">Add an employee and the newest record will appear here for staff.</p>
            </div>

            <div v-else class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="employee in recentEmployees"
                    :key="employee.id"
                    class="border-4 border-black p-5 shadow-[8px_8px_0_0_#111111]"
                    :class="employee.is_new ? 'bg-[var(--color-lemon)]' : 'bg-[var(--color-offwhite)]'"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img v-if="employee.avatar_url" :src="employee.avatar_url" :alt="employee.name" class="h-14 w-14 rounded-full border-4 border-black object-cover" />
                            <div v-else class="flex h-14 w-14 items-center justify-center rounded-full border-4 border-black bg-[var(--color-offwhite)] text-sm font-black uppercase">
                                {{ employee.initials }}
                            </div>
                            <div>
                                <p class="text-lg font-black">{{ employee.name }}</p>
                                <p class="mt-1 font-semibold">{{ employee.position }}</p>
                            </div>
                        </div>
                        <span v-if="employee.is_new" class="neo-badge bg-[var(--color-offwhite)]">New Employee</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2 text-xs font-black uppercase">
                        <span class="neo-badge">{{ employee.department || 'No department' }}</span>
                        <span class="neo-badge bg-[var(--color-offwhite)]">{{ employee.status.replace('_', ' ') }}</span>
                    </div>

                    <p class="mt-4 text-xs font-black uppercase">
                        Added {{ employee.created_at_human || 'recently' }}
                    </p>
                </article>
            </div>
        </section>
    </div>
</template>

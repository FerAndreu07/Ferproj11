<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    sidebarId: { type: String, required: true },
    overlayId: { type: String, required: true },
});

const isSidebarOpen = ref(false);
let sidebar;
let overlay;
let main;
let closeButton;
let navLinks = [];

const isDesktop = () => window.innerWidth >= 768;

const syncState = () => {
    if (! sidebar || ! overlay || ! main) {
        return;
    }

    const desktop = isDesktop();

    sidebar.classList.toggle('translate-x-0', desktop || isSidebarOpen.value);
    sidebar.classList.toggle('-translate-x-full', !desktop && !isSidebarOpen.value);

    main.classList.toggle('is-sidebar-open', !desktop && isSidebarOpen.value);

    overlay.classList.toggle('opacity-100', !desktop && isSidebarOpen.value);
    overlay.classList.toggle('opacity-0', desktop || !isSidebarOpen.value);
    overlay.classList.toggle('pointer-events-auto', !desktop && isSidebarOpen.value);
    overlay.classList.toggle('pointer-events-none', desktop || !isSidebarOpen.value);

    document.body.classList.toggle('overflow-hidden', !desktop && isSidebarOpen.value);
};

const closeSidebar = () => {
    isSidebarOpen.value = false;
};

const toggleSidebar = () => {
    if (isDesktop()) {
        return;
    }

    isSidebarOpen.value = !isSidebarOpen.value;
};

const handleResize = () => {
    if (isDesktop()) {
        isSidebarOpen.value = false;
    }

    syncState();
};

watch(isSidebarOpen, syncState);

onMounted(() => {
    sidebar = document.getElementById(props.sidebarId);
    overlay = document.getElementById(props.overlayId);
    main = document.getElementById('app-main');
    closeButton = document.getElementById('sidebar-close');
    navLinks = Array.from(document.querySelectorAll('[data-sidebar-nav-link]'));

    closeButton?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);
    navLinks.forEach((link) => link.addEventListener('click', closeSidebar));
    window.addEventListener('resize', handleResize);

    syncState();
});

onBeforeUnmount(() => {
    closeButton?.removeEventListener('click', closeSidebar);
    overlay?.removeEventListener('click', closeSidebar);
    navLinks.forEach((link) => link.removeEventListener('click', closeSidebar));
    window.removeEventListener('resize', handleResize);
    document.body.classList.remove('overflow-hidden');
});
</script>

<template>
    <button class="neo-button md:hidden" @click="toggleSidebar">
        <span class="mr-2 text-lg leading-none">=</span>
        <span>Menu</span>
    </button>
</template>

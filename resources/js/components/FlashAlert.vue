<script setup>
import { ref } from 'vue';

const props = defineProps({ message: { type: String, default: '' } });
const open = ref(Boolean(props.message));
</script>

<template>
    <div v-if="open && message" class="neo-card-green flex items-center justify-between gap-4 p-4">
        <p class="font-black uppercase">{{ message }}</p>
        <button class="neo-button-danger" @click="open = false">Dismiss</button>
    </div>
</template>

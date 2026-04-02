<script setup>
import { ref } from 'vue';

const props = defineProps({ endpoint: { type: String, required: true } });

const form = ref({ name: '', email: '', message: '' });
const success = ref('');
const errors = ref({});
const sending = ref(false);

const submit = async () => {
    sending.value = true;
    success.value = '';
    errors.value = {};

    try {
        const { data } = await window.axios.post(props.endpoint, form.value);
        success.value = data.message;
        form.value = { name: '', email: '', message: '' };
    } catch (error) {
        errors.value = error.response?.data?.errors ?? { message: ['Unable to send your message right now.'] };
    } finally {
        sending.value = false;
    }
};
</script>

<template>
    <div class="neo-card space-y-4 bg-[var(--color-sky)]">
        <div v-if="success" class="neo-card bg-[var(--color-mint)] p-4">
            <p class="font-black uppercase">{{ success }}</p>
        </div>
        <div v-if="errors.message" class="neo-card bg-[var(--color-pink)] p-4">
            <p class="font-black uppercase">{{ errors.message[0] }}</p>
        </div>
        <input v-model="form.name" class="neo-input" placeholder="Your name" />
        <input v-model="form.email" class="neo-input" placeholder="Your email" />
        <textarea v-model="form.message" class="neo-input min-h-40" placeholder="How can we help?" />
        <button class="neo-button" :disabled="sending" @click="submit">{{ sending ? 'Sending...' : 'Send message' }}</button>
    </div>
</template>

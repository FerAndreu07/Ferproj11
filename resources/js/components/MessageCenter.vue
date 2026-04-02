<script setup>
import { computed, nextTick, onMounted, ref, watch } from 'vue';

const props = defineProps({
    endpoint: { type: String, required: true },
    storeEndpoint: { type: String, required: true },
});

const contacts = ref([]);
const selectedContact = ref(null);
const messages = ref([]);
const draft = ref('');
const contactSearch = ref('');
const loading = ref(true);
const sending = ref(false);
const errorMessage = ref('');
const threadViewport = ref(null);

const filteredContacts = computed(() => {
    const search = contactSearch.value.trim().toLowerCase();

    if (! search) {
        return contacts.value;
    }

    return contacts.value.filter((contact) => {
        return [contact.name, contact.email, contact.role, contact.last_message]
            .filter(Boolean)
            .some((value) => value.toLowerCase().includes(search));
    });
});

const hasContacts = computed(() => contacts.value.length > 0);

const scrollThreadToBottom = async () => {
    await nextTick();

    if (threadViewport.value) {
        threadViewport.value.scrollTop = threadViewport.value.scrollHeight;
    }
};

const fetchMessages = async (userId = null) => {
    loading.value = true;
    errorMessage.value = '';

    try {
        const { data } = await window.axios.get(props.endpoint, {
            params: userId ? { user_id: userId } : {},
        });

        contacts.value = data.contacts;
        selectedContact.value = data.selected_contact;
        messages.value = data.messages;
        await scrollThreadToBottom();
    } catch (error) {
        errorMessage.value = error?.response?.data?.message || 'Unable to load messages right now.';
    } finally {
        loading.value = false;
    }
};

const openConversation = async (contact) => {
    if (! contact) {
        return;
    }

    await fetchMessages(contact.id);
};

const sendMessage = async () => {
    if (! selectedContact.value || ! draft.value.trim()) {
        return;
    }

    sending.value = true;
    errorMessage.value = '';

    try {
        const { data } = await window.axios.post(props.storeEndpoint, {
            recipient_id: selectedContact.value.id,
            body: draft.value.trim(),
        });

        messages.value.push(data.payload);
        draft.value = '';
        await fetchMessages(selectedContact.value.id);
    } catch (error) {
        errorMessage.value = error?.response?.data?.message || 'Message failed to send.';
    } finally {
        sending.value = false;
    }
};

watch(messages, async () => {
    await scrollThreadToBottom();
});

onMounted(() => fetchMessages());
</script>

<template>
    <div class="neo-card p-0 overflow-hidden">
        <div class="grid min-h-[72vh] lg:grid-cols-[22rem_minmax(0,1fr)]">
            <aside class="bg-[var(--color-lemon)] border-b-4 border-black lg:border-b-0 lg:border-r-4">
                <div class="border-b-4 border-black p-4 md:p-5">
                    <p class="text-xs font-black uppercase tracking-[0.25em]">Inbox</p>
                    <h2 class="mt-2 text-3xl leading-none">Messages</h2>
                    <p class="mt-3 max-w-sm font-semibold">Pick a teammate, open the thread, and keep the conversation moving.</p>
                    <label class="mt-4 block">
                        <span class="sr-only">Search teammates</span>
                        <input
                            v-model="contactSearch"
                            type="text"
                            class="neo-input bg-[var(--color-offwhite)]"
                            placeholder="Search teammate"
                        />
                    </label>
                </div>

                <div class="max-h-[28rem] overflow-y-auto lg:max-h-[calc(72vh-12rem)]">
                    <div v-if="!hasContacts && !loading" class="p-5 font-semibold">
                        No teammates available yet.
                    </div>

                    <button
                        v-for="contact in filteredContacts"
                        :key="contact.id"
                        class="w-full border-b-4 border-black p-4 text-left transition hover:bg-[var(--color-offwhite)]"
                        :class="selectedContact?.id === contact.id ? 'bg-[var(--color-offwhite)]' : 'bg-[var(--color-lemon)]'"
                        @click="openConversation(contact)"
                    >
                        <div class="flex items-start gap-3">
                            <img v-if="contact.avatar_url" :src="contact.avatar_url" :alt="contact.name" class="h-14 w-14 shrink-0 rounded-full border-4 border-black object-cover" />
                            <div v-else class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border-4 border-black bg-[var(--color-offwhite)] text-sm font-black uppercase">
                                {{ contact.initials }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-base font-black uppercase">{{ contact.name }}</p>
                                        <p class="mt-1 truncate text-xs font-bold uppercase tracking-wide">{{ contact.role || 'User' }}</p>
                                    </div>
                                    <span v-if="contact.unread_count" class="neo-badge bg-[var(--color-offwhite)]">{{ contact.unread_count }}</span>
                                </div>

                                <p class="mt-3 truncate text-sm font-semibold">{{ contact.last_message || 'Start the first message.' }}</p>
                                <p class="mt-1 text-[11px] font-black uppercase tracking-wide">{{ contact.last_message_at || 'No activity yet' }}</p>
                            </div>
                        </div>
                    </button>

                    <div v-if="filteredContacts.length === 0 && hasContacts && !loading" class="p-5 font-semibold">
                        No teammates match that search.
                    </div>
                </div>
            </aside>

            <section class="flex min-h-[72vh] flex-col bg-[var(--color-offwhite)]">
                <div v-if="selectedContact" class="border-b-4 border-black bg-[var(--color-offwhite)] px-4 py-4 md:px-6">
                    <div class="flex items-center gap-3">
                        <img v-if="selectedContact.avatar_url" :src="selectedContact.avatar_url" :alt="selectedContact.name" class="h-14 w-14 rounded-full border-4 border-black object-cover" />
                        <div v-else class="flex h-14 w-14 items-center justify-center rounded-full border-4 border-black bg-[var(--color-lemon)] text-sm font-black uppercase">
                            {{ selectedContact.initials }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-2xl leading-none">{{ selectedContact.name }}</h3>
                            <p class="mt-2 truncate text-sm font-semibold">{{ selectedContact.email }}</p>
                        </div>
                        <span class="neo-badge hidden bg-[var(--color-lemon)] md:inline-flex">{{ selectedContact.role || 'User' }}</span>
                    </div>
                </div>

                <div v-if="loading" class="flex flex-1 items-center justify-center p-8 text-center font-black uppercase">
                    Loading messages...
                </div>

                <div v-else-if="errorMessage" class="flex flex-1 items-center justify-center p-8">
                    <div class="neo-card max-w-lg bg-[var(--color-lemon)] text-center">
                        <p class="text-lg font-black uppercase">Message Center Unavailable</p>
                        <p class="mt-3 font-semibold">{{ errorMessage }}</p>
                        <button class="neo-button mt-5" @click="fetchMessages(selectedContact?.id ?? null)">
                            Retry
                        </button>
                    </div>
                </div>

                <div v-else-if="!selectedContact" class="flex flex-1 items-center justify-center p-8">
                    <div class="neo-card max-w-lg text-center">
                        <p class="text-lg font-black uppercase">Open a Conversation</p>
                        <p class="mt-3 font-semibold">Choose a teammate from the inbox to read past messages or send a new one.</p>
                    </div>
                </div>

                <template v-else>
                    <div ref="threadViewport" class="flex-1 space-y-4 overflow-y-auto bg-[linear-gradient(180deg,rgba(253,251,244,1)_0%,rgba(255,248,196,1)_100%)] p-4 md:p-6">
                        <div v-if="messages.length === 0" class="flex h-full min-h-60 items-center justify-center">
                            <div class="neo-card max-w-md text-center">
                                <p class="text-lg font-black uppercase">No messages yet</p>
                                <p class="mt-3 font-semibold">Say hello and start this thread.</p>
                            </div>
                        </div>

                        <div
                            v-for="message in messages"
                            :key="message.id"
                            class="flex"
                            :class="message.mine ? 'justify-end' : 'justify-start'"
                        >
                            <div class="max-w-[85%] md:max-w-2xl">
                                <p class="mb-2 px-1 text-[11px] font-black uppercase tracking-wide" :class="message.mine ? 'text-right' : 'text-left'">
                                    {{ message.mine ? 'You' : message.sender_name }}
                                </p>
                                <div
                                    class="rounded-[1.25rem] border-4 border-black px-4 py-3 shadow-[6px_6px_0_0_#111111]"
                                    :class="message.mine ? 'bg-[var(--color-lemon)]' : 'bg-[var(--color-offwhite)]'"
                                >
                                    <p class="whitespace-pre-line font-semibold leading-relaxed">{{ message.body }}</p>
                                </div>
                                <p class="mt-2 px-1 text-[11px] font-black uppercase tracking-wide" :class="message.mine ? 'text-right' : 'text-left'">
                                    {{ message.sent_at }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t-4 border-black bg-[var(--color-offwhite)] p-4 md:p-5">
                        <div class="rounded-[1.5rem] border-4 border-black bg-[var(--color-cream)] p-3 shadow-[6px_6px_0_0_#111111]">
                            <textarea
                                v-model="draft"
                                class="min-h-28 w-full resize-none bg-transparent px-2 py-2 font-semibold outline-none"
                                placeholder="Write your message here..."
                                @keydown.enter.exact.prevent="sendMessage"
                            ></textarea>
                            <div class="mt-3 flex flex-col gap-3 border-t-4 border-black pt-3 md:flex-row md:items-center md:justify-between">
                                <p class="text-xs font-black uppercase tracking-wide">Enter to send. Shift+Enter for a new line.</p>
                                <button class="neo-button" :disabled="sending || !draft.trim()" @click="sendMessage">
                                    {{ sending ? 'Sending...' : 'Send Message' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </section>
        </div>
    </div>
</template>

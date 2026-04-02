<x-filament-panels::page>
    <div class="mx-auto grid max-w-[96rem] gap-6 lg:grid-cols-[20rem_minmax(0,1fr)] xl:grid-cols-[22rem_minmax(0,1fr)]">
        <aside class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900 lg:sticky lg:top-6 lg:h-[calc(100vh-10rem)]">
            <div class="border-b border-gray-200 px-5 py-5 dark:border-white/10">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-primary-600 dark:text-primary-400">Inbox</p>
                        <h2 class="mt-2 text-2xl font-semibold text-gray-950 dark:text-white">Staff Messages</h2>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Select a user on the left to open the conversation.</p>
                    </div>

                    <div class="shrink-0 rounded-2xl bg-gray-50 px-4 py-3 text-right dark:bg-white/5">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-gray-500 dark:text-gray-400">Unread</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">{{ $this->unreadCount }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="sr-only" for="staff-search">Search staff messages</label>
                    <input
                        id="staff-search"
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search users"
                        class="block w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-950 outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 dark:border-white/10 dark:bg-gray-950 dark:text-white"
                    >
                </div>
            </div>

            <div class="max-h-[24rem] overflow-y-auto lg:max-h-[calc(100vh-19rem)]">
                @forelse ($this->contacts as $contact)
                    <button
                        type="button"
                        wire:key="contact-{{ $contact['id'] }}"
                        wire:click="selectContact({{ $contact['id'] }})"
                        class="group flex w-full items-center gap-3 border-b border-gray-200 px-4 py-4 text-left transition last:border-b-0 dark:border-white/10 {{ $this->selectedContact && $this->selectedContact['id'] === $contact['id'] ? 'bg-primary-50 dark:bg-primary-500/10' : 'bg-transparent hover:bg-gray-50 dark:hover:bg-white/5' }}"
                    >
                        @if ($contact['avatar_url'])
                            <img src="{{ $contact['avatar_url'] }}" alt="{{ $contact['name'] }}" class="h-12 w-12 shrink-0 rounded-full object-cover ring-2 ring-gray-200 dark:ring-white/10">
                        @else
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-bold text-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                {{ $contact['initials'] }}
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-gray-950 dark:text-white">{{ $contact['name'] }}</p>
                                    <p class="mt-1 truncate text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $contact['role'] ?: 'User' }}</p>
                                </div>

                                @if ($contact['unread_count'])
                                    <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-primary-600 px-2 py-0.5 text-xs font-semibold text-white shadow-sm">
                                        {{ $contact['unread_count'] }}
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 truncate text-sm text-gray-600 dark:text-gray-300">{{ $contact['last_message'] ?: 'No admin conversation yet.' }}</p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">{{ $contact['last_message_at'] ?: 'Waiting for first message' }}</p>
                        </div>
                    </button>
                @empty
                    <div class="p-6 text-sm text-gray-500 dark:text-gray-400">
                        No staff conversations match the current search.
                    </div>
                @endforelse
            </div>
        </aside>

        <section class="rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
            @if ($this->selectedContact)
                <div class="mx-auto flex min-h-[72vh] max-w-4xl flex-col">
                    <header class="border-b border-gray-200 bg-white/95 px-5 py-4 backdrop-blur-sm dark:border-white/10 dark:bg-gray-900/95 sm:px-6">
                        <div class="flex items-center gap-4">
                            @if ($this->selectedContact['avatar_url'])
                                <img src="{{ $this->selectedContact['avatar_url'] }}" alt="{{ $this->selectedContact['name'] }}" class="h-14 w-14 rounded-full object-cover ring-2 ring-gray-200 dark:ring-white/10">
                            @else
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-primary-100 text-base font-bold text-primary-700 dark:bg-primary-500/15 dark:text-primary-200">
                                    {{ $this->selectedContact['initials'] }}
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="truncate text-xl font-semibold text-gray-950 dark:text-white">{{ $this->selectedContact['name'] }}</h3>
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                        {{ $this->selectedContact['role'] ?: 'User' }}
                                    </span>
                                </div>
                                <p class="mt-1 truncate text-sm text-gray-600 dark:text-gray-300">{{ $this->selectedContact['email'] }}</p>
                            </div>
                        </div>
                    </header>

                    <div class="flex-1 overflow-hidden bg-gradient-to-b from-gray-50 to-white dark:from-gray-950/70 dark:to-gray-900">
                        <div class="flex h-full flex-col">
                            <div class="flex-1 space-y-4 overflow-y-auto px-4 py-5 sm:px-6" id="admin-message-thread">
                                @forelse ($this->messages as $message)
                                    <div class="flex {{ $message['mine'] ? 'justify-end' : 'justify-start' }}">
                                        <div class="flex max-w-[85%] flex-col {{ $message['mine'] ? 'items-end' : 'items-start' }} md:max-w-2xl">
                                            <span class="mb-1 px-1 text-[11px] font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                {{ $message['mine'] ? 'Admin' : $message['sender_name'] }}
                                            </span>
                                            <div class="rounded-3xl px-4 py-3 text-sm leading-6 shadow-sm sm:px-5 {{ $message['mine'] ? 'bg-primary-600 text-white' : 'bg-white text-gray-900 ring-1 ring-gray-200 dark:bg-gray-900 dark:text-white dark:ring-white/10' }}">
                                                <p class="whitespace-pre-line">{{ $message['body'] }}</p>
                                            </div>
                                            <span class="mt-1 px-1 text-[11px] text-gray-400 dark:text-gray-500">{{ $message['sent_at'] }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="flex h-full min-h-64 items-center justify-center">
                                        <div class="max-w-md text-center">
                                            <h4 class="text-lg font-semibold text-gray-950 dark:text-white">No messages yet</h4>
                                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">This admin thread is empty. Send the first reply to start the conversation.</p>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <form wire:submit="sendReply" class="border-t border-gray-200 bg-white/95 p-4 backdrop-blur-sm dark:border-white/10 dark:bg-gray-900/95 sm:p-5">
                                <div class="rounded-3xl border border-gray-200 bg-gray-50 p-3 shadow-sm dark:border-white/10 dark:bg-gray-950">
                                    <textarea
                                        wire:model="replyBody"
                                        rows="4"
                                        placeholder="Write an admin reply..."
                                        class="block w-full resize-none rounded-2xl border-0 bg-transparent px-2 py-2 text-sm text-gray-950 outline-none ring-0 placeholder:text-gray-400 focus:ring-0 dark:text-white dark:placeholder:text-gray-500"
                                    ></textarea>

                                    @error('replyBody')
                                        <p class="px-2 pb-2 text-sm text-danger-600 dark:text-danger-400">{{ $message }}</p>
                                    @enderror

                                    <div class="flex flex-col gap-3 border-t border-gray-200 px-2 pt-3 sm:flex-row sm:items-center sm:justify-between dark:border-white/10">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Replies here are stored in the same conversation history staff see in the frontend.</p>

                                        <x-filament::button type="submit" wire:loading.attr="disabled" icon="heroicon-m-paper-airplane">
                                            <span wire:loading.remove wire:target="sendReply">Send Reply</span>
                                            <span wire:loading wire:target="sendReply">Sending...</span>
                                        </x-filament::button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex min-h-[72vh] items-center justify-center px-6 text-center">
                    <div class="max-w-md">
                        <h3 class="text-xl font-semibold text-gray-950 dark:text-white">No staff users available</h3>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Once an HR Staff or Employee account exists, the admin can review the thread and reply from here.</p>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>

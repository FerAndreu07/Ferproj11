<x-layouts.app title="Messages">
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-xs font-black uppercase tracking-[0.25em]">Communication</p>
            <h1 class="mt-2 text-4xl leading-none">Messages</h1>
            <p class="mt-3 max-w-2xl font-semibold">Open a teammate thread, review the conversation, and send updates from one clean messenger-style workspace.</p>
        </div>
    </section>

    <div data-vue-component="message-center" data-props='@json(['endpoint' => route('messages.data'), 'storeEndpoint' => route('messages.store')])'></div>
</x-layouts.app>

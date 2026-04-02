<x-layouts.app title="User Accounts">
    <section class="neo-card mb-6 bg-[var(--color-sky)]">
        <h2 class="text-3xl">User Accounts</h2>
        <p class="mt-3 max-w-3xl font-semibold">This Blade page is where staff create employee login accounts, link them to employee records, and keep those assignments updated.</p>
    </section>

    <div data-vue-component="user-accounts-table" data-props='@json(['endpoint' => route('user-accounts.data'), 'storeEndpoint' => route('user-accounts.store'), 'selectedEmployeeId' => $selectedEmployeeId])'></div>
</x-layouts.app>

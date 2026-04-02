<x-layouts.app title="Employees">
    <section class="neo-card mb-6 bg-[var(--color-pink)]">
        <h2 class="text-3xl">Employee Directory</h2>
        <p class="mt-3 max-w-3xl font-semibold">HR Staff now manage employee records directly here in the Blade frontend. Admin still has the separate Filament admin panel.</p>
    </section>

    <div data-vue-component="employee-directory" data-props='@json(['endpoint' => route('employees.data'), 'storeEndpoint' => route('employees.store'), 'userAccountsUrl' => route('user-accounts.index')])'></div>
</x-layouts.app>


<x-layouts.app title="Departments">
    <section class="neo-card mb-6 bg-[var(--color-mint)]">
        <h2 class="text-3xl">Departments</h2>
        <p class="mt-3 max-w-3xl font-semibold">HR and staff can add, edit, and organize departments here in the main Blade workspace.</p>
    </section>

    <div data-vue-component="department-list" data-props='@json(['endpoint' => route('departments.data'), 'storeEndpoint' => route('departments.store')])'></div>
</x-layouts.app>

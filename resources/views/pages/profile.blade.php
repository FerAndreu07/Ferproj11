<x-layouts.app title="Profile">
    @php
        $user = auth()->user();
        $employee = $user->employee;
        $initials = collect(explode(' ', $user->name))->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('');
    @endphp

    <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <section class="neo-card">
            <div class="flex items-center gap-4">
                @if ($employee?->avatar_url)
                    <img src="{{ $employee->avatar_url }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full border-4 border-black object-cover">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-black bg-[var(--color-lemon)] text-2xl font-black uppercase">
                        {{ $initials }}
                    </div>
                @endif
                <div>
                    <h2 class="text-3xl">{{ $user->name }}</h2>
                    <p class="mt-2 font-semibold">{{ $user->email }}</p>
                    <p class="mt-1 font-black uppercase">{{ $user->roles->pluck('name')->join(', ') }}</p>
                </div>
            </div>
        </section>

        <section class="neo-card">
            <h2 class="text-2xl">Account Details</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-xs font-black uppercase">Department</p>
                    <p class="mt-2 font-semibold">{{ $employee?->department?->name ?? 'Not assigned yet' }}</p>
                </div>
                <div>
                    <p class="text-xs font-black uppercase">Position</p>
                    <p class="mt-2 font-semibold">{{ $employee?->position ? config('employee.positions.' . $employee->position, $employee->position) : 'Not assigned yet' }}</p>
                </div>
                <div>
                    <p class="text-xs font-black uppercase">Phone</p>
                    <p class="mt-2 font-semibold">{{ $employee?->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <p class="text-xs font-black uppercase">Status</p>
                    <p class="mt-2 font-semibold">{{ $employee?->status ? str($employee->status)->replace('_', ' ')->title() : 'No employee record' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-black uppercase">Address</p>
                    <p class="mt-2 font-semibold">{{ $employee?->address ?? 'Not provided' }}</p>
                </div>
            </div>
        </section>
    </div>
</x-layouts.app>

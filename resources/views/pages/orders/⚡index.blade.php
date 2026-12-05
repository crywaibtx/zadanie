<?php

use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        return [
            'orders' => auth()->user()
                ->orders()
                ->with('status')
                ->latest()
                ->get(),
        ];
    }
};
?>

<section class="mx-auto w-full max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="xl">
                Мои записи
            </flux:heading>

            <flux:subheading>
                Ваши записи на приём к врачу
            </flux:subheading>
        </div>

        <flux:button
            variant="primary"
            :href="route('orders.create')"
            wire:navigate
        >
            Записаться к врачу
        </flux:button>
    </div>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-green-700 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 space-y-4">
        @forelse ($orders as $order)
            <x-order-card :order="$order" />
        @empty
            <p>У вас пока нет записей.</p>
        @endforelse
    </div>
</section>
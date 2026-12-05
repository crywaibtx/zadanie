<?php

use Livewire\Component;
use App\Models\Order;
use App\Models\Status;

new class extends Component
{
    public function with(): array
    {
        return [
            'orders' => Order::with(['user', 'status'])
                ->latest()
                ->get(),

            'statuses' => Status::orderBy('id')->get(),
        ];
    }

    public function updateStatus(int $orderId, int $statusId): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $order = Order::findOrFail($orderId);
        $status = Status::findOrFail($statusId);

        $order->update([
            'status_id' => $status->id,
        ]);

        session()->flash('success', 'Статус записи обновлён.');
    }
};
?>

<section class="mx-auto w-full max-w-5xl">

    <flux:heading size="xl">
        Все записи
    </flux:heading>

    <flux:subheading>
        Управление записями пациентов на приём
    </flux:subheading>

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-green-700 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 space-y-4">

        @forelse ($orders as $order)

            <x-order-card :order="$order">

                <flux:heading>
                    Пациент
                </flux:heading>
                <p>{{ $order->user->fullName() }}</p>
                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <flux:subheading>
                            Телефон
                        </flux:subheading>
                        <a href="tel:{{ $order->user->tel }}">
                            {{ $order->user->tel }}
                        </a>
                    </div>
                    <div>
                        <flux:subheading>
                            Электронная почта
                        </flux:subheading>
                        <a
                            class="break-all"
                            href="mailto:{{ $order->user->email }}"
                        >
                            {{ $order->user->email }}
                        </a>
                    </div>
                </div>
                <div class="mt-4 max-w-sm">
                    <flux:select
                        label="Изменить статус"
                        wire:change="updateStatus({{ $order->id }}, $event.target.value)"
                    >
                        @foreach ($statuses as $status)
                            <flux:select.option
                                :value="$status->id"
                                :selected="$order->status_id === $status->id"
                            >
                                {{ $status->title }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                </div>
            </x-order-card>

        @empty
            <p>Записей пока нет.</p>
        @endforelse
    </div>
</section>
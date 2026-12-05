@props(['order'])

<?php
    $color = match ($order->status->title) {
        'новая' => 'blue',
        'подтверждена' => 'green',
        'приём состоялся' => 'zinc',
        'отменена' => 'red',
        default => 'zinc',
    };
?>

<article class="rounded-xl border border-zinc-300 p-4 dark:border-zinc-700">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <flux:heading size="lg">
                {{ $order->specialization }}
            </flux:heading>

            <flux:subheading>
                {{ $order->doctor }}
            </flux:subheading>
        </div>

        <flux:badge :color="$color">
            {{ $order->status->title }}
        </flux:badge>
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
        <div class="flex items-center gap-2">
            <flux:icon.calendar class="size-4" />
            <p>{{ $order->date->format('d.m.Y') }}</p>
        </div>

        <div class="flex items-center gap-2">
            <flux:icon.clock class="size-4" />
            <p>{{ substr($order->time, 0, 5) }}</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 gap-4 border-t border-zinc-300 pt-4 sm:grid-cols-2 dark:border-zinc-700">
        <div>
            <flux:subheading>
                Причина обращения
            </flux:subheading>
            <p class="break-words">{{ $order->reason }}</p>
        </div>

        <div>
            <flux:subheading>
                Способ оплаты
            </flux:subheading>
            <p>{{ $order->payment }}</p>
        </div>
    </div>

    @if ($slot->isNotEmpty())
        <div class="mt-4 border-t border-zinc-300 pt-4 dark:border-zinc-700">
            {{ $slot }}
        </div>
    @endif
</article>
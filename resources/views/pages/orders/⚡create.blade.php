<?php

use Livewire\Component;
use App\Models\Order;
use Illuminate\Validation\Rule;
use App\Models\Status;

new class extends Component
{
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';

    protected function rules(): array
    {
        return [
            'specialization' => [
                'required',
                Rule::in(Order::SPECIALIZATIONS),
            ],
            'doctor' => [
                'required',
                Rule::in(Order::DOCTORS),
            ],
            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'time' => [
                'required',
                'date_format:H:i',
            ],
            'reason' => [
                'required',
                'string',
                'max:1000',
            ],
            'payment' => [
                'required',
                Rule::in(Order::PAYMENTS),
            ],
        ];
    }

    public function save()
    {
        abort_unless(auth()->check() && ! auth()->user()->isAdmin(), 403);

        $data = $this->validate();

        $data['status_id'] = Status::where('title', Status::NEW)
            ->firstOrFail()->id;

        auth()->user()->orders()->create($data);

        session()->flash('success', 'Вы записаны на приём. Статус записи — «новая».');

        return $this->redirectRoute('orders.index', navigate: true);
    }
};
?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl">
        Запись к врачу
    </flux:heading>

    <flux:subheading>
        Заполните форму для записи на приём
    </flux:subheading>

    <form wire:submit="save"
        class="mt-6 grid gap-6 sm:grid-cols-2">

        <flux:select wire:model="specialization"
            label="Специализация"
            required>
            <option value="">Выберите специализацию</option>

            @foreach (Order::SPECIALIZATIONS as $item)
                <option value="{{ $item }}">{{ $item }}</option>
            @endforeach
        </flux:select>

        <flux:select wire:model="doctor"
            label="Врач"
            required>
            <option value="">Выберите врача</option>

            @foreach (Order::DOCTORS as $item)
                <option value="{{ $item }}">{{ $item }}</option>
            @endforeach
        </flux:select>

        <flux:input
            type="date"
            wire:model="date"
            label="Дата приёма"
            min="{{ now()->toDateString() }}"
            required
        />

        <flux:input
            type="time"
            wire:model="time"
            label="Время приёма"
            required
        />

        <flux:textarea
            wire:model="reason"
            label="Причина обращения"
            rows="3"
            class="sm:col-span-2"
            placeholder="Опишите причину обращения"
            required
        />
        <flux:radio.group
            wire:model="payment"
            label="Способ оплаты"
            class="sm:col-span-2"
        >
            @foreach (Order::PAYMENTS as $item)
                <flux:radio
                    value="{{ $item }}"
                    label="{{ $item }}"
                />
            @endforeach
        </flux:radio.group>

        <div class="flex flex-wrap justify-end gap-3 sm:col-span-2">
            <flux:button
                href="{{ route('orders.index') }}"
                wire:navigate
            >
                Отмена
            </flux:button>

            <flux:button
                type="submit"
                variant="primary"
            >
                Записаться
            </flux:button>
        </div>
    </form>
</section>
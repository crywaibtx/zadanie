<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }

        $users = [
            ['login' => 'administrator', 'lastname' => 'Администратор', 'firstname' => 'MedLine', 'tel' => '+70000000000', 'email' => 'admin@example.test', 'role' => 'admin'],
            ['login' => 'ivanov', 'lastname' => 'Иванов', 'firstname' => 'Алексей', 'tel' => '+79000000001', 'email' => 'ivanov@example.test', 'role' => 'user'],
            ['login' => 'smirnova', 'lastname' => 'Смирнова', 'firstname' => 'Мария', 'tel' => '+79000000002', 'email' => 'smirnova@example.test', 'role' => 'user'],
        ];

        foreach ($users as $data) {
            User::firstOrNew(['login' => $data['login']])->forceFill($data + [
                'password' => 'password',
                'email_verified_at' => now(),
            ])->save();
        }

        $status = Status::where('title', Status::NEW)->firstOrFail();
        foreach ([
            ['login' => 'ivanov', 'specialization' => 'Терапевт', 'doctor' => 'Смирнова Анна Сергеевна', 'date' => '2027-02-10', 'time' => '10:00', 'reason' => 'Профилактический осмотр', 'payment' => 'Наличные'],
            ['login' => 'smirnova', 'specialization' => 'Невролог', 'doctor' => 'Соколов Михаил Андреевич', 'date' => '2027-02-12', 'time' => '14:30', 'reason' => 'Консультация', 'payment' => 'Банковская карта'],
        ] as $order) {
            $user = User::where('login', $order['login'])->firstOrFail();
            unset($order['login']);
            DB::table('orders')->updateOrInsert(
                ['user_id' => $user->id, 'date' => $order['date'], 'time' => $order['time']],
                $order + ['status_id' => $status->id, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}

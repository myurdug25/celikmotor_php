<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KullaniciProfil;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@celikmotor.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'email' => 'admin@celikmotor.com',
                'password' => Hash::make('admin123'),
                'is_staff' => true,
            ]
        );

        KullaniciProfil::updateOrCreate(
            ['user_id' => $admin->id],
            ['rol' => 'ADMIN']
        );

        $this->command->info('Admin kullanıcı oluşturuldu!');
        $this->command->info('E-posta: admin@celikmotor.com');
        $this->command->info('Şifre: admin123');
        $this->command->info('Giriş: /urunler/giris/');
        $this->command->info('Admin panel: /admin');
    }
}

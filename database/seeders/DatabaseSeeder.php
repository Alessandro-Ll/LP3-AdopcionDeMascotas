<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mascota;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear Administrador
        User::create([
            'name' => 'Administrador General',
            'email' => 'admin@adopciones.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'telefono' => '962000001',
        ]);

        // 2. Crear Refugio
        $refugio = User::create([
            'name' => 'Refugio Huánuco Mascotas',
            'email' => 'refugio@adopciones.com',
            'password' => Hash::make('password123'),
            'role' => 'refugio',
            'telefono' => '962000002',
            'direccion' => 'Av. Universitaria 123, Amarilis',
        ]);

        // 3. Crear Adoptante
        $adoptante = User::create([
            'name' => 'Alessandro Llanto',
            'email' => 'adoptante@adopciones.com',
            'password' => Hash::make('password123'),
            'role' => 'adoptante',
            'telefono' => '962000003',
            'direccion' => 'Jirón Dos de Mayo 456, Huánuco',
            'motivo_adopcion' => 'Deseo brindar un hogar amoroso y espacio amplio.',
        ]);

        // 4. Crear Mascotas de Prueba
        Mascota::create([
            'user_id' => $refugio->id,
            'nombre' => 'Bobby',
            'especie' => 'Perro',
            'raza' => 'Mestizo',
            'edad' => 2,
            'sexo' => 'Macho',
            'descripcion' => 'Bobby es un perro juguetón, cariñoso y muy amigable con los niños.',
            'caracter' => 'Sociable y juguetón',
            'requisitos' => 'Casa con patio o espacio para ejercitarse.',
            'estado' => 'disponible',
        ]);

        Mascota::create([
            'user_id' => $refugio->id,
            'nombre' => 'Luna',
            'especie' => 'Gato',
            'raza' => 'Siamesa',
            'edad' => 1,
            'sexo' => 'Hembra',
            'descripcion' => 'Luna es tranquila, educada y acostumbrada a vivir en departamento.',
            'caracter' => 'Tranquila y cariñosa',
            'requisitos' => 'Compromiso de vacunación y esterilización.',
            'estado' => 'disponible',
        ]);
    }
}
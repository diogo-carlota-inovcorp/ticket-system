<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\Entity;
use App\Models\Inbox;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Criar admin na tabela contacts
        $admin = Contact::create([
            'name' => 'Administrador',
            'role_id' => 1,
            'email' => 'admin@ticketsystem.com',
            'password' => Hash::make('password'),
            'is_operator' => true,
        ]);

        // Associar admin a todas as inboxes
        $inboxes = Inbox::all();
        foreach ($inboxes as $inbox) {
            // Verificar se já não está associado
            if (!$inbox->operators()->where('operator_id', $admin->id)->exists()) {
                $inbox->operators()->attach($admin->id);
            }
        }

        // Criar entidade exemplo
        $entity = Entity::updateOrCreate(
            ['nif' => '123456789'],
            [
                'name' => 'Empresa Exemplo',
                'email' => 'contato@empresa.com',
                'phone' => '211234567',
            ]
        );

        // Criar cliente exemplo
        $client = Contact::updateOrCreate(
            ['email' => 'cliente@empresa.com'],
            [
                'name' => 'Cliente Exemplo',
                'role_id' => 3,
                'password' => Hash::make('password'),
                'is_operator' => false,
            ]
        );

        // Associar cliente à entidade
        if (!$client->entities()->where('entity_id', $entity->id)->exists()) {
            $client->entities()->attach($entity->id);
        }
    }
}

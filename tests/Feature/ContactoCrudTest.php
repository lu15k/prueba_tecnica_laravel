<?php

namespace Tests\Feature;

use App\Models\Contacto;
use App\Models\Entidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_contactos()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        Contacto::create(['nombre' => 'C1', 'entidad_id' => $entidad->id, 'identificacion' => 'ID1']);
        Contacto::create(['nombre' => 'C2', 'entidad_id' => $entidad->id, 'identificacion' => 'ID2']);

        $response = $this->getJson('/api/contactos');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_create_contacto()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);

        $data = [
            'nombre' => 'Nuevo Contacto',
            'email' => 'test@contacto.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'ID123',
            'telefono' => '555-5555',
        ];

        $response = $this->postJson('/api/contactos', $data);

        $response->assertStatus(201)
            ->assertJsonFragment($data);

        $this->assertDatabaseHas('contactos', ['identificacion' => 'ID123']);
    }

    public function test_cannot_create_contacto_with_duplicate_name_and_email()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        
        Contacto::create([
            'nombre' => 'Duplicado',
            'email' => 'dup@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'ID1',
        ]);

        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Duplicado',
            'email' => 'dup@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'ID2',
        ]);

        $response->assertStatus(422);
    }

    public function test_cannot_create_contacto_with_non_existent_entidad()
    {
        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Sin Entidad',
            'entidad_id' => 999,
            'identificacion' => 'ID999',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['entidad_id']);
    }

    public function test_can_update_contacto()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        $contacto = Contacto::create(['nombre' => 'Old Name', 'entidad_id' => $entidad->id, 'identificacion' => 'ID1']);

        $data = [
            'nombre' => 'New Name',
        ];

        $response = $this->putJson("/api/contactos/{$contacto->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment($data);

        $this->assertDatabaseHas('contactos', ['nombre' => 'New Name']);
    }

    public function test_can_delete_contacto()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        $contacto = Contacto::create(['nombre' => 'To Delete', 'entidad_id' => $entidad->id, 'identificacion' => 'ID1']);

        $response = $this->deleteJson("/api/contactos/{$contacto->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('contactos', ['id' => $contacto->id]);
    }
}

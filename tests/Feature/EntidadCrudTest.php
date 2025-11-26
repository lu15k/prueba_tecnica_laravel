<?php

namespace Tests\Feature;

use App\Models\Entidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EntidadCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_entidades()
    {
        Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        Entidad::create(['nombre' => 'Entidad 2', 'nit' => '222']);

        $response = $this->getJson('/api/entidades');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    public function test_can_create_entidad()
    {
        $data = [
            'nombre' => 'Nueva Entidad',
            'nit' => '123456789',
            'direccion' => 'Calle Falsa 123',
            'telefono' => '555-1234',
            'email' => 'contacto@entidad.com',
        ];

        $response = $this->postJson('/api/entidades', $data);

        $response->assertStatus(201)
            ->assertJsonFragment($data);

        $this->assertDatabaseHas('entidades', ['nit' => '123456789']);
    }

    public function test_cannot_create_entidad_without_required_fields()
    {
        $response = $this->postJson('/api/entidades', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nombre', 'nit']);
    }

    public function test_can_show_entidad()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad Show', 'nit' => '333']);

        $response = $this->getJson("/api/entidades/{$entidad->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['nombre' => 'Entidad Show']);
    }

    public function test_can_update_entidad()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad Old', 'nit' => '444']);

        $data = [
            'nombre' => 'Entidad Updated',
            'telefono' => '999-9999',
        ];

        $response = $this->putJson("/api/entidades/{$entidad->id}", $data);

        $response->assertStatus(200)
            ->assertJsonFragment($data);

        $this->assertDatabaseHas('entidades', ['nombre' => 'Entidad Updated']);
    }

    public function test_can_delete_entidad()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad Delete', 'nit' => '555']);

        $response = $this->deleteJson("/api/entidades/{$entidad->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('entidades', ['id' => $entidad->id]);
    }
}

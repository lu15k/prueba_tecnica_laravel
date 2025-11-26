<?php

namespace Tests\Feature;

use App\Models\Contacto;
use App\Models\Entidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class VerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_entidad()
    {
        $response = $this->postJson('/api/entidades', [
            'nombre' => 'Entidad Test',
            'nit' => '123456789',
            'email' => 'entidad@test.com',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('entidades', ['nit' => '123456789']);
    }

    public function test_can_create_contacto_with_valid_data()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);

        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Contacto 1',
            'email' => 'contacto1@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'ID123',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('contactos', ['identificacion' => 'ID123']);
    }

    public function test_cannot_create_contacto_with_invalid_entidad()
    {
        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Contacto 2',
            'email' => 'contacto2@test.com',
            'entidad_id' => 999, // Non-existent
            'identificacion' => 'ID456',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['entidad_id']);
    }

    public function test_cannot_create_contacto_with_duplicate_email_and_name()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        
        Contacto::create([
            'nombre' => 'Contacto Duplicate',
            'email' => 'duplicate@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'ID1',
        ]);

        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Contacto Duplicate',
            'email' => 'duplicate@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'ID2', // Different ID
        ]);

        $response->assertStatus(422);
        // Expecting custom error message or validation error
    }

    public function test_cannot_create_contacto_without_identificacion()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);

        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Contacto No ID',
            'email' => 'noid@test.com',
            'entidad_id' => $entidad->id,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['identificacion']);
    }

    public function test_cannot_create_contacto_with_duplicate_identificacion()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad 1', 'nit' => '111']);
        
        Contacto::create([
            'nombre' => 'Contacto ID 1',
            'email' => 'id1@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'UNIQUE_ID',
        ]);

        $response = $this->postJson('/api/contactos', [
            'nombre' => 'Contacto ID 2',
            'email' => 'id2@test.com',
            'entidad_id' => $entidad->id,
            'identificacion' => 'UNIQUE_ID',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['identificacion']);
    }
}

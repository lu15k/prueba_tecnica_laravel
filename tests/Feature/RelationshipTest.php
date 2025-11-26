<?php

namespace Tests\Feature;

use App\Models\Contacto;
use App\Models\Entidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_entidad_has_many_contactos()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad Rel', 'nit' => '123']);
        
        $contacto1 = Contacto::create([
            'nombre' => 'C1', 
            'entidad_id' => $entidad->id, 
            'identificacion' => 'ID1'
        ]);
        
        $contacto2 = Contacto::create([
            'nombre' => 'C2', 
            'entidad_id' => $entidad->id, 
            'identificacion' => 'ID2'
        ]);

        $this->assertTrue($entidad->contactos->contains($contacto1));
        $this->assertTrue($entidad->contactos->contains($contacto2));
        $this->assertEquals(2, $entidad->contactos->count());
    }

    public function test_contacto_belongs_to_entidad()
    {
        $entidad = Entidad::create(['nombre' => 'Entidad Rel', 'nit' => '123']);
        
        $contacto = Contacto::create([
            'nombre' => 'C1', 
            'entidad_id' => $entidad->id, 
            'identificacion' => 'ID1'
        ]);

        $this->assertTrue($contacto->entidad->is($entidad));
        $this->assertEquals($entidad->nombre, $contacto->entidad->nombre);
    }
}

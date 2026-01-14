<?php

namespace Tests\Unit;

use App\Models\Parket;
use App\Models\Zaliha;
use App\Models\Azuriranje;
use PHPUnit\Framework\TestCase;
use Tests\TestCase as BaseTestCase;

class ParketTest extends BaseTestCase
{
    /**
     * Test da se Parket model može kreirati
     */
    public function test_parket_can_be_created(): void
    {
        // Kreiraj parket
        $parket = Parket::factory()->create([
            'vrsta_drveta' => 'Hrastovina',
            'klasa_parketa' => 'A',
            'boja' => 'Prirodna',
            'vrsta' => 'Masiv',
            'cena_po_m2' => 100.50,
        ]);

        // Proveri da je parket kreiran
        $this->assertNotNull($parket->id);
        $this->assertEquals('Hrastovina', $parket->vrsta_drveta);
        $this->assertEquals('A', $parket->klasa_parketa);
        $this->assertEquals(100.50, $parket->cena_po_m2);
    }

    /**
     * Test da Parket ima relaciju sa Zaliha
     */
    public function test_parket_has_many_zalihas(): void
    {
        // Kreiraj parket sa zalihama
        $parket = Parket::factory()->has(Zaliha::factory()->count(3))->create();

        // Proveri da parket ima 3 zalihe
        $this->assertCount(3, $parket->zalihas);
        $this->assertTrue($parket->zalihas->every(fn ($z) => $z->parket_id === $parket->id));
    }

    /**
     * Test da se može pristupiti zalihama kroz parket
     */
    public function test_can_access_parket_zalihas(): void
    {
        // Kreiraj parket i zaliku
        $parket = Parket::factory()->create();
        $zaliha = Zaliha::factory()->create(['parket_id' => $parket->id]);

        // Proveri relaciju
        $this->assertEquals($zaliha->parket_id, $parket->id);
        $this->assertTrue($parket->zalihas->contains($zaliha));
    }

    /**
     * Test Parket atributi i castanje
     */
    public function test_parket_attributes_are_correct(): void
    {
        $parket = Parket::factory()->create([
            'vrsta_drveta' => 'Bukva',
            'klasa_parketa' => 'B',
            'boja' => 'Tamna',
            'vrsta' => 'Furnir',
            'cena_po_m2' => 75.99,
        ]);

        // Proveri da su atributi ispravni
        $this->assertTrue(isset($parket->id));
        $this->assertTrue(isset($parket->vrsta_drveta));
        $this->assertTrue(isset($parket->klasa_parketa));
        $this->assertTrue(isset($parket->cena_po_m2));
    }

    /**
     * Test brisanje parketa
     */
    public function test_parket_can_be_deleted(): void
    {
        $parket = Parket::factory()->create();
        $id = $parket->id;

        // Obriši parket
        $parket->delete();

        // Proveri da je obrisan
        $this->assertNull(Parket::find($id));
    }
}

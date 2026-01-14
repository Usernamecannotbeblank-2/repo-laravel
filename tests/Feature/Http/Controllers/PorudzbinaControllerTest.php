<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Kupac;
use App\Models\Porudzbina;
use App\Models\Zaliha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\PorudzbinaController
 */
final class PorudzbinaControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $porudzbinas = Porudzbina::factory()->count(3)->create();

        $response = $this->get(route('porudzbinas.index'));

        $response->assertOk();
        $response->assertViewIs('porudzbina.index');
        $response->assertViewHas('porudzbinas', $porudzbinas);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('porudzbinas.create'));

        $response->assertOk();
        $response->assertViewIs('porudzbina.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PorudzbinaController::class,
            'store',
            \App\Http\Requests\PorudzbinaControllerStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $zaliha = Zaliha::factory()->create();
        $kupac = Kupac::factory()->create();
        $status = fake()->randomElement(/** enum_attributes **/);
        $adresa_isporuke = fake()->word();
        $porucena_kolicina = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->post(route('porudzbinas.store'), [
            'zaliha_id' => $zaliha->id,
            'kupac_id' => $kupac->id,
            'status' => $status,
            'adresa_isporuke' => $adresa_isporuke,
            'porucena_kolicina' => $porucena_kolicina,
        ]);

        $porudzbinas = Porudzbina::query()
            ->where('zaliha_id', $zaliha->id)
            ->where('kupac_id', $kupac->id)
            ->where('status', $status)
            ->where('adresa_isporuke', $adresa_isporuke)
            ->where('porucena_kolicina', $porucena_kolicina)
            ->get();
        $this->assertCount(1, $porudzbinas);
        $porudzbina = $porudzbinas->first();

        $response->assertRedirect(route('porudzbinas.index'));
        $response->assertSessionHas('porudzbina.id', $porudzbina->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $porudzbina = Porudzbina::factory()->create();

        $response = $this->get(route('porudzbinas.show', $porudzbina));

        $response->assertOk();
        $response->assertViewIs('porudzbina.show');
        $response->assertViewHas('porudzbina', $porudzbina);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $porudzbina = Porudzbina::factory()->create();

        $response = $this->get(route('porudzbinas.edit', $porudzbina));

        $response->assertOk();
        $response->assertViewIs('porudzbina.edit');
        $response->assertViewHas('porudzbina', $porudzbina);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\PorudzbinaController::class,
            'update',
            \App\Http\Requests\PorudzbinaControllerUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $porudzbina = Porudzbina::factory()->create();
        $zaliha = Zaliha::factory()->create();
        $kupac = Kupac::factory()->create();
        $status = fake()->randomElement(/** enum_attributes **/);
        $adresa_isporuke = fake()->word();
        $porucena_kolicina = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->put(route('porudzbinas.update', $porudzbina), [
            'zaliha_id' => $zaliha->id,
            'kupac_id' => $kupac->id,
            'status' => $status,
            'adresa_isporuke' => $adresa_isporuke,
            'porucena_kolicina' => $porucena_kolicina,
        ]);

        $porudzbina->refresh();

        $response->assertRedirect(route('porudzbinas.index'));
        $response->assertSessionHas('porudzbina.id', $porudzbina->id);

        $this->assertEquals($zaliha->id, $porudzbina->zaliha_id);
        $this->assertEquals($kupac->id, $porudzbina->kupac_id);
        $this->assertEquals($status, $porudzbina->status);
        $this->assertEquals($adresa_isporuke, $porudzbina->adresa_isporuke);
        $this->assertEquals($porucena_kolicina, $porudzbina->porucena_kolicina);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $porudzbina = Porudzbina::factory()->create();

        $response = $this->delete(route('porudzbinas.destroy', $porudzbina));

        $response->assertRedirect(route('porudzbinas.index'));

        $this->assertModelMissing($porudzbina);
    }
}

<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Evidencija;
use App\Models\Radnik;
use App\Models\Zaliha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\EvidencijaController
 */
final class EvidencijaControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $evidencijas = Evidencija::factory()->count(3)->create();

        $response = $this->get(route('evidencijas.index'));

        $response->assertOk();
        $response->assertViewIs('evidencija.index');
        $response->assertViewHas('evidencijas', $evidencijas);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('evidencijas.create'));

        $response->assertOk();
        $response->assertViewIs('evidencija.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\EvidencijaController::class,
            'store',
            \App\Http\Requests\EvidencijaControllerStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $radnik = Radnik::factory()->create();
        $zaliha = Zaliha::factory()->create();
        $vreme_azuriranja = Carbon::parse(fake()->dateTime());

        $response = $this->post(route('evidencijas.store'), [
            'radnik_id' => $radnik->id,
            'zaliha_id' => $zaliha->id,
            'vreme_azuriranja' => $vreme_azuriranja->toDateTimeString(),
        ]);

        $evidencijas = Evidencija::query()
            ->where('radnik_id', $radnik->id)
            ->where('zaliha_id', $zaliha->id)
            ->where('vreme_azuriranja', $vreme_azuriranja)
            ->get();
        $this->assertCount(1, $evidencijas);
        $evidencija = $evidencijas->first();

        $response->assertRedirect(route('evidencijas.index'));
        $response->assertSessionHas('evidencija.id', $evidencija->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $evidencija = Evidencija::factory()->create();

        $response = $this->get(route('evidencijas.show', $evidencija));

        $response->assertOk();
        $response->assertViewIs('evidencija.show');
        $response->assertViewHas('evidencija', $evidencija);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $evidencija = Evidencija::factory()->create();

        $response = $this->get(route('evidencijas.edit', $evidencija));

        $response->assertOk();
        $response->assertViewIs('evidencija.edit');
        $response->assertViewHas('evidencija', $evidencija);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\EvidencijaController::class,
            'update',
            \App\Http\Requests\EvidencijaControllerUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $evidencija = Evidencija::factory()->create();
        $radnik = Radnik::factory()->create();
        $zaliha = Zaliha::factory()->create();
        $vreme_azuriranja = Carbon::parse(fake()->dateTime());

        $response = $this->put(route('evidencijas.update', $evidencija), [
            'radnik_id' => $radnik->id,
            'zaliha_id' => $zaliha->id,
            'vreme_azuriranja' => $vreme_azuriranja->toDateTimeString(),
        ]);

        $evidencija->refresh();

        $response->assertRedirect(route('evidencijas.index'));
        $response->assertSessionHas('evidencija.id', $evidencija->id);

        $this->assertEquals($radnik->id, $evidencija->radnik_id);
        $this->assertEquals($zaliha->id, $evidencija->zaliha_id);
        $this->assertEquals($vreme_azuriranja, $evidencija->vreme_azuriranja);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $evidencija = Evidencija::factory()->create();

        $response = $this->delete(route('evidencijas.destroy', $evidencija));

        $response->assertRedirect(route('evidencijas.index'));

        $this->assertModelMissing($evidencija);
    }
}

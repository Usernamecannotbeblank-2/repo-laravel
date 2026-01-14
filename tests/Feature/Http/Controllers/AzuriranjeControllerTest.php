<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Azuriranje;
use App\Models\Parket;
use App\Models\Vlasnik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\AzuriranjeController
 */
final class AzuriranjeControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $azuriranjes = Azuriranje::factory()->count(3)->create();

        $response = $this->get(route('azuriranjes.index'));

        $response->assertOk();
        $response->assertViewIs('azuriranje.index');
        $response->assertViewHas('azuriranjes', $azuriranjes);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('azuriranjes.create'));

        $response->assertOk();
        $response->assertViewIs('azuriranje.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AzuriranjeController::class,
            'store',
            \App\Http\Requests\AzuriranjeControllerStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $parket = Parket::factory()->create();
        $vlasnik = Vlasnik::factory()->create();
        $polje = fake()->word();
        $vreme_azuriranja = Carbon::parse(fake()->dateTime());

        $response = $this->post(route('azuriranjes.store'), [
            'parket_id' => $parket->id,
            'vlasnik_id' => $vlasnik->id,
            'polje' => $polje,
            'vreme_azuriranja' => $vreme_azuriranja->toDateTimeString(),
        ]);

        $azuriranjes = Azuriranje::query()
            ->where('parket_id', $parket->id)
            ->where('vlasnik_id', $vlasnik->id)
            ->where('polje', $polje)
            ->where('vreme_azuriranja', $vreme_azuriranja)
            ->get();
        $this->assertCount(1, $azuriranjes);
        $azuriranje = $azuriranjes->first();

        $response->assertRedirect(route('azuriranjes.index'));
        $response->assertSessionHas('azuriranje.id', $azuriranje->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $azuriranje = Azuriranje::factory()->create();

        $response = $this->get(route('azuriranjes.show', $azuriranje));

        $response->assertOk();
        $response->assertViewIs('azuriranje.show');
        $response->assertViewHas('azuriranje', $azuriranje);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $azuriranje = Azuriranje::factory()->create();

        $response = $this->get(route('azuriranjes.edit', $azuriranje));

        $response->assertOk();
        $response->assertViewIs('azuriranje.edit');
        $response->assertViewHas('azuriranje', $azuriranje);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\AzuriranjeController::class,
            'update',
            \App\Http\Requests\AzuriranjeControllerUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $azuriranje = Azuriranje::factory()->create();
        $parket = Parket::factory()->create();
        $vlasnik = Vlasnik::factory()->create();
        $polje = fake()->word();
        $vreme_azuriranja = Carbon::parse(fake()->dateTime());

        $response = $this->put(route('azuriranjes.update', $azuriranje), [
            'parket_id' => $parket->id,
            'vlasnik_id' => $vlasnik->id,
            'polje' => $polje,
            'vreme_azuriranja' => $vreme_azuriranja->toDateTimeString(),
        ]);

        $azuriranje->refresh();

        $response->assertRedirect(route('azuriranjes.index'));
        $response->assertSessionHas('azuriranje.id', $azuriranje->id);

        $this->assertEquals($parket->id, $azuriranje->parket_id);
        $this->assertEquals($vlasnik->id, $azuriranje->vlasnik_id);
        $this->assertEquals($polje, $azuriranje->polje);
        $this->assertEquals($vreme_azuriranja, $azuriranje->vreme_azuriranja);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $azuriranje = Azuriranje::factory()->create();

        $response = $this->delete(route('azuriranjes.destroy', $azuriranje));

        $response->assertRedirect(route('azuriranjes.index'));

        $this->assertModelMissing($azuriranje);
    }
}

<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Parket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\ParketController
 */
final class ParketControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $parkets = Parket::factory()->count(3)->create();

        $response = $this->get(route('parkets.index'));

        $response->assertOk();
        $response->assertViewIs('parket.index');
        $response->assertViewHas('parkets', $parkets);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('parkets.create'));

        $response->assertOk();
        $response->assertViewIs('parket.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ParketController::class,
            'store',
            \App\Http\Requests\ParketControllerStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $vrsta_drveta = fake()->word();
        $klasa_parketa = fake()->randomElement(/** enum_attributes **/);
        $boja = fake()->word();
        $vrsta = fake()->word();

        $response = $this->post(route('parkets.store'), [
            'vrsta_drveta' => $vrsta_drveta,
            'klasa_parketa' => $klasa_parketa,
            'boja' => $boja,
            'vrsta' => $vrsta,
        ]);

        $parkets = Parket::query()
            ->where('vrsta_drveta', $vrsta_drveta)
            ->where('klasa_parketa', $klasa_parketa)
            ->where('boja', $boja)
            ->where('vrsta', $vrsta)
            ->get();
        $this->assertCount(1, $parkets);
        $parket = $parkets->first();

        $response->assertRedirect(route('parkets.index'));
        $response->assertSessionHas('parket.id', $parket->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $parket = Parket::factory()->create();

        $response = $this->get(route('parkets.show', $parket));

        $response->assertOk();
        $response->assertViewIs('parket.show');
        $response->assertViewHas('parket', $parket);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $parket = Parket::factory()->create();

        $response = $this->get(route('parkets.edit', $parket));

        $response->assertOk();
        $response->assertViewIs('parket.edit');
        $response->assertViewHas('parket', $parket);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ParketController::class,
            'update',
            \App\Http\Requests\ParketControllerUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $parket = Parket::factory()->create();
        $vrsta_drveta = fake()->word();
        $klasa_parketa = fake()->randomElement(/** enum_attributes **/);
        $boja = fake()->word();
        $vrsta = fake()->word();

        $response = $this->put(route('parkets.update', $parket), [
            'vrsta_drveta' => $vrsta_drveta,
            'klasa_parketa' => $klasa_parketa,
            'boja' => $boja,
            'vrsta' => $vrsta,
        ]);

        $parket->refresh();

        $response->assertRedirect(route('parkets.index'));
        $response->assertSessionHas('parket.id', $parket->id);

        $this->assertEquals($vrsta_drveta, $parket->vrsta_drveta);
        $this->assertEquals($klasa_parketa, $parket->klasa_parketa);
        $this->assertEquals($boja, $parket->boja);
        $this->assertEquals($vrsta, $parket->vrsta);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $parket = Parket::factory()->create();

        $response = $this->delete(route('parkets.destroy', $parket));

        $response->assertRedirect(route('parkets.index'));

        $this->assertModelMissing($parket);
    }
}

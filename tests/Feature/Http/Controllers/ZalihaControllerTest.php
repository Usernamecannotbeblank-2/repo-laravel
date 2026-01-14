<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Parket;
use App\Models\Zaliha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use JMac\Testing\Traits\AdditionalAssertions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * @see \App\Http\Controllers\ZalihaController
 */
final class ZalihaControllerTest extends TestCase
{
    use AdditionalAssertions, RefreshDatabase, WithFaker;

    #[Test]
    public function index_displays_view(): void
    {
        $zalihas = Zaliha::factory()->count(3)->create();

        $response = $this->get(route('zalihas.index'));

        $response->assertOk();
        $response->assertViewIs('zaliha.index');
        $response->assertViewHas('zalihas', $zalihas);
    }


    #[Test]
    public function create_displays_view(): void
    {
        $response = $this->get(route('zalihas.create'));

        $response->assertOk();
        $response->assertViewIs('zaliha.create');
    }


    #[Test]
    public function store_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ZalihaController::class,
            'store',
            \App\Http\Requests\ZalihaControllerStoreRequest::class
        );
    }

    #[Test]
    public function store_saves_and_redirects(): void
    {
        $parket = Parket::factory()->create();
        $kolicina = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->post(route('zalihas.store'), [
            'parket_id' => $parket->id,
            'kolicina' => $kolicina,
        ]);

        $zalihas = Zaliha::query()
            ->where('parket_id', $parket->id)
            ->where('kolicina', $kolicina)
            ->get();
        $this->assertCount(1, $zalihas);
        $zaliha = $zalihas->first();

        $response->assertRedirect(route('zalihas.index'));
        $response->assertSessionHas('zaliha.id', $zaliha->id);
    }


    #[Test]
    public function show_displays_view(): void
    {
        $zaliha = Zaliha::factory()->create();

        $response = $this->get(route('zalihas.show', $zaliha));

        $response->assertOk();
        $response->assertViewIs('zaliha.show');
        $response->assertViewHas('zaliha', $zaliha);
    }


    #[Test]
    public function edit_displays_view(): void
    {
        $zaliha = Zaliha::factory()->create();

        $response = $this->get(route('zalihas.edit', $zaliha));

        $response->assertOk();
        $response->assertViewIs('zaliha.edit');
        $response->assertViewHas('zaliha', $zaliha);
    }


    #[Test]
    public function update_uses_form_request_validation(): void
    {
        $this->assertActionUsesFormRequest(
            \App\Http\Controllers\ZalihaController::class,
            'update',
            \App\Http\Requests\ZalihaControllerUpdateRequest::class
        );
    }

    #[Test]
    public function update_redirects(): void
    {
        $zaliha = Zaliha::factory()->create();
        $parket = Parket::factory()->create();
        $kolicina = fake()->randomFloat(/** decimal_attributes **/);

        $response = $this->put(route('zalihas.update', $zaliha), [
            'parket_id' => $parket->id,
            'kolicina' => $kolicina,
        ]);

        $zaliha->refresh();

        $response->assertRedirect(route('zalihas.index'));
        $response->assertSessionHas('zaliha.id', $zaliha->id);

        $this->assertEquals($parket->id, $zaliha->parket_id);
        $this->assertEquals($kolicina, $zaliha->kolicina);
    }


    #[Test]
    public function destroy_deletes_and_redirects(): void
    {
        $zaliha = Zaliha::factory()->create();

        $response = $this->delete(route('zalihas.destroy', $zaliha));

        $response->assertRedirect(route('zalihas.index'));

        $this->assertModelMissing($zaliha);
    }
}

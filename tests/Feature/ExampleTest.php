<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Document;
use App\Models\Station;
use App\Models\User;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login', absolute: false));
    }

    public function test_gerant_documents_hide_and_ignore_prices_and_dates(): void
    {
        $station = Station::factory()->create();
        $gerant = User::factory()->create([
            'role' => User::ROLE_GERANT,
            'station_id' => $station->id,
        ]);
        $client = Client::create(['nom' => 'Client test']);

        $response = $this->actingAs($gerant)->post(route('documents.store'), [
            'type' => Document::TYPE_BON_LIVRAISON,
            'client_id' => $client->id,
            'date_document' => '2020-01-01',
            'lignes' => [[
                'designation' => 'Essence',
                'quantite' => 10,
                'prix_unitaire' => 900,
            ]],
        ]);

        $document = Document::with('lignes')->firstOrFail();
        $response->assertRedirect(route('documents.show', $document));
        $this->assertEquals(0, (float) $document->montant_total);
        $this->assertEquals(0, (float) $document->lignes->first()->prix_unitaire);
        $this->assertTrue($document->date_document->isToday());

        $this->get(route('documents.show', $document))
            ->assertOk()
            ->assertDontSee('Prix unitaire')
            ->assertDontSee('Date');

        $this->get(route('documents.print', $document))
            ->assertOk()
            ->assertDontSee('Prix unitaire')
            ->assertDontSee('Date :')
            ->assertDontSee('Merci pour votre confiance');
    }
}

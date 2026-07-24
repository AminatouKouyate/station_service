<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ApproIndexSmokeTest extends TestCase
{
    public function test_appro_index_renders_with_kpis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('approvisionnements.index'));

        $response->assertStatus(200);
        $response->assertSee('Tableau de bord — Approvisionnements', false);
        $response->assertSee('kpi-card', false);
        $response->assertSee('En attente', false);
        $response->assertSee('Montant validé', false);
    }
}

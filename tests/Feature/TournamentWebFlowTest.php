<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Registration;
use App\Models\Team;
use App\Models\Tournament;

class TournamentWebFlowTest extends TestCase
{
    use RefreshDatabase;

    public function vitrine_e_criacao_de_torneio()
    {
        $torneio = Tournament::create([
            'title'        => 'torneioTeste',
            'game'         => 'lol',
            'format'       => '5v5',
            'max_teams'    => 8,
            'entry_fee'    => 50.00,
            'status'       => 'aberto',
            'organizer_id' => 1
        ]);

        $response = $this->post(route('torneios.store'), [
            'title'        => 'torneioTeste',
            'game'         => 'lol',
            'format'       => '5v5',
            'max_teams'    => 8,
            'entry_fee'    => 50.00,
            'status'       => 'aberto',
            'organizer_id' => 1
        ]);
    }
}
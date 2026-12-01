<?php
namespace Tests\Unit;

use App\Services\TournamentRuleService;

test('aceita_apenas_jogadores_maiores_de_16_anos', function () {
    $jogador = new TournamentRuleService();

    $idadeJogador = $jogador->isElegibleAge('2010-05-20');

    expect($idadeJogador)->toBeGreaterThanOrEqual(16);
});

test('calcula_taxa_de_inscricao', function () {
    $inscricao = new TournamentRuleService();

    $calcularArrecadacao = $inscricao->calculatePrizeDistribution(50.00, 8);

    $this->assertEquals(400.00, $calcularArrecadacao['gross_total']);
    $this->assertEquals(40.00, $calcularArrecadacao['platform_fee']);
    $this->assertEquals(360.00, $calcularArrecadacao['net_prize_pool']);
    $this->assertEquals(252.00, $calcularArrecadacao['first_place']);
    $this->assertEquals(108.00, $calcularArrecadacao['second_place']);
});
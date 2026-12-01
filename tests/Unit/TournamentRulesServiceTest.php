<?php
namespace Tests\Unit;

use App\Services\TournamentRuleService;

test('apenas_jogadores_maiores_de_16_anos_sao_elegiveis', function () {
    //arrange prepara os dados para o teste
    $jogador1 = new TournamentRuleService();
    
    //act executa o método que deseja testar
    $resultado = $jogador1->isElegibleAge('2008-05-20', '2026-12-01');
    
    //assert verifica se o resultado foi o esperado
    expect($resultado)->toBe(true);
});

test('calcula_corretamente_a_distribuicao_da_premiacao', function () {
    $inscricao = new TournamentRuleService();

    $calcularArrecadacao = $inscricao->calculatePrizeDistribution(50.00, 8);

    $this->assertEquals(400.00, $calcularArrecadacao['gross_total']);
    $this->assertEquals(40.00,  $calcularArrecadacao['platform_fee']);
    $this->assertEquals(360.00, $calcularArrecadacao['net_prize_pool']);
    $this->assertEquals(252.00, $calcularArrecadacao['first_place']);
    $this->assertEquals(108.00, $calcularArrecadacao['second_place']);
});

test('vitoria_adiciona_25_pontos_derrota_desconta_10_pontos_nunca_fica_negativo', function () {
   $equipe1 = new TournamentRuleService();
   $equipe2 = new TournamentRuleService();
   $equipe3 = new TournamentRuleService();

   $vitoria  = $equipe1->calculateUpdateRanking(15, true);
   $derrota  = $equipe2->calculateUpdateRanking(20, false);
   $negativo = $equipe3->calculateUpdateRanking(5, false);

   expect($vitoria)->toBe(40);
   expect($derrota)->toBe(10);
   expect($negativo)->toBe(0);
});
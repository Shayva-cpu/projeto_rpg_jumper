<?php
// ==========================================
// CAÇA AO ERRO — A Guilda em números
// ==========================================
//
// Este arquivo tem 8 ERROS de pontuação e de digitação.
// Como jogar:
//   1) Abra no navegador (localhost/caca_ao_erro.php) e LEIA a mensagem do PHP.
//   2) Anote a linha que o PHP apontou.
//   3) Procure o erro (às vezes ele está na linha de cima!), corrija e recarregue.
//   4) Anote a linha onde o erro estava de verdade. Repita até aparecer a guilda.
// Resultado final esperado: a lista dos 3 heróis, o poder total (235) e a frase
// "Faltam heróis na guilda!".
// ==========================================
header('Content-Type: text/plain; charset=utf-8');

$guilda = "Guilda Jumper";  //Coloquei o ponto e vírgula que tava faltando - 1
$total_poder = 0;

$herois = [
    ['nome' => 'Kael',  'classe' => 'Guerreiro', 'poder' => 80],  //Tava faltando vírgula entre a "classe" e o "poder" - 2
    ['nome' => 'Lyra',  'classe' => 'Maga',      'poder' => 95],
    ['nome' => 'Torin', 'classe' => 'Arqueiro',  'poder' => 60],
    ['nome' => 'Shayva', 'classe' => 'Bandido',  'poder' => 5000],
];

function classificar($poder) {
    if ($poder >= 1000) {    //Tava faltando fechar o parentêses no IF - 3
        return 'DEUS DA GUERRA 🔥🔥🔥🔥🔥🔥';
    } elseif ($poder >= 90) {
        return 'Lendário';
    } elseif ($poder >= 70) {
        return 'Veterano';
    }
    return 'Novato';
}

echo "=== " . $guilda . " ===\n";

foreach ($herois as $heroi) {
    $nivel = classificar($heroi['poder']);
    $total_poder = $total_poder + $heroi['poder'];   //Variável "total_poder" estava sem o sifrão na frente - 4
    echo $heroi['nome'] . " (" . $heroi['classe'] . ") - " . $nivel . "\n";  //Variável "nivel" tava com 2 "l" - 5
}

echo "Poder total:" . $total_poder . "\n"; //A vírgula do "Poder total:" não tinha sido fechada - 6

$quantidade = count($herois);
if ($quantidade == 4) {  //Anteriormente, apenas um "=" estava atribuindo o valor à variável
    echo "Grupo completo!\n";
} else {
    echo "Faltam heróis na guilda!\n";
}  // Não tinha essa chave aqui, tava aberto


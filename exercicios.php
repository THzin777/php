<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            /* Para conter o box-shadow */
        }

        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .exercicio:last-child {
            border-bottom: none;
        }

        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .resultado strong {
            color: #004a99;
        }

        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }

        ul,
        ol {
            padding-left: 20px;
        }
    </style>
</head>










<body>


    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>


        <?php

        echo "<div class='exercicio'>";
        echo "<h3>Par ou Impar</h3>";
        $numeroCheck = 5;
        echo "<p>Número: <code>$numeroCheck</code></p>";
        $resultadoCheck = "";
        if ($numeroCheck % 2 == 0) {
            $resultadoCheck = "Par";
         } else {
            $resultadoCheck = "Impar";
        }
        echo "<div class='resultado'>O número é: <strong>$resultadoCheck</strong></div>";
        echo "</div>";



        echo "<div class='exercicio'>";
        echo "<h3>Cor Preferida (Switch)</h3>";
        $corNum = 2; 
        echo "<p>Número da Cor Preferida: <code>$corNum</code></p>";
        $corNome = "";
        switch ($corNum) {
            case 1: $corNome = "Azul"; break;
            case 2: $corNome = "Verde"; break;
            case 3: $corNome = "Amarelo"; break;
            case 4: $corNome = "Laranja"; break;
            case 5: $corNome = "Branco"; break;
            case 6: $corNome = "Preto"; break;
            case 7: $corNome = "Lilás"; break;
            default: $corNome = "Cor inválida";
        }
        echo "<div class='resultado'>Cor Preferida: <strong>$corNome</strong></div>";
        echo "</div>";


     
        
        echo "<div class='exercicio'>";
        echo "<h3>Lista de pares entre 0 e 10(For)</h3>";
        echo "<div class='resultado'>";
        for ($i = 0; $i <= 10; $i+=2) {
            echo "<strong>$i</strong> ";
        }
        echo "</div>";
        echo "</div>";


echo "<h3>1. Soma</h3>";
$a = 10;
$b = 5;
echo "Soma: " . ($a + $b);


echo "<h3>2. Média</h3>";
$n1 = 8;
$n2 = 7;
$n3 = 9;
echo "Média: " . (($n1 + $n2 + $n3) / 3);


echo "<h3>3. Metros para Centímetros</h3>";
$metros = 2;
echo $metros . " metros = " . ($metros * 100) . " cm";


echo "<h3>4. Área do Retângulo</h3>";
$base = 5;
$altura = 4;
echo "Área: " . ($base * $altura);


echo "<h3>5. Positivo ou Negativo</h3>";
$num = -3;

if($num > 0){
    echo "Positivo";
}elseif($num < 0){
    echo "Negativo";
}else{
    echo "Zero";
}


echo "<h3>6. Maioridade</h3>";
$idade = 18;

if($idade >= 18){
    echo "Maior de idade";
}else{
    echo "Menor de idade";
}


echo "<h3>7. Aprovação</h3>";
$media = 7;

if($media >= 6){
    echo "Aprovado";
}else{
    echo "Reprovado";
}


echo "<h3>8. Maior de Dois</h3>";
$x = 20;
$y = 15;

if($x > $y){
    echo "Maior número: $x";
}else{
    echo "Maior número: $y";
}


echo "<h3>9. Dia da Semana</h3>";
$dia = 2;

switch($dia){
    case 1: echo "Domingo"; break;
    case 2: echo "Segunda"; break;
    case 3: echo "Terça"; break;
    case 4: echo "Quarta"; break;
    case 5: echo "Quinta"; break;
    case 6: echo "Sexta"; break;
    case 7: echo "Sábado"; break;
}

echo "<h3>10. Vogal ou Consoante</h3>";
$letra = "a";

switch(strtolower($letra)){
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        echo "Vogal";
        break;
    default:
        echo "Consoante";
}


echo "<h3>11. Status do Pedido</h3>";
$status = "enviado";

switch($status){
    case "aguardando":
        echo "Pedido aguardando.";
        break;
    case "em_preparacao":
        echo "Pedido em preparação.";
        break;
    case "enviado":
        echo "Pedido enviado.";
        break;
    case "concluido":
        echo "Pedido concluído.";
        break;
}


echo "<h3>12. Contagem 1 a 10</h3>";

for($i = 1; $i <= 10; $i++){
    echo $i . " ";
}


echo "<h3>13. Pares de 1 a 20</h3>";

for($i = 2; $i <= 20; $i += 2){
    echo $i . " ";
}


echo "<h3>14. Tabuada do 7</h3>";
$num = 7;

for($i = 1; $i <= 10; $i++){
    echo "$num x $i = " . ($num * $i) . "<br>";
}


echo "<h3>15. Contagem Regressiva</h3>";
$cont = 10;

while($cont >= 1){
    echo $cont . " ";
    $cont--;
}


echo "<h3>16. Soma até 100</h3>";
$i = 1;
$soma = 0;

while($i <= 100){
    $soma += $i;
    $i++;
}

echo "Soma = $soma";


echo "<h3>17. Sorteio Simples</h3>";

$tentativas = 0;

do{
    $sorteio = rand(1,10);
    $tentativas++;
}while($sorteio != 5);

echo "Tentativas: $tentativas";


echo "<h3>18. Lista de Frutas</h3>";

$frutas = ["Maçã", "Banana", "Laranja", "Uva", "Pera"];

echo "<ul>";
foreach($frutas as $fruta){
    echo "<li>$fruta</li>";
}
echo "</ul>";

echo "<h3>19. Soma de Array</h3>";

$numeros = [10,20,30,40,50];
echo "Soma: " . array_sum($numeros);

echo "<h3>20. Array Associativo</h3>";

$aluno = [
    "nome" => "Arthur",
    "idade" => 18,
    "curso" => "Técnico em TI"
];

echo "Nome: " . $aluno["nome"] . "<br>";
echo "Idade: " . $aluno["idade"] . "<br>";
echo "Curso: " . $aluno["curso"] . "<br>";














        ?>
    </div>
</body>

</html>
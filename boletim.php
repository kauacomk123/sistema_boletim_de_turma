<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Boletim - Resultado</title>
</head>
<body>
    <div class="container">
<?php
if (isset($_POST['alunos'])) {
    foreach ($_POST['alunos'] as $aluno) {
        $nome = htmlspecialchars($aluno['nome'] ?? 'Sem nome');
        $curso = htmlspecialchars($aluno['curso'] ?? 'Sem curso');

        $notas = [
            (float)($aluno['nota1'] ?? 0),
            (float)($aluno['nota2'] ?? 0),
            (float)($aluno['nota3'] ?? 0),
            (float)($aluno['nota4'] ?? 0),
        ];

        // Remove notas vazias para o cálculo correto da média
        $notas_validas = array_filter($notas, function($n) {
            return $n > 0;
        });

        $media = count($notas_validas) > 0 ? array_sum($notas_validas) / count($notas_validas) : 0;

        if ($media >= 7) {
            $situacao = "Aprovado";
            $classe_situacao = "aprovado";
        } elseif ($media >= 4) {
            $situacao = "Recuperação";
            $classe_situacao = "recuperacao";
        } else {
            $situacao = "Reprovado";
            $classe_situacao = "reprovado";
        }

        echo "<div class='boletim-container'>";
        echo "<h1>Boletim - Resultado</h1>";
        echo "<p><strong>Aluno:</strong> " . $nome . "</p>";
        echo "<p><strong>Curso:</strong> " . $curso . "</p>";
        echo "<ul>";
        foreach ($notas as $i => $n) {
            echo "<li>Nota " . ($i + 1) . ": " . number_format($n, 1, ',', '.') . "</li>";
        }
        echo "</ul>";
        echo "<p><strong>Média:</strong> " . number_format($media, 1, ',', '.') . "</p>";
        echo "<p><strong>Situação:</strong> <span class='{$classe_situacao}'>{$situacao}</span></p>";
        echo "</div>"; // A tag de fechamento da div está agora dentro do loop
    }
    // O link de voltar está agora fora do loop e não em um contêiner de boletim
   
}
?>
</div>
 <a href='quantidadeAluno.html' class='botao-voltar'>Voltar para o início</a>;
</body>
</html>
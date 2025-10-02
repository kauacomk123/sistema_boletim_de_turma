<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Alunos</title>
</head>
<body>
    <div class="container">
        <h1>Cadastro de Alunos</h1>
        
        <form action="boletim.php" method="post">
            <div class="aluno-form-container">
                <?php
                $qtde = $_POST["qtde"] ?? 1;
                for ($i = 0; $i < $qtde; $i++) {
                    echo "<div class='aluno-form-wrapper'>";
                    echo "<h2>Aluno " . ($i + 1) . "</h2>";
                    echo "Nome: <input type='text' name='alunos[$i][nome]'>";
                    echo "Curso: <input type='text' name='alunos[$i][curso]'>";
                    echo "Nota 1: <input type='number' step='0.1' name='alunos[$i][nota1]'>";
                    echo "Nota 2: <input type='number' step='0.1' name='alunos[$i][nota2]'>";
                    echo "Nota 3: <input type='number' step='0.1' name='alunos[$i][nota3]'>";
                    echo "Nota 4: <input type='number' step='0.1' name='alunos[$i][nota4]'>";
                    echo "</div>";
                }
                ?>
            </div>
            <input type='submit' value='Gerar' class="gerar-btn">
        </form>

        <a href='quantidadeAluno.html' class='botao-voltar'>Voltar</a>
    </div>
</body>
</html>
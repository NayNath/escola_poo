<?php
require_once 'Aluno.php';
//chama a classe 'Aluno.php'
require_once 'Professor.php';
//chama a classe 'Professor.php'

$pessoas = [
    //constroi um array 'pessoas'
    new Aluno("João Silva", 17, "Informática", 8.5),
    new Aluno("Maria Souza", 16, "Administração", 5.8),
    new Professor("Carlos Pereira", 42, "CarlosPereira@gmail.com","Matemática", 4200.00),
    new Professor("Ana Lima", 35, "AnaLima@gmail.com", "Português", 3900.00)
    //passa valores de 'alunos' e 'professores' dentro desse array
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Sistema Escolar</h1>
        <table>
            <thead>
                <tr>
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Descrição</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pessoas as $p): ?>
                <tr>
                    <td><?= $p->getTipo(); ?></td>
                    <!--chama o getTipo da classe 'Aluno' -->
                    <td><?= $p->getNome(); ?></td>
                    <!--chama o getNome da classe 'Pessoa' -->
                    <td><?= $p->getIdade(); ?></td>
                    <!--chama o getIdade da classe 'Pessoa' -->
                    <td><?= $p->getDescricao(); ?></td>
                    <!--chama o getDescricao da classe 'Pessoa' -->
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <footer>
            <p>Desenvolvido em PHP Orientado a Objetos – Exemplo de Herança e Polimorfismo</p>
        </footer>
    </div>
</body>
</html>

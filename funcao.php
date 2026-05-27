
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>AULA 29/04/2026 - FUNÇÕES EM PHP</h1>
    <p><?php 
        function soma(int $a, int $b): int {
            return $a + $b;
        }
        echo soma(3, 3);
    ?></p>

    <p><?php 
        function boas_vindas() {
            echo "Seja bem-vindo ao sistema!";
        }
        echo boas_vindas();

    ?></p>
    <p><?php 
        function saudar($nome) {
            echo "Olá, " . $nome;
        }
        echo saudar("João");
    ?></p>
    <form method="#POST">
        <span>Nome: </span><input type="text" name="nome">
        <button type="submit">Enviar</button>
    </form>
    <br>
    <?php 
        if(isset($_POST['nome'])){
            saudar($_POST['nome']);
        }

    ?>
    <?php 
        // echo saudar('nome');
    ?>
    <!-- <form method="#POST">
        <span>Número 1: <input type="number"></span>
        <br>
        <span>Número 2: <input type="number"></span>
        <button type="submit">Calcular</button>
    </form> -->
    <br>
    <br>
    <?php
        function somar(int $a, int $b) : int {
            return $a + $b;
        }
    ?>
    Resultado da soma é: <?=somar(2, 2);?>
    <br><br>
    <?php 
        function numeroMaior(int $n1, int $n2, int $n3) {
            if($n1 > $n2 && $n1 > $n3){
                echo "O número maior é: " . $n1;
            } else if($n2 > $n1 && $n2 > $n3){
                echo "O número maior é : " . $n2;
            } else {
                echo "O número maior é : " . $n3;               
            }  
        }
        echo numeroMaior(3, 4, 5);
    ?>
    // strlen()
    // is_numeric()
    // ctype_upper()
    <br><br>
    <?php 
        // Retorna verdadeiro se a senha possuir pelo menos uma letra maiúscula
        function temMaiuscula($senha){
            for($i = 0; $i < strlen($senha); $i++){
                if(ctype_upper($senha[$i])) {
                    return true;
                }
            }
            return false;
        }

        // Retorna verdadeiro se a senha pussuir pelo menos 8 caracteres
        function temTamanhoMinimo($senha){
            return strlen($senha) >= 8;
        }

        // Retorna verdadeiro se a senha possuir pelo menos um número
        function temNumero($senha){
            for($i = 0; $i < strlen($senha); $i++){
                if(is_numeric($senha[$i])) {
                    return true;
                }
            }
            return false;
        }

        function senhaValida($senha){
            return temTamanhoMinimo($senha) && temNumero($senha) && temMaiuscula($senha)
        }

        $senha = "Senha123";

        if(senhaValida($senha)){
            echo "Senha Válida";
        } else {
            echo "Senha Incorreta";
        }
    ?>
</body>
</html>
<?php
include_once("includes/header.php");

$arquivo = "pets.json";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $pet = [
        "nome_do_Pet" => $_POST["nome_do_Pet"] ?? "",
        "idade_do_Pet" => $_POST["idade_do_Pet"] ?? "",
        "tipo_do_Pet" => $_POST["tipo_do_Pet"] ?? "",
        "dia_de_consulta" => $_POST["dia_de_consulta"] ?? "",
        "horario_de_consulta" => $_POST["horario_de_consulta"] ?? ""
    ];


    if (file_exists($arquivo)) {
        $dados = json_decode(file_get_contents($arquivo), true);
        if (!is_array($dados)) {
            $dados = [];
        }
    } else {
        $dados = [];
    }

  
    $dados[] = $pet;


    file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    
    header("Location: tabela.php");
    exit;
} else {
    echo "<p style='text-align:center; color:red;'>Acesso inválido! Por favor, use o formulário de cadastro.</p>";
}

include_once("includes/footer.php");
?>

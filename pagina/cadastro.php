<?php
include_once("../includes/header.php");



$data_minima = date('Y-m-d');
?>

<div>
    <link rel="stylesheet" href="cadastro.css">
    <link rel="stylesheet" href="../includes/header.css">
    <h2>Cadastro de Pet</h2>

    <form action="salvar.php" method="post">
        <label>
            Nome do Pet:
            <input type="text" name="nome_do_Pet" required="Alex, Thor">
        </label>

        <label>
            Idade do Pet:
            <input type="number" name="idade_do_Pet" required="12">
        </label>

        <label>
            Tipo do Pet:
            <select name="tipo_do_Pet" required>
                <option value="">Selecione...</option>
                <option value="Cachorro">Cachorro</option>
                <option value="Gato">Gato</option>
                <option value="Outro">Outro</option>
            </select>
        </label>

        <label>
            Dia da Consulta:
            <input type="date" name="dia_de_consulta" required min="<?= $data_minima ?>">
        </label>

        <label>
            Horário da Consulta:
            <input type="time" name="horario_de_consulta" required >
        </label>

        <button type="submit" style="padding:10px; background:#4CAF50; color:white; border:none; cursor:pointer; border-radius:5px;">
            Salvar Consulta
        </button>
    </form>
    <a href="index.php"><button>Voltar</button></a>
</div>

<?php
include_once("../includes/footer.php");
?>
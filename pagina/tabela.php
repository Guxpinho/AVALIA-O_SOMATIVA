<?php
include_once("../includes/header.php");

$arquivo = "pets.json";
$pets = [];

if (file_exists($arquivo)) {
    // É crucial ter certeza de que o dia de consulta está formatado de forma consistente
    // Por exemplo: "DD/MM/AAAA"
    $pets = json_decode(file_get_contents($arquivo), true);
}

// 1. Definição dos parâmetros da Agenda
$horarios_possiveis = [
    "08:00", "09:00", "10:00", "11:00",
    "13:00", "14:00", "15:00", "16:00", "17:00"
];

// 2. Geração dos próximos 7 dias do mês
$dias_do_mes = [];
$hoje = new DateTime(); // Começa com a data atual

// Gera os próximos 7 dias (hoje + 6 dias futuros)
for ($i = 0; $i < 7; $i++) {
    $data_atual = (clone $hoje)->modify("+$i day");
    // Formato da chave: "DD/MM" (para o cabeçalho da tabela)
    $chave_data = $data_atual->format("d/m"); 
    // Formato de comparação: "DD/MM/AAAA" (assumindo que é o formato no pets.json)
    $formato_comparacao = $data_atual->format("d/m/Y"); 
    
    // Armazena a chave e a data completa para uso posterior
    $dias_do_mes[$chave_data] = $formato_comparacao; 
}


// 3. Inicialização da matriz de disponibilidade
$disponibilidade_diaria = [];
foreach ($dias_do_mes as $chave_data => $data_completa) {
    foreach ($horarios_possiveis as $horario) {
        // Inicializa todos como 'Livre'
        $disponibilidade_diaria[$data_completa][$horario] = 'Livre';
    }
}

// 4. Preenchimento dos horários ocupados
if (is_array($pets)) {
    foreach ($pets as $pet) {
        $dia_consulta = $pet["dia_de_consulta"] ?? null; // Espera-se "DD/MM/AAAA"
        $horario = $pet["horario_de_consulta"] ?? null;
        
        // Verifica se a data da consulta está dentro do nosso intervalo de 7 dias
        // e se o dia/horário existem na nossa matriz de horários
        if ($dia_consulta && $horario && 
            isset($disponibilidade_diaria[$dia_consulta][$horario])) {
            
            // Marca como 'Ocupado'
            $disponibilidade_diaria[$dia_consulta][$horario] = 'Ocupado';
        }
    }
}

?>

<div>
    <link rel="stylesheet" href="tabela.css">
    <link rel="stylesheet" href="../includes/header.css">
    <h2>Consultas Marcadas</h2>

    <?php if (!empty($pets) && is_array($pets)): ?>
        <table>
            <tr style="background:#eee;">
                <th>Nome</th>
                <th>Idade</th>
                <th>Tipo</th>
                <th>Dia</th>
                <th>Horário</th>
            </tr>
            <?php foreach ($pets as $pet): ?>
                <tr>
                    <td><?= htmlspecialchars($pet["nome_do_Pet"] ?? '') ?></td>
                    <td><?= htmlspecialchars($pet["idade_do_Pet"] ?? '') ?></td>
                    <td><?= htmlspecialchars($pet["tipo_do_Pet"] ?? '') ?></td>
                    <td><?= htmlspecialchars($pet["dia_de_consulta"] ?? '') ?></td>
                    <td><?= htmlspecialchars($pet["horario_de_consulta"] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Nenhuma consulta cadastrada ainda.</p>
    <?php endif; ?>
</div>

<div style="margin-top: 30px;">
    <h3>Tabela de Horários Disponíveis - Próximos 7 Dias</h3>
    <p>Verifique o status de cada horário: <span style="color: green; font-weight: bold;">Livre</span> ou <span style="color: red; font-weight: bold;">Ocupado</span>.</p>
    
    <table border="1" style="border-collapse: collapse; width: 100%; text-align: center;">
        <thead>
            <tr style="background-color: #f0f0f0;">
                <th>Horário</th>
                <?php foreach ($dias_do_mes as $chave_data => $data_completa): ?>
                    <th><?= $chave_data ?></th> 
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($horarios_possiveis as $horario): ?>
                <tr>
                    <td style="font-weight: bold; background-color: #f9f9f9;"><?= $horario ?></td>
                    
                    <?php foreach ($dias_do_mes as $chave_data => $data_completa): ?>
                        <?php 
                            // $data_completa é o formato DD/MM/AAAA
                            $status = $disponibilidade_diaria[$data_completa][$horario] ?? 'Livre';
                            $cor = ($status === 'Livre') ? 'green' : 'red';
                        ?>
                        <td style="color: <?= $cor ?>; font-weight: bold;">
                            <?= $status ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="index.php"><button>voltar</button></a>
<?php
include_once("../includes/footer.php");
?>
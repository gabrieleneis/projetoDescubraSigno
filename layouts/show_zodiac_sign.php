<?php include('header.php'); ?>

<?php
$data_nascimento = $_POST['data_nascimento'];
$signos = simplexml_load_file("signos.xml");

// Função para verificar se a data está no intervalo
function isDateInRange($birthDate, $startDate, $endDate) {
    $birth = DateTime::createFromFormat('Y-m-d', $birthDate);
    $start = DateTime::createFromFormat('d/m', $startDate);
    $end = DateTime::createFromFormat('d/m', $endDate);

    // Ajustar o ano para o ano de nascimento
    $start->setDate($birth->format('Y'), $start->format('m'), $start->format('d'));
    $end->setDate($birth->format('Y'), $end->format('m'), $end->format('d'));

    // Tratar o intervalo que cruza o ano, como Capricórnio
    if ($start > $end) {
        // Se início for maior que fim, então cruza para o próximo ano
        $end->modify('+1 year');
        if ($birth >= $start || $birth <= $end->modify('-1 year')) {
            return true;
        }
    } else {
        if ($birth >= $start && $birth <= $end) {
            return true;
        }
    }
    return false;
}

// Encontrar o signo
$signoEncontrado = null;
foreach ($signos->signo as $signo) {
    if (isDateInRange($data_nascimento, $signo->dataInicio, $signo->dataFim)) {
        $signoEncontrado = $signo;
        break;
    }
}
?>

<body>
    <div class="app-shell">
        <div class="page-panel">
            <h1 class="page-title">Seu Signo do Zodíaco</h1>
            <?php if ($signoEncontrado): ?>
                <div class="result-card">
                    <div class="result-card-body">
                        <div class="result-sign-title"><?php echo $signoEncontrado->signoNome; ?></div>
                        <p class="result-description"><?php echo $signoEncontrado->descricao; ?></p>
                        <p class="result-period">Período: <?php echo $signoEncontrado->dataInicio; ?> - <?php echo $signoEncontrado->dataFim; ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning" role="alert">
                    Data de nascimento inválida ou signo não encontrado.
                </div>
            <?php endif; ?>
            <div class="mt-4 text-center">
                <a href="index.php" class="btn btn-secondary">Voltar</a>
            </div>
        </div>
    </div>
</body>
</html>

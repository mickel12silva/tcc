<?php
// Configurações e Dados "Reais"
$marcas_validas = ['Toyota', 'Volkswagen', 'Ford', 'Fiat', 'Chevrolet', 'Honda', 'Hyundai', 'Ferrari', 'Porsche', 'Lamborghini', 'Nissan', 'Renault', 'Peogeot', 'Mercedes Benz'];
$cores_validas = ['Preto', 'Branco', 'Cinza', 'Prata', 'Azul', 'Vermelho'];
$ano_atual = 2026;

$mensagem = "";
$tipo_alerta = "danger";

if (isset($_POST['registrar'])) {
    $modelo    = $_POST['modelo'];
    $cor       = $_POST['cor'];
    $placa     = strtoupper(trim($_POST['placa']));
    $ano       = intval($_POST['ano']);
    $motorista = htmlspecialchars(trim($_POST['motorista']));

    // Regex para Placa (Mercosul ou Antiga)
    $padrao_placa = "/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$|^[A-Z]{3}-[0-9]{4}$/";

    // Validações
    if (empty($motorista) || strlen($motorista) < 3) {
        $mensagem = "Erro: O nome do motorista deve ter pelo menos 3 caracteres.";
    } elseif (!in_array($modelo, $marcas_validas)) {
        $mensagem = "Erro: Marca/Modelo inválido.";
    } elseif (!in_array($cor, $cores_validas)) {
        $mensagem = "Erro: Cor não permitida.";
    } elseif ($ano < 1900 || $ano > $ano_atual + 1) {
        $mensagem = "Erro: O ano $ano é inválido para registro.";
    } elseif (!preg_match($padrao_placa, $placa)) {
        $mensagem = "Erro: Formato de placa inválido.";
    } else {
        $mensagem = "✅ Sucesso! Veículo registrado para o condutor <strong>$motorista</strong>.";
        $tipo_alerta = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestão de Frota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-4">
        <div class="col-md-7 mx-auto">

            <?php if ($mensagem): ?>
                <div class="alert alert-<?= $tipo_alerta ?> alert-dismissible fade show shadow-sm">
                    <?= $mensagem ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white p-3">
                    <h5 class="mb-0">📋 Novo Registro de Veículo</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Nome do Motorista</label>
                                <input type="text" name="motorista" class="form-control" placeholder="Nome Completo" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Marca/Modelo</label>
                                <select name="modelo" class="form-select" required>
                                    <option value="">Selecione...</option>
                                    <?php foreach ($marcas_validas as $m) echo "<option value='$m'>$m</option>"; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Cor</label>
                                <select name="cor" class="form-select" required>
                                    <option value="">Selecione...</option>
                                    <?php foreach ($cores_validas as $c) echo "<option value='$c'>$c</option>"; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ano de Fabricação</label>
                                <input type="number" name="ano" class="form-control" placeholder="Ex: 2024" min="1900" max="2027" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Placa</label>
                                <input type="text" name="placa" class="form-control" placeholder="AAA0A00" required>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" name="registrar" class="btn btn-primary btn-lg w-100">Finalizar Registro</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
// Usuários e perfis (Arthur): o admin promove alguém a Organizador ou Admin.
// Envia para usuarios/processar_usuario.php (acao=perfil).
require __DIR__ . '/../includes/iniciar.php';
exigir_perfil('ADMIN');

$ordem = $_GET['ordem'] ?? 'nome';
$usuarios = listar_usuarios($ordem);
$perfis = ['DOADOR' => 'Doador', 'ORGANIZADOR' => 'Organizador', 'ADMIN' => 'Administrador'];

$titulo_pagina = 'Usuários e perfis';
require __DIR__ . '/../includes/header.php';
?>

<div class="pagina-cabecalho">
    <p class="rotulo">Administração</p>
    <h1>Usuários e perfis</h1>
    <p class="texto-suave">Toda conta nova nasce como Doador. A mudança de perfil vale na hora.</p>
    <div class="acoes mt-3">
        <?= botao_link('Voltar', 'index.php', 'outline-primary') ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table tabela-doatec">
                <thead>
                    <tr>
                        <th><?= link_ordenar('Nome', 'nome', $ordem) ?></th>
                        <th><?= link_ordenar('E-mail', 'email', $ordem) ?></th>
                        <th><?= link_ordenar('Perfil', 'perfil', $ordem) ?></th>
                        <th><?= link_ordenar('Cadastro', 'cadastro', $ordem) ?></th>
                        <th>Mudar perfil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><strong><?= e($u['nome_usuario']) ?></strong></td>
                            <td><?= e($u['email_usuario']) ?></td>
                            <td><?= e($perfis[$u['perfil_usuario']]) ?></td>
                            <td><?= date('d/m/Y', strtotime($u['dt_cadastro'])) ?></td>
                            <td>
                                <?php if ($u['id_usuario'] === usuario_id()): ?>
                                    <span class="texto-suave">Você</span>
                                <?php else: ?>
                                    <form class="d-flex gap-2" action="<?= e(BASE_URL) ?>/usuarios/processar_usuario.php" method="post">
                                        <input type="hidden" name="acao" value="perfil">
                                        <input type="hidden" name="id_usuario" value="<?= (int) $u['id_usuario'] ?>">
                                        <select class="form-select form-select-sm" name="perfil" aria-label="Novo perfil">
                                            <?php foreach ($perfis as $valor => $nome): ?>
                                                <option value="<?= e($valor) ?>" <?= $valor === $u['perfil_usuario'] ? 'selected' : '' ?>><?= e($nome) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-sm btn-primary" type="submit">Salvar</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<?php
// R9 — Fila de revisão demonstrativa. A autenticação será conectada ao módulo R1.
$envios = [
    [
        'id' => 1,
        'titulo' => 'Dobrar roupas',
        'filho' => 'Lucas Silva',
        'comodo' => 'Quarto',
        'prazo' => 'Hoje, 18:00',
        'status' => 'Pendente',
        'icone' => '▤',
        'descricao' => 'Dobre as roupas limpas e guarde cada peça na gaveta correspondente.',
        'passos' => ['Separe as roupas por tipo', 'Dobre camisetas e calças', 'Guarde as peças nas gavetas'],
    ],
    [
        'id' => 2,
        'titulo' => 'Varrer a cozinha',
        'filho' => 'Lucas Silva',
        'comodo' => 'Cozinha',
        'prazo' => 'Hoje, 19:00',
        'status' => 'Pendente',
        'icone' => '✳',
        'descricao' => 'Varra o chão da cozinha e recolha a sujeira com a pá.',
        'passos' => ['Afaste as cadeiras', 'Varra os cantos e embaixo da mesa', 'Recolha a sujeira'],
    ],
    [
        'id' => 3,
        'titulo' => 'Arrumar a cama',
        'filho' => 'Lucas Silva',
        'comodo' => 'Quarto',
        'prazo' => 'Amanhã, 08:00',
        'status' => 'Concluída',
        'icone' => '⌂',
        'descricao' => 'Organize os travesseiros e estique a colcha.',
        'passos' => ['Estique o lençol', 'Organize os travesseiros', 'Dobre a colcha'],
    ],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <!-- Metadados e estilos da área administrativa -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8fc">
    <title>Revisar tarefas · Casa em Ordem</title>
    <link rel="stylesheet" href="assets/css/filho.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/font-fallbacks.css">
</head>
<body>
    <div class="app-shell">
        <!-- Cabeçalho da área administrativa -->
        <header class="topbar">
            <a class="brand" href="index.php">
                <span class="brand-mark">⌂</span>
                <span>Casa em Ordem</span>
            </a>
            <div class="top-actions">
                <span class="welcome">Área do administrador</span>
                <button class="avatar" aria-label="Perfil do administrador">M</button>
            </div>
        </header>

        <main class="layout">
            <!-- Navegação e identificação do administrador -->
            <aside class="sidebar">
                <div class="profile-mini">
                    <span class="avatar large">M</span>
                    <div><b>Marina Silva</b><small>Administradora</small></div>
                </div>
                <nav>
                    <a class="nav-link" href="index.php"><span>▦</span>Ver como filho</a>
                    <a class="nav-link active" href="admin.php"><span>✓</span>Revisar tarefas</a>
                </nav>
                <div class="sidebar-note">Confira a foto antes de aprovar. Se rejeitar, explique o que precisa ser ajustado.</div>
            </aside>

            <!-- Resumo da fila e filtros por resultado da revisão -->
            <section class="main-content">
                <div class="page-heading">
                    <div>
                        <p class="kicker">ACOMPANHAMENTO</p>
                        <h1>Revisar tarefas</h1>
                        <p class="subtitle">Veja as comprovações enviadas pela família.</p>
                    </div>
                    <span class="date-pill">3 aguardando</span>
                </div>

                <section class="progress-card">
                    <div class="progress-copy">
                        <span class="progress-icon">✓</span>
                        <div>
                            <b>Comprovações pendentes</b>
                            <p>As decisões atualizam o status da tarefa.</p>
                        </div>
                    </div>
                    <span class="progress-percent">3</span>
                    <div class="progress-track"><i style="width:34%"></i></div>
                </section>

                <div class="review-filters">
                    <button class="filter active" data-review-filter="Aguardando aprovação">Aguardando <span>0</span></button>
                    <button class="filter" data-review-filter="Concluída">Aprovadas</button>
                    <button class="filter" data-review-filter="Rejeitada">Rejeitadas</button>
                </div>

                <!-- Lista de envios e painel de detalhes selecionado pelo JavaScript -->
                <div class="review-layout">
                    <div class="review-list" id="review-list"></div>
                    <article class="review-detail" id="review-detail">
                        <div class="detail-placeholder">
                            <span>▣</span>
                            <b>Selecione uma tarefa</b>
                            <small>A foto e as informações aparecerão aqui.</small>
                        </div>
                    </article>
                </div>
            </section>
        </main>
    </div>

    <!-- Navegação compacta em telas menores -->
    <nav class="mobile-nav">
        <a href="index.php"><span>▦</span>Filho</a>
        <a class="active" href="admin.php"><span>✓</span>Revisões</a>
    </nav>

    <!-- Formulário para registrar o motivo da rejeição -->
    <dialog class="reject-dialog" id="reject-dialog">
        <form method="dialog">
            <button class="close" aria-label="Fechar">×</button>
            <div class="dialog-kicker">DEVOLVER PARA AJUSTE</div>
            <h2>Por que está rejeitando?</h2>
            <p class="dialog-copy">O filho verá essa orientação e poderá enviar outra foto.</p>
            <label class="field-label" for="reject-reason">Motivo</label>
            <textarea id="reject-reason" rows="4" placeholder="Ex.: ainda há roupas fora da gaveta" required></textarea>
            <button class="button primary confirm-reject" value="reject">Rejeitar tarefa</button>
        </form>
    </dialog>

    <!-- Notificações, dados iniciais e scripts da revisão -->
    <div class="toast-region" aria-live="polite"></div>
    <script>window.casaTarefas = <?= json_encode($envios, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
    <script src="assets/js/task-store.js" defer></script>
    <script src="assets/js/admin.js" defer></script>
</body>
</html>

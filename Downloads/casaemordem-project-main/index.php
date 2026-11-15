<?php
// R10 — Área demonstrativa do filho. Os dados serão integrados ao backend depois.
$tarefas = [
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
    <!-- Metadados e estilos da tela do filho -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8fc">
    <title>Minhas tarefas · Casa em Ordem</title>
    <link rel="stylesheet" href="assets/css/filho.css">
    <link rel="stylesheet" href="assets/css/font-fallbacks.css">
</head>
<body>
    <div class="app-shell">
        <!-- Cabeçalho e atalho de prévia do administrador -->
        <header class="topbar">
            <a class="brand" href="index.php" aria-label="Casa em Ordem, início">
                <span class="brand-mark">⌂</span>
                <span>Casa em Ordem</span>
            </a>
            <div class="top-actions">
                <a href="admin.php" style="font-size:11px;color:#526bb4;text-decoration:none;background:#e9edfb;padding:8px 11px;border-radius:18px;font-weight:700">Prévia administrador</a>
                <span class="welcome">Olá, Lucas 👋</span>
                <button class="avatar" aria-label="Perfil de Lucas">L</button>
            </div>
        </header>

        <main class="layout">
            <!-- Navegação e identificação do perfil filho -->
            <aside class="sidebar">
                <div class="profile-mini">
                    <span class="avatar large">L</span>
                    <div><b>Lucas Silva</b><small>Perfil filho</small></div>
                </div>
                <nav>
                    <a class="nav-link active" href="#tarefas"><span>▦</span>Minhas tarefas</a>
                    <a class="nav-link" href="#progresso"><span>◷</span>Meu progresso</a>
                    <a class="nav-link" href="#perfil"><span>◉</span>Meu perfil</a>
                </nav>
                <div class="sidebar-note">Um passo de cada vez. Você consegue! ✨</div>
            </aside>

            <!-- Resumo do progresso e listagem de tarefas -->
            <section class="main-content" id="tarefas">
                <div class="page-heading">
                    <div>
                        <p class="kicker">SUA ROTINA</p>
                        <h1>Minhas tarefas</h1>
                        <p class="subtitle">Veja o que precisa ser feito e acompanhe seu progresso.</p>
                    </div>
                    <span class="date-pill">Sábado, 14 de novembro</span>
                </div>

                <section class="progress-card" id="progresso">
                    <div class="progress-copy">
                        <span class="progress-icon">✦</span>
                        <div>
                            <b>Você está indo muito bem!</b>
                            <p><span class="completed-count">1</span> de <span class="total-count">3</span> tarefas concluídas hoje</p>
                        </div>
                    </div>
                    <span class="progress-percent">33%</span>
                    <div class="progress-track"><i style="width:33%"></i></div>
                </section>

                <div class="section-heading">
                    <div><h2>Tarefas da família</h2><p>Estas são as tarefas atribuídas a você.</p></div>
                    <span class="task-total">3 tarefas</span>
                </div>

                <!-- Filtros por estado -->
                <div class="filters" role="tablist" aria-label="Filtrar tarefas">
                    <button class="filter active" data-filter="Todas">Todas <span>3</span></button>
                    <button class="filter" data-filter="Pendente">Pendentes <span>2</span></button>
                    <button class="filter" data-filter="Aguardando aprovação">Aguardando <span>0</span></button>
                    <button class="filter" data-filter="Concluída">Concluídas <span>1</span></button>
                    <button class="filter" data-filter="Rejeitada">Rejeitadas <span>0</span></button>
                </div>

                <!-- Cartões renderizados a partir dos dados PHP -->
                <div class="task-list">
                    <?php foreach ($tarefas as $tarefa): ?>
                        <article
                            class="task-card"
                            data-status="<?= htmlspecialchars($tarefa['status']) ?>"
                            data-task="<?= (int) $tarefa['id'] ?>"
                            tabindex="0"
                            role="button"
                            aria-label="Abrir tarefa <?= htmlspecialchars($tarefa['titulo']) ?>"
                        >
                            <span class="task-icon" aria-hidden="true"><?= htmlspecialchars($tarefa['icone']) ?></span>
                            <div class="task-main">
                                <div class="task-title-row">
                                    <h3><?= htmlspecialchars($tarefa['titulo']) ?></h3>
                                    <span class="status <?= $tarefa['status'] === 'Concluída' ? 'done' : ($tarefa['status'] === 'Aguardando aprovação' ? 'waiting' : 'pending') ?>">
                                        <?= htmlspecialchars($tarefa['status']) ?>
                                    </span>
                                </div>
                                <div class="task-meta">
                                    <span>⌂ <?= htmlspecialchars($tarefa['comodo']) ?></span>
                                    <span>◷ <?= htmlspecialchars($tarefa['prazo']) ?></span>
                                </div>
                                <div class="task-bottom">
                                    <span><?= $tarefa['status'] === 'Aguardando aprovação' ? 'Foto enviada · aguardando revisão' : ($tarefa['status'] === 'Concluída' ? 'Finalizada com sucesso' : 'Toque para ver as instruções') ?></span>
                                    <b>Ver detalhes <span>›</span></b>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="empty-state" hidden>Nenhuma tarefa neste filtro.</div>
            </section>
        </main>
    </div>

    <!-- Diálogos de detalhes da tarefa e envio da foto -->
    <dialog class="task-dialog" id="task-dialog">
        <button class="close" aria-label="Fechar">×</button>
        <div id="task-detail"></div>
    </dialog>
    <dialog class="photo-dialog" id="photo-dialog">
        <button class="close" aria-label="Fechar">×</button>
        <div class="dialog-kicker">COMPROVAÇÃO</div>
        <h2>Enviar foto</h2>
        <p class="dialog-copy">Mostre como ficou depois de realizar a tarefa.</p>
        <label class="upload-box" for="photo-input">
            <span class="upload-symbol">＋</span>
            <b>Escolha uma foto</b>
            <small>ou tire uma foto agora</small>
            <input id="photo-input" type="file" accept="image/*" capture="environment">
        </label>
        <button class="button secondary demo-photo" type="button" hidden>Usar foto de demonstração</button>
        <img class="photo-preview" alt="Prévia da foto selecionada" hidden>
        <button class="button primary send-photo" disabled>Enviar para aprovação</button>
        <p class="privacy-note">Demonstração local: a foto fica neste navegador até conectarmos o armazenamento do servidor.</p>
    </dialog>

    <!-- Navegação compacta em telas menores -->
    <nav class="mobile-nav" aria-label="Navegação">
        <a class="active" href="#tarefas"><span>▦</span>Tarefas</a>
        <a href="#progresso"><span>◷</span>Progresso</a>
        <a href="#perfil"><span>◉</span>Perfil</a>
    </nav>

    <!-- Dados iniciais e scripts da interface -->
    <script>window.casaTarefas = <?= json_encode($tarefas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;</script>
    <script src="assets/js/task-store.js" defer></script>
    <script src="assets/js/filho.js" defer></script>
</body>
</html>

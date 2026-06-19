<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-sidebar: #0f172a;
            --bg-sidebar-hover: #1e293b;
            --bg-body: #0a2947ff;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
        }

        .sidebar {
            width: 280px;
            background-color: var(--bg-sidebar);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.08);
        }

        .sidebar-header {
            padding: 32px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-menu {
            list-style: none;
            padding: 24px 16px;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #94a3b8;
            text-decoration: none;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.25s ease;
        }

        .sidebar-item a:hover, .sidebar-item.active a {
            background-color: var(--bg-sidebar-hover);
            color: #fff;
        }
        
        .sidebar-item.active a {
            background-color: rgba(79, 70, 229, 0.15);
            color: #818cf8;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 13px;
            color: #64748b;
            text-align: center;
            font-weight: 500;
        }

        .main-content {
            flex-grow: 1;
            padding: 48px;
        }

        .page-header {
            margin-bottom: 36px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 24px;
        }

        .welcome-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.02), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            padding: 40px;
        }

        .btn-logout {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
        }

        @media (max-width: 992px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; min-height: auto; }
            .main-content { padding: 24px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary d-inline-flex">
                <i class="bi bi-grid-1x2-fill fs-4 text-indigo" style="color: #818cf8;"></i>
            </div>
            <div>
                <h6 class="m-0 fw-700 text-white tracking-wide text-uppercase" style="letter-spacing: 1px;">SGE Estoque</h6>
                <small class="text-muted" style="font-size: 11px;">Dashboard Admin</small>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-item active">
                <a href="painel.php">
                    <i class="bi bi-house-door fs-5"></i> Início
                </a>
            </li>
            <li class="sidebar-item">
                <a href="cadastrar_produto.html">
                    <i class="bi bi-plus-circle fs-5 text-success"></i> Cadastrar Produto
                </a>
            </li>
            <li class="sidebar-item">
                <a href="lista.php">
                    <i class="bi bi-folder2-open fs-5 text-info"></i> Listar Produtos
                </a>
            </li>
            <li class="sidebar-item">
                <a href="lista.php">
                    <i class="bi bi-pencil-square fs-5 text-warning"></i> Atualizar Registro
                </a>
            </li>
            <li class="sidebar-item">
                <a href="lista.php">
                    <i class="bi bi-trash3 fs-5 text-danger"></i> Excluir Registro
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <span>ADS • Faculdade Senac</span>
        </div>
    </aside>

    <main class="main-content">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-700 text-slate-900 m-0" style="color: #0f172a; font-weight: 700;">Visão Geral</h2>
                <p class="text-muted m-0 mt-1" style="font-size: 14px;">Bem-vindo ao centro de controle operacional.</p>
            </div>
            <div>
                <a href="logout.php" class="btn btn-outline-danger btn-logout d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-right"></i> Sair do Sistema
                </a>
            </div>
        </div>

        <div class="card welcome-card">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-600 mb-3" style="font-size: 13px;">Sessão Ativa</span>
                    <h3 class="fw-700 text-dark" style="font-weight: 700; font-size: 28px;">
                        Olá, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! 👋
                    </h3>
                    <p class="text-secondary m-0 mt-2 fs-6 lh-base" style="color: #475569; max-width: 600px;">
                        Seu login foi validado com sucesso. Utilize o menu lateral esquerdo para gerenciar o inventário, emitir relatórios ou cadastrar novos itens.
                    </p>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <div class="p-4 bg-light rounded-circle d-inline-flex" style="background: #f1f5f9 !important;">
                        <i class="bi bi-shield-check text-success" style="font-size: 4.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
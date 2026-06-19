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

    <style>
        :root {
            --bg-sidebar: #1e293b;
            --bg-sidebar-hover: #334155;
            --bg-body: #f8fafc;
            --text-muted: #64748b;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-body);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            display: flex;
        }

        /* Barra Lateral */
        .sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu {
            list-style: none;
            padding: 12px;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 4px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-item a:hover {
            background-color: var(--bg-sidebar-hover);
            color: #ffffff;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 13px;
            color: #94a3b8;
            text-align: center;
        }

        /* Conteúdo Principal */
        .main-content {
            flex-grow: 1;
            padding: 40px;
        }

        .welcome-card {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        /* Responsividade para telas menores */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                min-height: auto;
            }
            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <h5 class="m-0 fw-bold text-uppercase tracking-wider text-info">
                <i class="bi bi-speedometer2 me-2"></i>Minha Lista de Compras
            </h5>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="cadastrar_produto.html">
                    <i class="bi bi-plus-circle text-success"></i> Adicionar à Lista
                </a>
            </li>
            <li class="sidebar-item">
                <a href="lista.php">
                    <i class="bi bi-list-ul text-primary"></i> Ver Lista
                </a>
            </li>
            <li class="sidebar-item">
                <a href="lista.php">
                    <i class="bi bi-pencil-square text-warning"></i> Atualizar Produto
                </a>
            </li>
            <li class="sidebar-item">
                <a href="lista.php">
                    <i class="bi bi-trash text-danger"></i> Excluir Produto
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <span>ADS - Faculdade Senac</span>
        </div>
    </aside>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <div>
                <h2 class="fw-bold text-dark m-0">Painel Geral</h2>
                <small class="text-muted">Gerenciamento da lista de compras</small>
            </div>
            
            <div>
                <a href="logout.php" class="btn btn-outline-danger d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-right"></i> Sair do Sistema
                </a>
            </div>
        </div>

        <div class="card welcome-card p-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="text-primary fw-semibold">
                        Olá, <?php echo htmlspecialchars($_SESSION['usuario']); ?>! 👋
                    </h3>
                    <p class="text-secondary m-0 mt-2 fs-5">
                        Você foi autenticado com sucesso. Use o menu lateral para navegar pelas funções do sistema.
                    </p>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="bi bi-shield-check text-success" style="font-size: 5rem;"></i>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
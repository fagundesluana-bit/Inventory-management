<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Core/Csrf.php';
require_once __DIR__ . '/../app/Models/Inventario.php';
require_once __DIR__ . '/../app/Controllers/InventarioController.php';

try {
    $model = new Inventario(Database::connect());

    // Sessão antiga apontando para um administrador que não existe mais no banco:
    // encerra a sessão para evitar violação da chave estrangeira fk_mov_admin.
    if (Auth::check() && !$model->adminIdExists((int) Auth::id())) {
        Auth::logout();
        redirect('index.php?action=login');
    }

    $controller = new InventarioController($model);
    $action = (string) ($_GET['action'] ?? 'dashboard');

    switch ($action) {
        case 'login': $controller->login(); break;
        case 'logout': $controller->logout(); break;
        case 'dashboard': $controller->dashboard(); break;
        case 'produtos': $controller->products(); break;
        case 'produto-novo': $controller->create(); break;
        case 'produto-editar': $controller->edit(); break;
        case 'produto-excluir': $controller->delete(); break;
        case 'estoque': $controller->stock(); break;
        case 'movimentacoes': $controller->movements(); break;
        default:
            http_response_code(404);
            echo 'Página não encontrada.';
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Erro ao acessar o banco de dados. Confira config/database.php e importe database/schema.sql.';
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Ocorreu um erro inesperado. Consulte o log de erros do PHP/Apache.';
}

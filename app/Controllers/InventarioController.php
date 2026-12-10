<?php
declare(strict_types=1);

final class InventarioController
{
    public function __construct(private Inventario $model) {}

    public function login(): void
    {
        if (Auth::check()) redirect();
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $senha = (string) ($_POST['senha'] ?? '');
            $admin = $email ? $this->model->authenticate($email) : null;
            if ($admin && password_verify($senha, $admin['senha'])) {
                Auth::login($admin);
                redirect();
            }
            $erro = 'E-mail ou senha inválidos.';
        }
        require __DIR__ . '/../Views/login.php';
    }

    public function dashboard(): void
    {
        Auth::requireLogin();
        $stats = $this->model->dashboardStats();
        $movimentacoes = $this->model->recentMovements();
        require __DIR__ . '/../Views/dashboard.php';
    }

    public function products(): void
    {
        Auth::requireLogin();
        $term = trim((string) ($_GET['q'] ?? ''));
        $category = (string) ($_GET['categoria'] ?? '');
        $stock = (string) ($_GET['estoque'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 8;
        $total = $this->model->countProducts($term, $category, $stock);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $produtos = $this->model->paginateProducts($term, $category, $stock, $perPage, ($page - 1) * $perPage);
        $categorias = $this->model->categories();
        require __DIR__ . '/../Views/produtos/index.php';
    }

    public function create(): void
    {
        Auth::requireLogin();
        $erros = [];
        $data = $this->emptyData();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $data = $this->readData();
            $erros = $this->validate($data);
            if ($this->model->skuExists($data['sku'])) $erros[] = 'Este SKU já está cadastrado.';
            if (!$erros) {
                $id = $this->model->createProduct($data, (int) Auth::id());
                flash('success', "Produto cadastrado com sucesso (#{$id}).");
                redirect('index.php?action=produtos');
            }
        }
        $categorias = $this->model->categories();
        $titulo = 'Novo produto';
        require __DIR__ . '/../Views/produtos/form.php';
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $produto = $this->model->findProduct($id);
        if (!$produto) {
            flash('error', 'Produto não encontrado.');
            redirect('index.php?action=produtos');
        }
        $erros = [];
        $data = $produto;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $data = $this->readData();
            $erros = $this->validate($data);
            if ($this->model->skuExists($data['sku'], $id)) $erros[] = 'Este SKU já pertence a outro produto.';
            if (!$erros) {
                $this->model->updateProduct($id, $data);
                flash('success', 'Produto atualizado com sucesso.');
                redirect('index.php?action=produtos');
            }
        }
        $categorias = $this->model->categories();
        $titulo = 'Editar produto';
        require __DIR__ . '/../Views/produtos/form.php';
    }

    public function delete(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?action=produtos');
        Csrf::validate();
        $id = (int) ($_POST['id'] ?? 0);
        $produto = $this->model->findProduct($id);
        if ($produto) {
            $this->model->deleteProduct($id);
            flash('success', 'Produto excluído. O histórico associado também foi removido.');
        }
        redirect('index.php?action=produtos');
    }

    public function stock(): void
    {
        Auth::requireLogin();
        $id = (int) ($_GET['id'] ?? 0);
        $produto = $this->model->findProduct($id);
        if (!$produto) {
            flash('error', 'Produto não encontrado.');
            redirect('index.php?action=produtos');
        }
        $erro = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validate();
            $tipo = (string) ($_POST['tipo'] ?? '');
            $quantidade = filter_var($_POST['quantidade'] ?? null, FILTER_VALIDATE_INT);
            $observacao = trim((string) ($_POST['observacao'] ?? ''));
            if (!in_array($tipo, ['entrada', 'saida'], true) || !$quantidade || $quantidade < 1) {
                $erro = 'Selecione o tipo e informe uma quantidade maior que zero.';
            } else {
                try {
                    $this->model->moveStock($id, (int) Auth::id(), $tipo, $quantidade, $observacao);
                    flash('success', 'Movimentação registrada e saldo atualizado.');
                    redirect('index.php?action=produtos');
                } catch (DomainException|InvalidArgumentException|RuntimeException $e) {
                    $erro = $e->getMessage();
                }
            }
        }
        require __DIR__ . '/../Views/produtos/stock.php';
    }

    public function movements(): void
    {
        Auth::requireLogin();
        $movimentacoes = $this->model->movements();
        require __DIR__ . '/../Views/movimentacoes/index.php';
    }

    public function logout(): void
    {
        Auth::requireLogin();
        Auth::logout();
        redirect('index.php?action=login');
    }

    private function emptyData(): array
    {
        return [
            'nome' => '', 'sku' => '', 'descricao' => '', 'categoria_id' => '',
            'quantidade' => '0', 'estoque_minimo' => '0', 'preco_custo' => '0.00', 'preco_venda' => '0.00',
        ];
    }

    private function readData(): array
    {
        $category = filter_var($_POST['categoria_id'] ?? '', FILTER_VALIDATE_INT);
        return [
            'nome' => trim((string) ($_POST['nome'] ?? '')),
            'sku' => strtoupper(trim((string) ($_POST['sku'] ?? ''))),
            'descricao' => trim((string) ($_POST['descricao'] ?? '')),
            'categoria_id' => ($category && $category > 0) ? $category : null,
            'quantidade' => filter_var($_POST['quantidade'] ?? '0', FILTER_VALIDATE_INT),
            'estoque_minimo' => filter_var($_POST['estoque_minimo'] ?? '0', FILTER_VALIDATE_INT),
            'preco_custo' => str_replace(',', '.', trim((string) ($_POST['preco_custo'] ?? ''))),
            'preco_venda' => str_replace(',', '.', trim((string) ($_POST['preco_venda'] ?? ''))),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if ($data['nome'] === '' || mb_strlen($data['nome']) < 2) $errors[] = 'Informe um nome com pelo menos 2 caracteres.';
        if ($data['sku'] === '' || !preg_match('/^[A-Z0-9._-]{2,60}$/', $data['sku'])) $errors[] = 'O SKU deve ter de 2 a 60 caracteres: letras, números, ponto, hífen ou underline.';
        if ($data['quantidade'] === false || $data['quantidade'] === null || $data['quantidade'] < 0) $errors[] = 'A quantidade inicial deve ser um número inteiro igual ou maior que zero.';
        if ($data['estoque_minimo'] === false || $data['estoque_minimo'] === null || $data['estoque_minimo'] < 0) $errors[] = 'O estoque mínimo deve ser um inteiro igual ou maior que zero.';
        foreach (['preco_custo', 'preco_venda'] as $field) {
            if (!is_numeric($data[$field]) || (float) $data[$field] < 0 || !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $data[$field])) {
                $errors[] = 'Informe valores monetários válidos, não negativos e com até duas casas decimais.';
                break;
            }
        }
        if (!$this->model->categoryExists($data['categoria_id'])) $errors[] = 'Selecione uma categoria válida.';
        return $errors;
    }
}

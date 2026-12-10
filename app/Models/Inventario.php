<?php
declare(strict_types=1);

final class Inventario
{
    public function __construct(private PDO $db) {}

    public function adminExists(): bool
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM administradores')->fetchColumn() > 0;
    }

    public function createFirstAdmin(string $nome, string $email, string $senha): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO administradores (nome, email, senha) VALUES (:nome, :email, :senha)'
        );
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
        ]);
    }

    public function adminIdExists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM administradores WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public function authenticate(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nome, email, senha FROM administradores WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function categories(): array
    {
        return $this->db->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
    }

    public function categoryExists(?int $id): bool
    {
        if ($id === null) return true;
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM categorias WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function skuExists(string $sku, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM produtos WHERE sku = :sku';
        $params = ['sku' => $sku];
        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    private function filterSql(string $term, string $category, string $stock): array
    {
        $where = [];
        $params = [];
        if ($term !== '') {
            $where[] = '(p.nome LIKE :nome_termo OR p.sku LIKE :sku_termo)';
            $params['nome_termo'] = '%' . $term . '%';
            $params['sku_termo'] = '%' . $term . '%';
        }
        if ($category !== '' && ctype_digit($category)) {
            $where[] = 'p.categoria_id = :categoria';
            $params['categoria'] = (int) $category;
        }
        if ($stock === 'baixo') {
            $where[] = 'p.quantidade <= p.estoque_minimo';
        } elseif ($stock === 'disponivel') {
            $where[] = 'p.quantidade > p.estoque_minimo';
        } elseif ($stock === 'zerado') {
            $where[] = 'p.quantidade = 0';
        }
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public function countProducts(string $term = '', string $category = '', string $stock = ''): int
    {
        [$where, $params] = $this->filterSql($term, $category, $stock);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM produtos p {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function paginateProducts(string $term, string $category, string $stock, int $limit, int $offset): array
    {
        [$where, $params] = $this->filterSql($term, $category, $stock);
        $sql = "SELECT p.*, c.nome AS categoria_nome
                FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id
                {$where} ORDER BY p.id DESC LIMIT :limite OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findProduct(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createProduct(array $data, int $adminId): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO produtos (categoria_id, nome, sku, descricao, quantidade, estoque_minimo, preco_custo, preco_venda)
                 VALUES (:categoria_id, :nome, :sku, :descricao, :quantidade, :estoque_minimo, :preco_custo, :preco_venda)'
            );
            $stmt->execute([
                'categoria_id' => $data['categoria_id'],
                'nome' => $data['nome'],
                'sku' => $data['sku'],
                'descricao' => $data['descricao'],
                'quantidade' => $data['quantidade'],
                'estoque_minimo' => $data['estoque_minimo'],
                'preco_custo' => $data['preco_custo'],
                'preco_venda' => $data['preco_venda'],
            ]);
            $id = (int) $this->db->lastInsertId();

            if ($data['quantidade'] > 0) {
                $log = $this->db->prepare(
                    "INSERT INTO movimentacoes_estoque
                     (produto_id, administrador_id, tipo, quantidade, saldo_anterior, saldo_posterior, observacao)
                     VALUES (:produto_id, :admin_id, 'entrada', :quantidade, 0, :posterior, 'Saldo inicial do cadastro')"
                );
                $log->execute([
                    'produto_id' => $id,
                    'admin_id' => $adminId,
                    'quantidade' => $data['quantidade'],
                    'posterior' => $data['quantidade'],
                ]);
            }

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function updateProduct(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE produtos SET categoria_id = :categoria_id, nome = :nome, sku = :sku,
             descricao = :descricao, estoque_minimo = :estoque_minimo,
             preco_custo = :preco_custo, preco_venda = :preco_venda WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'categoria_id' => $data['categoria_id'],
            'nome' => $data['nome'],
            'sku' => $data['sku'],
            'descricao' => $data['descricao'],
            'estoque_minimo' => $data['estoque_minimo'],
            'preco_custo' => $data['preco_custo'],
            'preco_venda' => $data['preco_venda'],
        ]);
    }

    public function deleteProduct(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM produtos WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function moveStock(int $productId, int $adminId, string $type, int $quantity, string $note): void
    {
        if (!in_array($type, ['entrada', 'saida'], true) || $quantity < 1) {
            throw new InvalidArgumentException('Informe uma movimentação e quantidade válidas.');
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT quantidade FROM produtos WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $productId]);
            $current = $stmt->fetchColumn();
            if ($current === false) throw new RuntimeException('Produto não encontrado.');

            $before = (int) $current;
            $after = $type === 'entrada' ? $before + $quantity : $before - $quantity;
            if ($after < 0) throw new DomainException('A saída não pode ser maior que o saldo disponível.');

            $update = $this->db->prepare('UPDATE produtos SET quantidade = :quantidade WHERE id = :id');
            $update->execute(['quantidade' => $after, 'id' => $productId]);

            $log = $this->db->prepare(
                'INSERT INTO movimentacoes_estoque
                 (produto_id, administrador_id, tipo, quantidade, saldo_anterior, saldo_posterior, observacao)
                 VALUES (:produto_id, :admin_id, :tipo, :quantidade, :anterior, :posterior, :observacao)'
            );
            $log->execute([
                'produto_id' => $productId,
                'admin_id' => $adminId,
                'tipo' => $type,
                'quantidade' => $quantity,
                'anterior' => $before,
                'posterior' => $after,
                'observacao' => $note !== '' ? $note : null,
            ]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function dashboardStats(): array
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS total,
             COALESCE(SUM(CASE WHEN quantidade <= estoque_minimo THEN 1 ELSE 0 END),0) AS baixo,
             COALESCE(SUM(CASE WHEN quantidade = 0 THEN 1 ELSE 0 END),0) AS zerado,
             COALESCE(SUM(quantidade * preco_custo),0) AS valor
             FROM produtos"
        )->fetch();
        $row['movimentacoes'] = (int) $this->db->query(
            "SELECT COUNT(*) FROM movimentacoes_estoque WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        )->fetchColumn();
        return $row;
    }

    public function recentMovements(int $limit = 7): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, p.nome AS produto_nome, a.nome AS admin_nome
             FROM movimentacoes_estoque m
             INNER JOIN produtos p ON p.id = m.produto_id
             LEFT JOIN administradores a ON a.id = m.administrador_id
             ORDER BY m.id DESC LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function movements(int $limit = 100): array
    {
        $stmt = $this->db->prepare(
            'SELECT m.*, p.nome AS produto_nome, p.sku, a.nome AS admin_nome
             FROM movimentacoes_estoque m
             INNER JOIN produtos p ON p.id = m.produto_id
             LEFT JOIN administradores a ON a.id = m.administrador_id
             ORDER BY m.id DESC LIMIT :limite'
        );
        $stmt->bindValue(':limite', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

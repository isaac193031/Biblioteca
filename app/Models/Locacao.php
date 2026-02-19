<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Locacao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function paginas(): int
    {
        //Esta função retornara a quantidade de páginas 
        //de que uma tabela tem.
        $stmt = $this->pdo->query("select count(*) as linhas
         from emprestimo");
        $pg = $stmt->fetchColumn(0);
        $r = $pg % 10;
        if ($r > 0)
            $pg = intdiv($pg, 10) + 1;
        else
            $pg = intdiv($pg, 10);
        return $pg;
    }

    public function all(int $pg): array
    {
        $pg = max(1, (int)$pg);
        $offset = ($pg - 1) * 10;
        $stmt = $this->pdo->query("
        SELECT e.id_usuario, u.nome, l.titulo,
         e.data_emprestimo,
          e.data_devolucao_prevista,
           e.data_devolucao_realizada
            FROM emprestimo 
            e INNER JOIN usuarios u on
             e.id_usuario=u.id_usuario
              INNER JOIN livro l on 
              e.id_livro=l.id_livro
               ORDER BY e.id_usuario ASC
        limit {$offset},10
        ");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
        SELECT id_emprestimo, id_usuario, id_livro, data_emprestimo, data_devolucao_prevista,data_devolucao_realizada
        FROM emprestimo
        WHERE id_emprestimo= :id_emprestimo
        ");

        $stmt->execute(['id_emprestimo' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(int $id_usuario, int $id_livro, string $data_emprestimo, string $data_devolucao_prevista, string $data_devolucao_realizada): void
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO emprestimo (id_usuario, id_livro, data_emprestimo, data_devolucao_prevista,data_devolucao_realizada)
        VALUES (:id_usuario, :id_livro, :data_emprestimo, :data_devolucao_prevista, :data_devolucao_realizada)
        ");
        $stmt->execute(['id_usuario' => $id_usuario, 'id_livro' => $id_livro, 'data_emprestimo' => $data_emprestimo, 'data_devolucao_prevista' => $data_devolucao_prevista, 'data_devolucao_realizada' => $data_devolucao_realizada]);
    }

    public function update(int $id_emprestimo, int $id_usuario, int $id_livro, string $data_emprestimo, string $data_devolucao_prevista, string $data_devolucao_realizada): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE emprestimo
        SET id_usuario = :id_usuario,id_livro = :id_livro,data_emprestimo = :data_emprestimo,data_devolucao_prevista = :data_devolucao_prevista, data_devolucao_realizado = :data_devolucao_realizada
        WHERE id_emprestimo = :id_emprestimo
        ");
        $stmt->execute(['id_emprestimo' => $id_emprestimo, 'id_usuario' => $id_usuario, 'id_livro' => $id_livro, 'data_emprestimo' => $data_emprestimo, 'data_devolucao_prevista' => $data_devolucao_prevista, 'data_devolucao_realizada' => $data_devolucao_realizada]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM emprestimo WHERE id_emprestimo  = :id_emprestimo");
        $stmt->execute(['id_emprestimo' => $id]);
    }
}

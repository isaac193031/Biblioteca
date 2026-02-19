<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Autor
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function paginas():int{
        //Esta função retornara a quantidade de páginas 
        //de que uma tabela tem.
        $stmt= $this->pdo->query("select count(*) as linhas
         from autor");
        $pg=$stmt->fetchColumn(0);
        $r=$pg%10;
        if ($r>0)
            $pg=intdiv($pg, 10)+1;
       else
            $pg=intdiv($pg, 10);    
        return $pg;
    }

    public function all(int $pg): array
    {   $pg=max(1,(int)$pg);
        $offset = ($pg-1)*10;
        $stmt = $this->pdo->query("
        SELECT id_autor, nome, nacionalidade, data_nascimento
        FROM autor
        ORDER BY id_autor DESC    
        limit {$offset},10
        ");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
        SELECT id_autor, nome, nacionalidade, data_nascimento
        FROM autor
        WHERE id_autor= :id_autor
        ");

        $stmt->execute(['id_autor' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $nome, string $nacionalidade, string $data_nascimento): void
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO autor (nome,nacionalidade, data_nascimento)
        VALUES (:nome, :nacionalidade, :data_nascimento)
        ");
        $stmt->execute(['nome' => $nome, 'nacionalidade' => $nacionalidade, 'data_nascimento' => $data_nascimento]);
    }

    public function update(int $id,string $nome, string $nacionalidade, string $data_nascimento): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE autor
        SET nome = :nome, nacionalidade = :nacionalidade, data_nascimento = :data_nascimento
        WHERE id_autor = :id_autor
        ");
        $stmt->execute(['id_autor'=>$id,'nome' => $nome, 'nacionalidade' => $nacionalidade, 'data_nascimento' => $data_nascimento]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM autor WHERE id_autor  = :id_autor");
        $stmt->execute(['id_autor' => $id]);
    }
    public function lista(): array
    {
        $stmt=$this->pdo->query('
            SELECT id_autor, nome FROM autor ORDER BY nome asc
            ');
        return $stmt->fetchAll();
    }
}

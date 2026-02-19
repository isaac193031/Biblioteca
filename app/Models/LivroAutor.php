<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class LivroAutor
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
         from livro_autor");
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
        SELECT la.id_livro, a.nome, l.titulo 
        FROM livro_autor 
        INNER JOIN autor a on la.id_autor=a.id_autor 
        INNER JOIN livro l on la.id_livro=l.id_livro ORDER BY
        la.id_usuario ASC
        ");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
        SELECT id_livro, id_autor
        FROM livro_autor
        WHERE id_livro= :id_livro
        ");

        $stmt->execute(['id_livro' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(int $id_autor, int $id_livro): void
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO livro (id_autor, id_livro)
        VALUES (:id_autor, :id_livro)
        ");
        $stmt->execute(['id_autor'=>$id_autor,'id_livro'=>$id_livro]);
    }

    public function update(int $id_autor, int $id_livro): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE livro_autor
        SET id_autor = :id_autor, id_livro = :id_livro
        WHERE id_livro = :id_livro
        ");
        $stmt->execute(['id_autor'=>$id_autor,'id_livro'=>$id_livro]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM livro_autor WHERE id_livro  = :id_livro");
        $stmt->execute(['id_livro' => $id]);
    }
}

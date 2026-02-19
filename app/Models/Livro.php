<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Livro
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
         from livro");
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
        SELECT id_livro, titulo, isbn, ano_publicacao, num_paginas
        FROM livro
        ORDER BY id_livro DESC    
        limit {$offset},10
        ");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
        SELECT id_livro, titulo, isbn, ano_publicacao, num_paginas
        FROM livro
        WHERE id_livro= :id_livro
        ");

        $stmt->execute(['id_livro' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $titulo, string $isbn, string $ano_publicacao, int $num_paginas): void
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO livro (titulo, isbn, ano_publicacao,num_paginas)
        VALUES (:titulo, :isbn, :ano_publicacao, :num_paginas)
        ");
        $stmt->execute(['titulo' => $titulo, 'isbn' => $isbn, 'ano_publicacao' => $ano_publicacao, 'num_paginas' => $num_paginas]);
    }

    public function update(int $id,string $titulo, string $isbn, string $ano_publicacao, int $num_paginas): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE livro
        SET titulo = :titulo, isbn = :isbn, ano_publicacao = :ano_publicacao, num_paginas= :num_paginas
        WHERE id_livro = :id_livro
        ");
        $stmt->execute(['id_livro'=>$id,'titulo' => $titulo, 'isbn' => $isbn, 'ano_publicacao' => $ano_publicacao, 'num_paginas' => $num_paginas]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM livro WHERE id_livro  = :id_livro");
        $stmt->execute(['id_livro' => $id]);
    }
    public function lista(): array
    {
        $stmt=$this->pdo->query('
            SELECT id_livro, titulo FROM livro ORDER BY titulo asc
            ');
        return $stmt->fetchAll();
    }
}

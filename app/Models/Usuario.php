<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Usuario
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
         from usuarios");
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
        SELECT id_usuario, nome, email, data_cadastro, cpf, endereco, telefone, estado, cep, cidade
        FROM usuarios
        ORDER BY id_usuario DESC    
        limit {$offset},10
        ");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
        SELECT id_usuario, nome, email, endereco, cpf, telefone, estado, cep, cidade
        FROM usuarios
        WHERE id_usuario= :id_usuario
        ");

        $stmt->execute(['id_usuario' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $nome, string $email, string $cpf, string $endereco, string $telefone, string $estado, string $cep, string $cidade): void
    {
        $stmt = $this->pdo->prepare("
        INSERT INTO usuarios (nome, email, cpf, endereco, telefone, estado, cep, cidade)
        VALUES (:nome, :email, :cpf, :endereco, :telefone, :estado, :cep, :cidade)
        ");
        $stmt->execute(['nome' => $nome, 'email' => $email, 'cpf' => $cpf, 'endereco' => $endereco, 'telefone' => $telefone, 'estado' => $estado, 'cep' => $cep, 'cidade' => $cidade]);
    }

    public function update(int $id, string $nome, string $email, string $cpf, string $endereco, string $telefone, string $estado, string $cep, string $cidade): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE usuarios
        SET nome = :nome, email = :email, cpf = :cpf, endereco = :endereco, telefone = :telefone, estado = :estado, cep = :cep, cidade = :cidade
        WHERE id_usuario = :id_usuario
        ");
        $stmt->execute(['id_usuario' => $id, 'nome' => $nome, 'email' => $email, 'cpf' => $cpf, 'endereco' => $endereco, 'telefone' => $telefone, 'estado' => $estado, 'cep' => $cep, 'cidade' => $cidade]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM usuarios WHERE id_usuario  = :id_usuario");
        $stmt->execute(['id_usuario' => $id]);
    }
    public function lista(): array
    {
        $stmt=$this->pdo->query('
            SELECT id_usuario, nome FROM usuarios ORDER BY nome asc
            ');
        return $stmt->fetchAll();
    }
}

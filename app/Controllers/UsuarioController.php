<?php

    namespace App\Controllers;

    use App\Core\Controller;
    use App\Core\Flash;
    use App\Models\Usuario;

    class UsuarioController extends Controller
    {
        private Usuario $model;

        public function __construct()
        {
            $this->model = new Usuario();
        }

        public function index(int $pg=1): void
        {
            $total=$this->model->paginas();
            $pg=max(1,$pg);
            if ($total>0 && $pg>$total){
                $pg=$total;
            }
            $usuarios = $this->model->all($pg);
            $this->view('usuarios/index', [
                'tittle' => 'Usuários - Biblioteca',
                'usuarios' => $usuarios, 'pg' => $total, 'pg_atual' => $pg,'caminho'=>'/usuarios'
            ]);
          
        }

        public function create(): void
        {
            $this->view('usuarios/create', [
                'title' => 'Novo usuário'
            ]);
        }

        public function store(): void
        {

            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $cpf = trim($_POST['cpf'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');
            $cep = trim($_POST['cep'] ?? '');
            $estado = trim($_POST['estado'] ?? '');
            $cidade = trim($_POST['cidade'] ?? ''); 
            $endereco = trim($_POST['endereco'] ?? ''); 

            if ($nome === '' || 
                $email === '' || 
                $cpf === '' || 
                $telefone === '' || 
                $cep === '' || 
                $estado === '' || 
                $cidade === '' || 
                $endereco === '') {

                Flash::set('error', 'Falta campos a ser preenchidos.');
                $this->redirect('/usuarios/novo');
            
                }

            $this->model->create($nome, $email, $cpf, $endereco, $telefone, $estado, $cep, $cidade);

            Flash::set('sucess', 'Usuário cadastrado com sucesso!');
            $this->redirect('/usuarios');
        }

        public function edit(int $id): void
        {
            $usuario = $this->model->find($id);

            if (!$usuario) {
                Flash::set('error', 'Usuário não encontrado. ');
                $this->redirect('/usuarios');
            }
            $this->view('usuarios/edit', [
                'title' => 'Editar usuário',
                'usuario' => $usuario
                

            ]);
        }

        public function update(int $id): void
        {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $cpf1 = trim($_POST['cpf'] ?? '');
            $endereco = trim($_POST['endereco'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');
            $estado = trim($_POST['estado'] ?? '');
            $cep1 = trim($_POST['cep'] ?? '');
            $cidade = trim($_POST['cidade'] ?? '');
            
            $cpf = str_replace([",",".","-"," "], "", $cpf1);
            $cep = str_replace([",",".","-"," "], "", $cep1);
        

            if ($nome === '' || 
                $email === '' ||
                $cpf === '' || 
                $telefone === '' || 
                $cep === '' || 
                $estado === '' || 
                $cidade === '' || 
                $endereco === ''
                ) {

                Flash::set('error', 'Nome e email são obrigatórios. ');
                $this->redirect("/usuarios/editar/{$id}");
            }

            $this->model->update($id, $nome, $email, $cpf, $endereco, $telefone, $estado, $cep, $cidade);

            Flash::set('success', 'Usuário atualizado com sucesso!');
            $this->redirect('/usuarios');

            $this->model->delete($id);

            Flash::set('sucess', 'Usuário excluído com sucesso!');
            $this->redirect('/usuarios');
        }
        public function delete(int $id): void
        {
            $usuario = $this->model->find($id);
            if (!$usuario) {
                Flash::set('error', 'Usuário não encontrado.');
                $this->redirect('/usuarios');
            }
            $this->model->delete($id);
            Flash::set('success', 'Usuário excluído com sucesso!');
            $this->redirect('/usuarios');
        }
    }

<?php

    namespace App\Controllers;

    use App\Core\Controller;
    use App\Core\Flash;
    use App\Models\Autor;

    class AutorController extends Controller
    {
        private Autor $model;

        public function __construct()
        {
            $this->model = new Autor();
        }

        public function index(int $pg=1): void
        {
            $total=$this->model->paginas();
            $pg=max(1,$pg);
            if ($total>0 && $pg>$total){
                $pg=$total;
            }
            $autores = $this->model->all($pg);
            $this->view('autores/index', [
                'tittle' => 'Autores - Biblioteca',
                'autores' => $autores, 'pg' => $total, 'pg_atual' => $pg,'caminho'=>'/autores'
            ]);
          
        }

        public function create(): void
        {
            $this->view('autores/create', [
                'title' => 'Novo Autor'
            ]);
        }

        public function store(): void
        {

            $nome = trim($_POST['nome'] ?? '');
            $nacionalidade = trim($_POST['nacionalidade'] ?? '');
            $data_nascimento = trim($_POST['data_nascimento'] ?? '');
             

            if ($nome === '' || 
                $nacionalidade === '' || 
                $data_nascimento === '') {

                Flash::set('error', 'Falta campos a ser preenchidos.');
                $this->redirect('/livros/novo');
            
                }

            $this->model->create($nome, $nacionalidade, $data_nascimento);

            Flash::set('sucess', 'Autor cadastrado com sucesso!');
            $this->redirect('/autores');
        }

        public function edit(int $id): void
        {
            $autores = $this->model->find($id);

            if (!$autores) {
                Flash::set('error', 'Livros não encontrado. ');
                $this->redirect('/autores');
            }
            $this->view('autores/edit', [
                'title' => 'Editar autor',
                'autores' => $autores
                

            ]);
        }

        public function update(int $id): void
        {
            $nome = trim($_POST['nome'] );
            $nacionalidade = trim($_POST['nacionalidade'] );
            $data_nascimento = trim($_POST['data_nascimento'] );
            

            if ($nome === '' || 
                $nacionalidade === '' || 
                $data_nascimento === '') {

                Flash::set('error', 'Falta campos a ser preenchidos.');
                $this->redirect('/autores/novo');
            
                }

            $this->model->update($id, $nome, $nacionalidade, $data_nascimento);

            Flash::set('success', 'Autor atualizado com sucesso!');
            $this->redirect('/autores');

            $this->model->delete($id);

            Flash::set('sucess', 'Autor excluído com sucesso!');
            $this->redirect('/autores');
        }
        public function delete(int $id): void
        {
            $autores = $this->model->find($id);
            if (!$autores) {
                Flash::set('error', 'Autor não encontrado.');
                $this->redirect('/autores');
            }
            $this->model->delete($id);
            Flash::set('success', 'Autor excluído com sucesso!');
            $this->redirect('/autores');
        }
    }

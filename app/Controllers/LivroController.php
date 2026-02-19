<?php

    namespace App\Controllers;

    use App\Core\Controller;
    use App\Core\Flash;
    use App\Models\Livro;

    class LivroController extends Controller
    {
        private Livro $model;

        public function __construct()
        {
            $this->model = new Livro();
        }

        public function index(int $pg=1): void
        {
            $total=$this->model->paginas();
            $pg=max(1,$pg);
            if ($total>0 && $pg>$total){
                $pg=$total;
            }
            $livros = $this->model->all($pg);
            $this->view('livros/index', [
                'tittle' => 'Livros - Biblioteca',
                'livros' => $livros, 'pg' => $total, 'pg_atual' => $pg,'caminho'=>'/livros'
            ]);
          
        }

        public function create(): void
        {
            $this->view('livros/create', [
                'title' => 'Novo Livro'
            ]);
        }

        public function store(): void
        {

            $titulo = trim($_POST['titulo'] ?? '');
            $isbn = trim($_POST['isbn'] ?? '');
            $ano_publicacao = trim($_POST['ano_publicacao'] ?? '');
            $num_paginas = trim($_POST['num_paginas'] ?? '');
             

            if ($titulo === '' || 
                $isbn === '' || 
                $ano_publicacao === '' || 
                $num_paginas === '') {

                Flash::set('error', 'Falta campos a ser preenchidos.');
                $this->redirect('/livros/novo');
            
                }

            $this->model->create($titulo, $isbn, $ano_publicacao, $num_paginas);

            Flash::set('sucess', 'Livros cadastrado com sucesso!');
            $this->redirect('/livros');
        }

        public function edit(int $id): void
        {
            $livros = $this->model->find($id);

            if (!$livros) {
                Flash::set('error', 'Livros não encontrado. ');
                $this->redirect('/livros');
            }
            $this->view('livros/edit', [
                'title' => 'Editar livro',
                'livros' => $livros
                

            ]);
        }

        public function update(int $id): void
        {
             $titulo = trim($_POST['titulo'] ?? '');
            $isbn = trim($_POST['isbn'] ?? '');
            $ano_publicacao = trim($_POST['ano_publicacao'] ?? '');
            $num_paginas = trim($_POST['num_paginas'] ?? '');
             
            
            

            if ($titulo === '' || 
                $isbn === '' || 
                $ano_publicacao === '' || 
                $num_paginas === ''
                ) {

                Flash::set('error', 'titulo, isbn, ano de publicacao e numero de paginas são obrigatórios. ');
                $this->redirect("/livros/editar/{$id}");
            }

            $this->model->update($id, $titulo, $isbn, $ano_publicacao, $num_paginas);

            Flash::set('success', 'Livros atualizado com sucesso!');
            $this->redirect('/livros');

            $this->model->delete($id);

            Flash::set('sucess', 'Livros excluído com sucesso!');
            $this->redirect('/livros');
        }
        public function delete(int $id): void
        {
            $livros = $this->model->find($id);
            if (!$livros) {
                Flash::set('error', 'Livros não encontrado.');
                $this->redirect('/livros');
            }
            $this->model->delete($id);
            Flash::set('success', 'Livros excluído com sucesso!');
            $this->redirect('/livros');
        }
    }

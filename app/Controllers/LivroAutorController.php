<?php

    namespace App\Controllers;

    use App\Core\Controller;
    use App\Core\Flash;
    use App\Models\LivroAutor;
    use App\Models\Autor;
    use App\Models\Livro;

    class LivroAutorController extends Controller
    {
        private LivroAutor $model;
        private Livro $modelLivro;
        private Autor $modelAutor;

        public function __construct()
        {
            $this->model = new LivroAutor();
            $this->modelLivro = new Livro();
            $this->modelAutor = new Autor();
        }

        public function index(int $pg=1): void
        {
            $total=$this->model->paginas();
            $pg=max(1,$pg);
            if ($total>0 && $pg>$total){
                $pg=$total;
            }
            $livros=$this->modelLivro->lista();
            $autor=$this->modelAutor->lista();
            $livros_autores = $this->model->all($pg);
            $this->view('livros_autores/index', [
                'tittle' => 'Livros Autores - Biblioteca',
                'livros_autores' => $livros_autores, 'autor'=>$autor,'livros'=>$livros,'pg' => $total, 'pg_atual' => $pg,'caminho'=>'/livros_autores'
            ]);
          
        }

        public function create(): void
        {
            $this->view('livros_autores/create', [
                'title' => 'Novo Livro'
            ]);
        }

        public function store(): void
        {
            
            $id_livro = trim($_POST['id_livro'] ?? '');
            $id_autor = trim($_POST['id_autor'] ?? '');

            if ($id_livro === '' || 
                $id_autor === '' ) {

                Flash::set('error', 'Falta campos a ser preenchidos.');
                $this->redirect('/livros_autores/novo');
            
                }

            $this->model->create($id_autor, $id_livro);
            Flash::set('sucess', 'Livros cadastrado com sucesso!');
            $this->redirect('/livros_autores');
        }

        public function edit(int $id): void
        {
            $livros_autores = $this->model->find($id);

            if (!$livros_autores) {
                Flash::set('error', 'Livros não encontrado. ');
                $this->redirect('/livros_autores');
            }
            $this->view('livros_autores/edit', [
                'title' => 'Editar livro',
                'livros_autores' => $livros_autores
                

            ]);
        }

        public function update(int $id): void
        {
            
            $id_livro = trim($_POST['id_livro'] ?? '');
            $id_autor = trim($_POST['id_autor'] ?? '');

            if ($id_livro === '' || 
                $id_autor === '' ) {

                Flash::set('error', 'titulo, isbn, ano de publicacao e numero de paginas são obrigatórios. ');
                $this->redirect("/livros_autores/editar/{$id}");
            }

            $this->model->update($id_autor,$id_livro);

            Flash::set('success', 'Livros atualizado com sucesso!');
            $this->redirect('/livros_autores');

            $this->model->delete($id);

            Flash::set('sucess', 'Livros excluído com sucesso!');
            $this->redirect('/livros_autores');
        }
        public function delete(int $id): void
        {
            $livros_autores = $this->model->find($id);
            if (!$livros_autores) {
                Flash::set('error', 'Livros não encontrado.');
                $this->redirect('/livros_autores');
            }
            $this->model->delete($id);
            Flash::set('success', 'Livros excluído com sucesso!');
            $this->redirect('/livros_autores');
        }
    }

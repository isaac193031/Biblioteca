<?php

    namespace App\Controllers;

    use App\Core\Controller;
    use App\Core\Flash;
    use App\Models\Locacao;

    class LocacaoController extends Controller
    {
        private Locacao $model;

        public function __construct()
        {
            $this->model = new Locacao();
        }

        public function index(int $pg=1): void
        {
            $total=$this->model->paginas();
            $pg=max(1,$pg);
            if ($total>0 && $pg>$total){
                $pg=$total;
            }
            $locacao = $this->model->all($pg);
            $this->view('locacao/index', [
                'tittle' => 'Locacao - Biblioteca',
                'locacao' => $locacao, 'pg' => $total, 'pg_atual' => $pg,'caminho'=>'/locacao'
            ]);
          
        }

        public function create(): void
        {
            $this->view('locacao/create', [
                'title' => 'Novo emprestimo'
            ]);
        }

        public function store(): void
        {

            $id_usuario = trim($_POST['id_usuario'] ?? '');
            $id_livro = trim($_POST['id_livro'] ?? '');
            $data_emprestimo = trim($_POST['data_emprestimo'] ?? '');
            $data_devolucao_prevista = trim($_POST['data_devolucao_prevista'] ?? '');
            $data_devolucao_realizada = trim($_POST['data_devolucao_realizada'] ?? '');
            
            if ($id_usuario === '' || 
                $id_livro === '' || 
                $data_emprestimo === '' || 
                $data_devolucao_prevista === '' || 
                $data_devolucao_realizada === '' ) {

                Flash::set('error', 'Falta campos a ser preenchidos.');
                $this->redirect('/locacao/novo');
            
                }

            $this->model->create($id_usuario, $id_livro, $data_emprestimo, $data_devolucao_prevista, $data_devolucao_realizada);

            Flash::set('sucess', 'Usuário cadastrado com sucesso!');
            $this->redirect('/locacao');
        }

        public function edit(int $id): void
        {
            $locacao = $this->model->find($id);

            if (!$locacao) {
                Flash::set('error', 'Locação não encontrado. ');
                $this->redirect('/locacao');
            }
            $this->view('locacao/edit', [
                'title' => 'Editar locação',
                'locacao' => $locacao
                

            ]);
        }

        public function update(int $id): void
        { $id_usuario = trim($_POST['id_usuario'] ?? '');
            $id_livro = trim($_POST['id_livro'] ?? '');
            $data_emprestimo = trim($_POST['data_emprestimo'] ?? '');
            $data_devolucao_prevista = trim($_POST['data_devolucao_prevista'] ?? '');
            $data_devolucao_realizada = trim($_POST['data_devolucao_realizada'] ?? '');
            
            if ($id_usuario === '' || 
                $id_livro === '' || 
                $data_emprestimo === '' || 
                $data_devolucao_prevista === '' || 
                $data_devolucao_realizada === '' ) {

                Flash::set('error', 'Nome e email são obrigatórios. ');
                $this->redirect("/locacao/editar/{$id}");
            }

            $this->model->update($id,$id_usuario, $id_livro, $data_emprestimo, $data_devolucao_prevista, $data_devolucao_realizada);

            Flash::set('success', 'Locação atualizado com sucesso!');
            $this->redirect('/locacao');

            $this->model->delete($id);

            Flash::set('sucess', 'Locação excluído com sucesso!');
            $this->redirect('/locacao');
        }
        public function delete(int $id): void
        {
            $locacao = $this->model->find($id);
            if (!$locacao) {
                Flash::set('error', 'Locação não encontrado.');
                $this->redirect('/locacao');
            }
            $this->model->delete($id);
            Flash::set('success', 'Locação excluído com sucesso!');
            $this->redirect('/locacao');
        }
    }

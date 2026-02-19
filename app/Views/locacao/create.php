<section class="card">
    <h1>Novo Usuário</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/usuarios/novo</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/usuarios/store</code>.
    </p>
    <form method="post" action="/locacao/store/<?= (int)$locacao['id_emprestimo'] ?>">
        <label>
            ID Usuário
            <input type="number" name="id_usuario" class="pedrindaOredondo" required>
        </label>
        <label>
            ID Livro
            <input type="number" name="id_livro" class="pedrindaOredondo" required>
        </label>
        <label>
            Data Emprestimo
            <input type="date" name="data_emprestimo" class="pedrindaOredondo" required>
            <label>
                Data Devolução Prevista
                <input type="date" name="data_devolucao_prevista" class="pedrindaOredondo" required>
            </label>
            <label>
                Data Devolução Realizada
                <input type="date" name="data_devolucao_realizada" class="pedrindaOredondo" required>
            </label>


            <button class="btn" type="submit">Salvar</button>
            <a class="btn btn-secondary" href="/locacao">Voltar</a>
    </form>
</section>
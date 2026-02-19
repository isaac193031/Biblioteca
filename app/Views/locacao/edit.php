<section class="card">
    <h1>Editar Usuário</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/locacao/editar/{id}</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/usuarios/atualizar/{id}</code>.
    </p>
    <form method="post" action="/locacao/atualizar/<?= (int)$locacao['id_emprestimo'] ?>">
        <label>
            ID Usuário
            <input type="number" name="id_usuario" class="pedrindaOredondo" required value="<?= htmlspecialchars($locacao['id_usuario']) ?>">
        </label>
        <label>
            ID Livro
            <input type="number" name="id_livro" class="pedrindaOredondo" required value="<?= htmlspecialchars($locacao['id_livro']) ?>">
        </label>
         <label>
            Data Emprestimo
            <input type="date" name="data_emprestimo" class="pedrindaOredondo" required value="<?= htmlspecialchars($locacao['data_emprestimo'])?>">
        </label>
         <label>
            Data Devolução Prevista
            <input type="date" name="data_devolucao_prevista" class="pedrindaOredondo" required value="<?= htmlspecialchars($locacao['data_devolucao_prevista']) ?>">
        </label>
         <label>
            Data Devolução Realizada
            <input type="date" name="data_devolucao_realizada" class="pedrindaOredondo" required value="<?= htmlspecialchars($locacao['data_devolucao_realizada']) ?>">
        </label>


        <button class="btn" type="submit">Atualizar</button>
        <a class="btn btn-secondary" href="/locacao">Voltar</a>
    </form>
</section>
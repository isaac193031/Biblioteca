<section class="card">
    <h1>Novo Usuário</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/usuarios/novo</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/usuarios/store</code>.
    </p>
    <form method="post" action="/usuarios/store">
        <label>
            Nome
            <input type="text" name="nome" class="pedrindaOredondo" required >
        </label>
        <label>
            Email
            <input type="email" name="email" class="pedrindaOredondo" required>
        </label>
        <label>
            CPF
            <input type="number" name="cpf" class="pedrindaOredondo" required>
        </label>
        <label>
            Telefone
            <input type="text" name="telefone" class="pedrindaOredondo" required>
        </label>
        <label>
            CEP
            <input type="number" name="cep" class="pedrindaOredondo" required>
        </label>
        <label>
            Estado
            <input type="text" name="estado" class="pedrindaOredondo" required>
        </label>
        <label>
            Cidade
            <input type="text" name="cidade" class="pedrindaOredondo" required>
        </label>
        <label>
            Endereco
            <input type="text" name="endereco" class="pedrindaOredondo" required>
        </label>

        <button class="btn" type="submit">Salvar</button>
        <a class="btn btn-secondary" href="/usuarios">Voltar</a>
    </form>
</section>
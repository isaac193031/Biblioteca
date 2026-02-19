<section class="card">
    <h1>Editar Usuário</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/usuarios/editar/{id}</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/usuarios/atualizar/{id}</code>.
    </p>
    <form method="post" action="/usuarios/atualizar/<?= (int)$usuario['id_usuario'] ?>">
        <label>
            Nome
            <input type="text" name="nome" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['nome']) ?>">
        </label>
        <label>
            Email
            <input type="email" name="email" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['email']) ?>">
        </label>
         <label>
            Cpf
            <input type="text" name="cpf" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['cpf'])?>">
        </label>
         <label>
            Endereco
            <input type="text" name="endereco" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['endereco']) ?>">
        </label>
         <label>
            Telefone
            <input type="number" name="telefone" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['telefone']) ?>">
        </label>
         <label>
            Estado
            <input type="text" name="estado" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['estado']) ?>">
        </label>
         <label>
            Cep
            <input type="number" name="cep" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['cep']) ?>">
        </label>
         <label>
            Cidade
            <input type="number" name="cidade" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['cidade']) ?>">
        </label>


        <button class="btn" type="submit">Atualizar</button>
        <a class="btn btn-secondary" href="/usuarios">Voltar</a>
    </form>
</section>
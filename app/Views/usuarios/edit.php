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
            <input type="text" name="telefone" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['telefone']) ?>">
        </label>
         <label>
            Estado
            <select id="estado" class="pedrindaOredondo" name="estado">
                <option value="">Selecione</option>
                <option value="AC">Acre</option>
                <option value="AL">Alagoas</option>
                <option value="AP">Amapá</option>
                <option value="AM">Amazonas</option>
                <option value="BA">Bahia</option>
                <option value="CE">Ceará</option>
                <option value="DF">Distrito Federal</option>
                <option value="ES">Espírito Santo</option>
                <option value="GO">Goiás</option>
                <option value="MA">Maranhão</option>
                <option value="MT">Mato Grosso</option>
                <option value="MS">Mato Grosso do Sul</option>
                <option value="MG">Minas Gerais</option>
                <option value="PA">Pará</option>
                <option value="PB">Paraíba</option>
                <option value="PR">Paraná</option>
                <option value="PE">Pernambuco</option>
                <option value="PI">Piauí</option>
                <option value="RJ">Rio de Janeiro</option>
                <option value="RN">Rio Grande do Norte</option>
                <option value="RS">Rio Grande do Sul</option>
                <option value="RO">Rondônia</option>
                <option value="RR">Roraima</option>
                <option value="SC">Santa Catarina</option>
                <option value="SP">São Paulo</option>
                <option value="SE">Sergipe</option>
                <option value="TO">Tocantins</option>
            </select>
        </label>
         <label>
            Cep
            <input type="text" name="cep" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['cep']) ?>">
        </label>
         <label>
            Cidade
            <input type="text" name="cidade" class="pedrindaOredondo" required value="<?= htmlspecialchars($usuario['cidade']) ?>">
        </label>


        <button class="btn" type="submit">Atualizar</button>
        <a class="btn btn-secondary" href="/usuarios">Voltar</a>
    </form>
</section>
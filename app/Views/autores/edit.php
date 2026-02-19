<section class="card">
    <h1>Editar Autor</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/livros/editar/{id}</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/livros/atualizar/{id}</code>.
    </p>
    <form method="post" action="/autores/atualizar/<?= (int)$autores['id_autor'] ?>">
        <label>
            Nome
            <input type="text" name="nome" class="pedrindaOredondo" required value="<?= htmlspecialchars($autores['nome']) ?>">
        </label>
        <label>
            Nacionalidade
            <input type="text" name="nacionalidade" class="pedrindaOredondo" required value="<?= htmlspecialchars($autores['nacionalidade']) ?>">
        </label>
         <label>
            Data de Nascimento
            <input type="date" name="data_nascimento" class="pedrindaOredondo" required value="<?= $autores['data_nascimento']?>" >
        </label>
         
        


        <button class="btn" type="submit">Atualizar</button>
        <a class="btn btn-secondary" href="/autores">Voltar</a>
    </form>
</section>
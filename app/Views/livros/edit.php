<section class="card">
    <h1>Editar Livros</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/livros/editar/{id}</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/livros/atualizar/{id}</code>.
    </p>
    <form method="post" action="/livros/atualizar/<?= (int)$livros['id_livro'] ?>">
        <label>
            Titulo
            <input type="text" name="titulo" class="pedrindaOredondo" required value="<?= htmlspecialchars($livros['titulo']) ?>">
        </label>
        <label>
            ISBN
            <input type="string" name="isbn" class="pedrindaOredondo" required value="<?= htmlspecialchars($livros['isbn']) ?>">
        </label>
         <label>
            Ano de Publicação
            <input type="number" name="ano_publicacao" class="pedrindaOredondo" required value="<?= htmlspecialchars($livros['ano_publicacao'])?>">
        </label>
         <label>
            Numero de Páginas
            <input type="number" name="num_paginas" class="pedrindaOredondo" required value="<?= htmlspecialchars($livros['num_paginas']) ?>">
        </label>
        


        <button class="btn" type="submit">Atualizar</button>
        <a class="btn btn-secondary" href="/livros">Voltar</a>
    </form>
</section>
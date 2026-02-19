<section class="card">
    <h1>Novo Livro</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/livros/novo</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/livros/store</code>.
    </p>
    <form method="post" action="/livros/store">
        <label>
            Titulo
            <input type="text" name="titulo" class="pedrindaOredondo" required >
        </label>
        <label>
            ISBN
            <input type="text" name="isbn" class="pedrindaOredondo" required>
        </label>
        <label>
            Ano de Publicação
            <input type="number" name="ano_publicacao" class="pedrindaOredondo" required>
        </label>
        <label>
            Numero de Páginas
            <input type="number" name="num_paginas" class="pedrindaOredondo" required>
        </label>

        <button class="btn" type="submit">Salvar</button>
        <a class="btn btn-secondary" href="/livros">Voltar</a>
    </form>
</section>
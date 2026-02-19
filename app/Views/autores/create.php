<section class="card">
    <h1>Novo Autor</h1>
    <p>
        Esta tela é acessada por <strong>GET</strong> em <code>/usuarios/novo</code>.
        Ao enviar, o formulário faz <strong>POST</strong> em <code>/usuarios/store</code>.
    </p>
    <form method="post" action="/autores/store">
        <label>
            Nome
            <input type="text" name="nome" class="pedrindaOredondo" required >
        </label>
        <label>
            nacionalidade
            <input type="text" name="nacionalidade" class="pedrindaOredondo" required>
        </label>
        <label>
            Data Nascimento
            <input type="date" name="data_nascimento" class="pedrindaOredondo" required>
        </label>
       
        <button class="btn" type="submit">Salvar</button>
        <a class="btn btn-secondary" href="/autores">Voltar</a>
    </form>
</section>
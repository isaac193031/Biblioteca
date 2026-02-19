<section class="card">
    <h1>Livros</h1>
    <p>Esta tela faz um <strong>GET</strong> em <code>/livros</code> e o Controller chama o Model para
    <p>
        <a class="btn" href="/livros/novo">+ Novo usuário</a>
    </p>
</section>
<br>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>Ano Publicação</th>
            <th>Num. Pág.</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($livros as $li): ?>
            <tr>
                <td><?= htmlspecialchars($li['id_livro']) ?></td>
                <td><?= htmlspecialchars($li['titulo']) ?></td>
                <td><?= htmlspecialchars($li['ano_publicacao']) ?></td>
                <td><?= htmlspecialchars($li['num_paginas']) ?></td>
                <td class="actions">
                    <a class="btn btn-secondary" href="/livros/editar/<?= (int)$li['id_livro'] ?>">Editar</a>
                    <a class="btn btn-danger"
                        href="/livros/excluir/<?= (int)$li['id_livro'] ?>"
                        onclick="return confirmarExclusao('<?= htmlspecialchars($li['titulo'], ENT_QUOTES) ?>')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; 
        
        ?>
        
    </tbody>
</table>
<section class="card">
    <h1>Livros Autores</h1>
    <p>Esta tela faz um <strong>GET</strong> em <code>/livros_autores</code> e o Controller chama o Model para
    <p>
        <a class="btn" href="/livros_autores/novo">+ Novo usuário</a>
    </p>
</section>
<br>
<table>
    <thead>
        <tr>
            <th>ID Livro</th>
            <th>Nome do Livro</th>
            <th>ID Autor</th>
            <th>Nome do Autor</th>
          
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($livros_autores as $la): ?>
            <tr>
                <td><?= htmlspecialchars($la['id_livro']) ?? '' ?></td>
                <td><?= htmlspecialchars($livros['titulo']) ?? '' ?></td>
                <td><?= htmlspecialchars($la['id_autor']) ?? '' ?></td>
                <td><?= htmlspecialchars($autor['nome']) ?? '' ?></td>
                
                
                
                <td class="actions">
                    <a class="btn btn-secondary" href="/livros_autores/editar/<?= (int)$la['id_autor'] ?>">Editar</a>
                    <a class="btn btn-danger"
                        href="/livros_autores/excluir/<?= (int)$la['id_autor'] ?>"
                        onclick="return confirmarExclusao('<?= htmlspecialchars($la['id_autor'], ENT_QUOTES) ?>')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; 
        
        ?>
        
    </tbody>
</table>
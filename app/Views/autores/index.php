<section class="card">
    <h1>Autores</h1>
    <p>Esta tela faz um <strong>GET</strong> em <code>/autores</code> e o Controller chama o Model para
    <p>
        <a class="btn" href="/autores/novo">+ Novo usuário</a>
    </p>
</section>
<br>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Nacionalidade</th>
            <th>Data_nascimento</th>
            
        </tr>
    </thead>
    <tbody>
        <?php foreach ($autores as $au): ?>
            <tr>
                <td><?= htmlspecialchars($au['id_autor']) ?></td>
                <td><?= htmlspecialchars($au['nome']) ?></td>
                <td><?= htmlspecialchars($au['nacionalidade']) ?></td>
                <td><?= htmlspecialchars(date('d-m-Y',strtotime($au['data_nascimento']))) ?></td>
                <td class="actions">
                    <a class="btn btn-secondary" href="/autores/editar/<?= (int)$au['id_autor'] ?>">Editar</a>
                    <a class="btn btn-danger"
                        href="/autores/excluir/<?= (int)$au['id_autor'] ?>"
                        onclick="return confirmarExclusao('<?= htmlspecialchars($au['nome'], ENT_QUOTES) ?>')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; 
        
        ?>
        
    </tbody>
</table>
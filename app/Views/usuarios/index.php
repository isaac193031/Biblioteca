<section class="card">
    <h1>Usuários</h1>
    <p>Esta tela faz um <strong>GET</strong> em <code>/usuarios</code> e o Controller chama o Model para
    <p>
        <a class="btn" href="/usuarios/novo">+ Novo usuário</a>
    </p>
</section>
<br>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Criado em</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['id_usuario']) ?></td>
                <td><?= htmlspecialchars($u['nome']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['data_cadastro']) ?></td>
                <td class="actions">
                    <a class="btn btn-secondary" href="/usuarios/editar/<?= (int)$u['id_usuario'] ?>">Editar</a>
                    <a class="btn btn-danger"
                        href="/usuarios/excluir/<?= (int)$u['id_usuario'] ?>"
                        onclick="return confirmarExclusao('<?= htmlspecialchars($u['nome'], ENT_QUOTES) ?>')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; 
        
        ?>
        
    </tbody>
</table>
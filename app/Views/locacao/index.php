<section class="card">
    <h1>Locação</h1>
    <p>Esta tela faz um <strong>GET</strong> em <code>/locacao</code> e o Controller chama o Model para
    <p>
        <a class="btn" href="/locacao/novo">+ Novo usuário</a>
    </p>
</section>
<br>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>ID Usuario</th>
            <th>ID Livro</th>
            <th>Data do Emprestimo</th>
            <th>Data Devolução Prevista</th>
            <th>Data Devolução Realizada</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($locacao as $lo): ?>
            <tr>
                <td><?= htmlspecialchars($lo['id_emprestimo']) ?></td>
                <td><?= htmlspecialchars($lo['id_usuario']) ?></td>
                <td><?= htmlspecialchars($lo['id_livro']) ?></td>
                <td><?= htmlspecialchars(date('d-m-Y',strtotime($lo['data_emprestimo']))) ?></td>
                <td><?= htmlspecialchars(date('d-m-Y',strtotime($lo['data_devolucao_prevista']))) ?></td>
                <td><?= htmlspecialchars(date('d-m-Y',strtotime($loc = ($lo['data_devolucao_realizada'] == '')?"Não foi entregue" :$lo['data_devolucao_realizada']))) ?></td>
                <td class="actions">
                    <a class="btn btn-secondary" href="/locacao/editar/<?= (int)$lo['id_emprestimo'] ?>">Editar</a>
                    <a class="btn btn-danger"
                        href="/locacao/excluir/<?= (int)$lo['id_emprestimo'] ?>"
                        onclick="return confirmarExclusao('<?= htmlspecialchars($lo['id_emprestimo'], ENT_QUOTES) ?>')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; 
        
        ?>
        
    </tbody>
</table>
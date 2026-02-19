</main>

<footer class="footer">
    <?php
    $total = (int)($pg ?? 1);
    $atual = (int)($pg_atual ?? 1);

    if ($total > 1):

        // Janela de páginas (para não mostrar 1..50 sempre)
        $janela = 7; // quantidade de páginas exibidas no miolo
        $meio = (int)floor($janela / 2);

        $inicio = max(1, $atual - $meio);
        $fim    = min($total, $inicio + $janela - 1);

        // reajusta início caso chegue no fim
        $inicio = max(1, $fim - $janela + 1);
    ?>

        <nav class="pagination" aria-label="Paginação">
            <!-- Anterior -->
            <?php if ($atual > 1): ?>
                <a class="page-link" href="<?= $caminho.'/'. $atual - 1 ?>">« Anterior</a>
            <?php else: ?>
                <span class="page-link disabled">« Anterior</span>
            <?php endif; ?>

            <!-- Primeira página e reticências -->
            <?php if ($inicio > 1): ?>
                <a class="page-link" href="<?= $caminho.'1'?>">1</a>
                <?php if ($inicio > 2): ?>
                    <span class="ellipsis">…</span>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Miolo -->
            <?php for ($i = $inicio; $i <= $fim; $i++): ?>
                <?php if ($i === $atual): ?>
                    <span class="page-link current"><?= $i ?></span>
                <?php else: ?>
                    <a class="page-link" href="<?= $caminho.'/'.$i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <!-- Última página e reticências -->
            <?php if ($fim < $total): ?>
                <?php if ($fim < $total - 1): ?>
                    <span class="ellipsis">…</span>
                <?php endif; ?>
                <a class="page-link" href="<?= $caminho.'/'.$total ?>"><?= $total ?></a>
            <?php endif; ?>

            <!-- Próximo -->
            <?php if ($atual < $total): ?>
                <a class="page-link" href="<?= $caminho.'/'.$atual + 1 ?>">Próximo »</a>
            <?php else: ?>
                <span class="page-link disabled">Próximo »</span>
            <?php endif; ?>
        </nav>

    <?php endif; ?>

    <small>Sistema Biblioteca MVC - Exemplo Didático</small>
</footer>
</body>

</html>
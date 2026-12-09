<?php
/**
 * Partial pager — dipakai semua halaman daftar data (10 baris/halaman).
 * Variabel yang diharapkan: $page (halaman aktif, int), $totalPages (int),
 * $total (opsional, total baris). Query string yang sudah ada (filter,
 * pencarian, dll.) dipertahankan; hanya parameter halaman yang diubah.
 * Tampil hanya bila $totalPages > 1.
 *
 * $pageParam (opsional, default 'page'): nama parameter query untuk
 * halaman ini. Halaman dengan DUA daftar yang dipaginasi memakai
 * parameter berbeda untuk pager kedua (mis. 'page_pemeriksaan'):
 * halaman aktif & totalnya dibaca dari variabel camelCase dari nama
 * parameter itu ($pagePemeriksaan, $totalPagesPemeriksaan,
 * $totalPemeriksaan), fallback ke $page/$totalPages/$total bila
 * variabel itu tidak ada. Nilai $pageParam harus dikirim lewat data
 * view (controller atau $this->setData() di view) — $options di
 * $this->include() hanya dipakai untuk cache, bukan data.
 */
$pageParam = $pageParam ?? 'page';
if ($pageParam !== 'page') {
    // 'page_pemeriksaan' -> 'pagePemeriksaan', suffix 'Pemeriksaan'.
    $camel  = lcfirst(str_replace('_', '', ucwords((string) $pageParam, '_')));
    $suffix = ucfirst(substr($camel, 4));
    if (isset($$camel)) {
        $page = $$camel;
    }
    $totalPagesVar = 'totalPages' . $suffix;
    if (isset($$totalPagesVar)) {
        $totalPages = $$totalPagesVar;
    }
    $totalVar = 'total' . $suffix;
    if (isset($$totalVar)) {
        $total = $$totalVar;
    }
}
if (! isset($page)) {
    $page = 1;
}
if (! isset($totalPages)) {
    $totalPages = 1;
}
$page       = max(1, (int) $page);
$totalPages = max(1, (int) $totalPages);
if ($totalPages > 1):
    $params = $_GET;
    unset($params[$pageParam]);
    $base = current_url() . (empty($params) ? '?' : '?' . http_build_query($params) . '&');

    // Jendela nomor halaman: selalu 1 & terakhir, ±2 di sekitar aktif.
    $nomor = [];
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i === 1 || $i === $totalPages || abs($i - $page) <= 2) {
            $nomor[] = $i;
        }
    }
?>
<nav aria-label="Navigasi halaman" class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 mt-3">
    <div class="text-muted small">
        Halaman <?= $page ?> dari <?= $totalPages ?><?= isset($total) ? ' &middot; ' . (int) $total . ' data' : '' ?>
    </div>
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
            <a class="page-link" href="<?= $page <= 1 ? '#' : $base . $pageParam . '=' . ($page - 1) ?>" aria-label="Sebelumnya">&laquo; Sebelumnya</a>
        </li>
        <?php $sebelumnya = 0; ?>
        <?php foreach ($nomor as $n): ?>
            <?php if ($n - $sebelumnya > 1): ?>
                <li class="page-item disabled"><span class="page-link">&hellip;</span></li>
            <?php endif; ?>
            <li class="page-item<?= $n === $page ? ' active' : '' ?>">
                <a class="page-link" href="<?= $base . $pageParam . '=' . $n ?>"><?= $n ?></a>
            </li>
            <?php $sebelumnya = $n; ?>
        <?php endforeach; ?>
        <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
            <a class="page-link" href="<?= $page >= $totalPages ? '#' : $base . $pageParam . '=' . ($page + 1) ?>" aria-label="Berikutnya">Berikutnya &raquo;</a>
        </li>
    </ul>
</nav>
<style>
    .pagination .page-link { color: #0d9488; border-color: #ccfbf1; }
    .pagination .page-link:hover { color: #0f766e; background-color: #f0fdfa; }
    .pagination .page-item.active .page-link { background-color: #0d9488; border-color: #0d9488; color: #fff; }
    .pagination .page-item.disabled .page-link { color: #94a3b8; }
</style>
<?php endif; ?>

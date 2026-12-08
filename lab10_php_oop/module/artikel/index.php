<?php
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");

if (!empty($_SESSION["flash"])) {
    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);
}
try {
    $db = new Database();
    $artikel = $db->getAllArtikel();
} catch (Throwable $e) {
    $error = "Tidak dapat terhubung ke database. Periksa config.php dan service MySQL.";
    $artikel = [];
}
?>
<div class="page-head">
    <h2>Daftar Artikel</h2>
    <a class="btn" href="<?= $h($base) ?>/artikel/tambah">+ Tambah Artikel</a>
</div>

<?php if (!empty($flash)): ?>
    <p class="sukses"><?= $h($flash) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="gagal"><?= $h($error) ?></p>
<?php endif; ?>

<div class="table-wrap">
<table class="data">
    <thead>
        <tr>
            <th class="col-no">No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Dibuat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$artikel): ?>
        <tr><td colspan="7" class="empty-cell">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($artikel as $i => $a): ?>
        <?php
        $status = strtolower($a["status"]);
        $tags = array_filter(array_map("trim", explode(",", (string)$a["tag"])));
        ?>
        <tr>
            <td class="col-no"><?= $i + 1 ?></td>
            <td><strong><?= $h($a["judul"]) ?></strong></td>
            <td><?= $h($a["kategori"]) ?></td>
            <td><span class="badge badge-<?= $status === "publish" ? "publish" : "draft" ?>"><?= $h($a["status"]) ?></span></td>
            <td>
                <?php foreach ($tags as $t): ?>
                    <span class="tag"><?= $h($t) ?></span>
                <?php endforeach; ?>
            </td>
            <td style="white-space:nowrap"><?= $h(date("d M Y, H:i", strtotime($a["created_at"]))) ?></td>
            <td class="col-aksi">
                <div class="aksi">
                    <a class="btn btn-sm" href="<?= $h($base) ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
                    <form method="post" action="<?= $h($base) ?>/artikel/hapus"
                          onsubmit="return confirm('Hapus artikel ini?');">
                        <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                        <button type="submit" class="btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php
require_once __DIR__ . '/includes/functions.php';
session_start();
$books = load_data('books');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $book = ['id' => $id ?: next_id($books), 'title' => trim($_POST['title'] ?? ''), 'author' => trim($_POST['author'] ?? ''), 'category' => trim($_POST['category'] ?? ''), 'year' => trim($_POST['year'] ?? ''), 'stock' => max(0, (int)($_POST['stock'] ?? 0))];
        if ($book['title'] === '' || $book['author'] === '') {
            flash('Judul dan penulis wajib diisi.', 'error');
            redirect('books.php');
        }
        if ($id) {
            foreach ($books as &$row) if ((int)$row['id'] === $id) $row = $book;
            unset($row);
        } else $books[] = $book;
        save_data('books', $books);
        flash('Data buku berhasil disimpan.');
        redirect('books.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $books = array_values(array_filter($books, fn($b) => (int)$b['id'] !== $id));
        save_data('books', $books);
        flash('Data buku berhasil dihapus.');
        redirect('books.php');
    }
}
$edit = null;
foreach ($books as $b) if ((int)$b['id'] === (int)($_GET['edit'] ?? 0)) $edit = $b;
$q = trim($_GET['q'] ?? '');
$filtered = array_filter($books, fn($b) => $q === '' || stripos($b['title'] . ' ' . $b['author'] . ' ' . $b['category'], $q) !== false);
$pageTitle = 'Data Buku';
require __DIR__ . '/includes/header.php';
?>

<div class="content-grid">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <div class="eyebrow">FORMULIR KOLEKSI</div>
                <h3><?= $edit ? 'Edit buku' : 'Tambah buku' ?></h3>
            </div>
        </div>
        <form method="post" class="stack-form" data-validate>
            <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? '')) ?>">
            <label>Judul buku<input required name="title" value="<?= e($edit['title'] ?? '') ?>" placeholder="Contoh: Laskar Pelangi"></label>
            <label>Penulis<input required name="author" value="<?= e($edit['author'] ?? '') ?>" placeholder="Nama penulis"></label>
            <div class="form-row"><label>Kategori<input name="category" value="<?= e($edit['category'] ?? '') ?>" placeholder="Fiksi, teknologi..."></label><label>Tahun terbit<input type="number" min="1000" max="2100" name="year" value="<?= e($edit['year'] ?? '') ?>" placeholder="2024"></label></div>
            <label>Jumlah stok<input type="number" min="0" name="stock" value="<?= e((string)($edit['stock'] ?? 1)) ?>" required></label>
            <button class="button button-primary" type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambahkan buku' ?></button>
            <?php if ($edit): ?><a class="button button-ghost" href="books.php">Batal edit</a><?php endif; ?>
        </form>
    </section>
    <section class="panel">
        <div class="panel-heading">
            <div>
                <div class="eyebrow">KOLEKSI PERPUSTAKAAN</div>
                <h3>Daftar buku <span class="count-badge"><?= count($filtered) ?></span></h3>
            </div>
        </div>
        <form class="search-form" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Cari judul, penulis, kategori..."><button class="button button-dark">Cari</button></form>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>JUDUL & PENULIS</th>
                        <th>KATEGORI</th>
                        <th>TAHUN</th>
                        <th>STOK</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filtered as $b): ?><tr>
                            <td><strong><?= e($b['title']) ?></strong><small class="sub-cell"><?= e($b['author']) ?></small></td>
                            <td><?= e($b['category']) ?></td>
                            <td><?= e($b['year']) ?></td>
                            <td><span class="stock"><?= (int)$b['stock'] ?></span></td>
                            <td class="actions"><a href="books.php?edit=<?= (int)$b['id'] ?>">Edit</a>
                                <form method="post" data-confirm="Hapus buku ini?"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="danger-link">Hapus</button></form>
                            </td>
                        </tr><?php endforeach; ?>
                    <?php if (!$filtered): ?><tr>
                            <td colspan="5" class="empty-cell">Belum ada data buku yang cocok.</td>
                        </tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
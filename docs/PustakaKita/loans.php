<?php
require_once __DIR__ . '/includes/functions.php';
session_start();
$loans = load_data('loans');
$books = load_data('books');
$members = load_data('members');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'save') {
    $bookId = (int)($_POST['book_id'] ?? 0);
    $memberId = (int)($_POST['member_id'] ?? 0);
    $book = null;
    $member = null;
    foreach ($books as $b) if ((int)$b['id'] === $bookId) $book = $b;
    foreach ($members as $m) if ((int)$m['id'] === $memberId) $member = $m;
    if (!$book || !$member) {
      flash('Pilih buku dan anggota yang tersedia.', 'error');
      redirect('loans.php');
    }
    if ((int)$book['stock'] < 1) {
      flash('Stok buku sedang kosong.', 'error');
      redirect('loans.php');
    }
    $loans[] = ['id' => next_id($loans), 'book_id' => $bookId, 'book_title' => $book['title'], 'member_id' => $memberId, 'member_name' => $member['name'], 'loan_date' => $_POST['loan_date'] ?? date('Y-m-d'), 'status' => 'Dipinjam'];
    foreach ($books as &$row) if ((int)$row['id'] === $bookId) $row['stock']--;
    unset($row);
    save_data('books', $books);
    save_data('loans', $loans);
    flash('Peminjaman berhasil dicatat.');
    redirect('loans.php');
  }
  if ($action === 'return') {
    $id = (int)($_POST['id'] ?? 0);
    foreach ($loans as &$loan) {
      if ((int)$loan['id'] === $id && $loan['status'] === 'Dipinjam') {
        $loan['status'] = 'Dikembalikan';
        foreach ($books as &$b) if ((int)$b['id'] === (int)$loan['book_id']) $b['stock']++;
        unset($b);
      }
    }
    unset($loan);
    save_data('loans', $loans);
    save_data('books', $books);
    flash('Buku berhasil ditandai sudah dikembalikan.');
    redirect('loans.php');
  }
}
$pageTitle = 'Peminjaman';
require __DIR__ . '/includes/header.php';
?>
<div class="content-grid loan-grid">
  <section class="panel form-panel">
    <div class="panel-heading">
      <div>
        <div class="eyebrow">TRANSAKSI BARU</div>
        <h3>Catat peminjaman</h3>
      </div>
    </div>
    <?php if (!$books || !$members): ?><div class="hint-box">Tambahkan minimal satu buku dan satu anggota sebelum mencatat peminjaman.</div><?php else: ?>
      <form method="post" class="stack-form" data-validate><input type="hidden" name="action" value="save">
        <label>Pilih buku<select name="book_id" required>
            <option value="">Pilih koleksi buku</option><?php foreach ($books as $b): ?><option value="<?= (int)$b['id'] ?>" <?= (int)$b['stock'] < 1 ? 'disabled' : '' ?>><?= e($b['title']) ?> — stok <?= (int)$b['stock'] ?></option><?php endforeach; ?>
          </select></label>
        <label>Pilih anggota<select name="member_id" required>
            <option value="">Pilih anggota</option><?php foreach ($members as $m): ?><option value="<?= (int)$m['id'] ?>"><?= e($m['name']) ?></option><?php endforeach; ?>
          </select></label>
        <label>Tanggal pinjam<input type="date" name="loan_date" value="<?= date('Y-m-d') ?>" required></label>
        <button class="button button-primary">Simpan peminjaman</button>
      </form><?php endif; ?>
  </section>
  <section class="panel">
    <div class="panel-heading">
      <div>
        <div class="eyebrow">CATATAN TRANSAKSI</div>
        <h3>Riwayat peminjaman <span class="count-badge"><?= count($loans) ?></span></h3>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>PEMINJAM & BUKU</th>
            <th>TANGGAL</th>
            <th>STATUS</th>
            <th>AKSI</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_reverse($loans) as $l): ?><tr>
              <td><strong><?= e($l['member_name']) ?></strong><small class="sub-cell"><?= e($l['book_title']) ?></small></td>
              <td><?= e($l['loan_date']) ?></td>
              <td><span class="status <?= $l['status'] === 'Dipinjam' ? 'status-warn' : 'status-ok' ?>"><?= e($l['status']) ?></span></td>
              <td><?php if ($l['status'] === 'Dipinjam'): ?><form method="post" data-confirm="Tandai buku sudah dikembalikan?"><input type="hidden" name="action" value="return"><input type="hidden" name="id" value="<?= (int)$l['id'] ?>"><button class="return-button">Kembalikan</button></form><?php else: ?><span class="muted">Selesai</span><?php endif; ?></td>
            </tr><?php endforeach; ?>
          <?php if (!$loans): ?><tr>
              <td colspan="4" class="empty-cell">Belum ada transaksi peminjaman.</td>
            </tr><?php endif; ?></tbody>
      </table>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
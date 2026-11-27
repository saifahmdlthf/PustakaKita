<?php

require_once __DIR__ . '/includes/functions.php';
session_start();

$members = load_data('members');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'save') {
    $id = (int)($_POST['id'] ?? 0);
    $m = ['id' => $id ?: next_id($members), 'name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'phone' => trim($_POST['phone'] ?? '')];
    if ($m['name'] === '' || !filter_var($m['email'], FILTER_VALIDATE_EMAIL)) {
      flash('Nama dan email yang valid wajib diisi.', 'error');
      redirect('members.php');
    }

    if ($id) {
      foreach ($members as &$r) if ((int)$r['id'] === $id) $r = $m;
      unset($r);
    } else $members[] = $m;
    save_data('members', $members);
    flash('Data anggota berhasil disimpan.');
    redirect('members.php');
  }

  if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $members = array_values(array_filter($members, fn($m) => (int)$m['id'] !== $id));
    save_data('members', $members);
    flash('Data anggota berhasil dihapus.');
    redirect('members.php');
  }
}

$edit = null;

foreach ($members as $m) if ((int)$m['id'] === (int)($_GET['edit'] ?? 0)) $edit = $m;
$q = trim($_GET['q'] ?? '');
$filtered = array_filter($members, fn($m) => $q === '' || stripos($m['name'] . ' ' . $m['email'] . ' ' . $m['phone'], $q) !== false);

$pageTitle = 'Data Anggota';

require __DIR__ . '/includes/header.php';
?>

<div class="content-grid">
  <section class="panel form-panel">
    <div class="panel-heading">
      <div>
        <div class="eyebrow">FORMULIR ANGGOTA</div>
        <h3><?= $edit ? 'Edit anggota' : 'Tambah anggota' ?></h3>
      </div>
    </div>
    <form method="post" class="stack-form" data-validate><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e((string)($edit['id'] ?? '')) ?>">
      <label>Nama lengkap<input required name="name" value="<?= e($edit['name'] ?? '') ?>" placeholder="Nama anggota"></label>
      <label>Email<input required type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" placeholder="nama@email.com"></label>
      <label>Nomor telepon<input name="phone" value="<?= e($edit['phone'] ?? '') ?>" placeholder="08xxxxxxxxxx"></label>
      <button class="button button-primary"><?= $edit ? 'Simpan perubahan' : 'Tambahkan anggota' ?></button><?php if ($edit): ?><a class="button button-ghost" href="members.php">Batal edit</a><?php endif; ?>
    </form>
  </section>
  <section class="panel">
    <div class="panel-heading">
      <div>
        <div class="eyebrow">DATA PENGGUNA</div>
        <h3>Daftar anggota <span class="count-badge"><?= count($filtered) ?></span></h3>
      </div>
    </div>
    <form class="search-form" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Cari nama, email, telepon..."><button class="button button-dark">Cari</button></form>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>NAMA</th>
            <th>EMAIL</th>
            <th>TELEPON</th>
            <th>AKSI</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filtered as $m): ?><tr>
              <td><strong><?= e($m['name']) ?></strong></td>
              <td><?= e($m['email']) ?></td>
              <td><?= e($m['phone']) ?></td>
              <td class="actions"><a href="members.php?edit=<?= (int)$m['id'] ?>">Edit</a>
                <form method="post" data-confirm="Hapus anggota ini?"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="danger-link">Hapus</button></form>
              </td>
            </tr><?php endforeach; ?>
          <?php if (!$filtered): ?><tr>
              <td colspan="4" class="empty-cell">Belum ada data anggota yang cocok.</td>
            </tr><?php endif; ?></tbody>
      </table>
    </div>
  </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
// Halaman admin: kelola gedung kantin (tambah/edit lewat modal, hapus dengan konfirmasi)
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/kantin.php';

// Guard: hanya admin yang boleh mengakses
wajib_role('admin');

// Ambil seluruh data gedung kantin
$daftarKantin = getAllCanteens();

$judul = 'Kelola Kantin — KantinGO';
$menuAktif = 'kantin';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-kantin">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h1 id="judul-kantin" class="h4 fw-bold mb-1">Kelola Gedung Kantin</h1>
      <p class="text-muted small mb-0">Atur daftar gedung kantin yang tersedia di kampus.</p>
    </div>
    <button type="button"
            class="btn btn-primary rounded-pill px-4"
            data-bs-toggle="modal"
            data-bs-target="#modalKantin"
            data-mode="tambah">
      <i class="bi bi-plus-lg me-1"></i>Tambah Kantin
    </button>
  </header>

  <?php if (empty($daftarKantin)): ?>
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-building fs-1 d-block mb-2" aria-hidden="true"></i>
        Belum ada data gedung kantin.
      </div>
    </div>
  <?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Nama Kantin</th>
              <th>Lokasi</th>
              <th>Deskripsi</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($daftarKantin as $kantin): ?>
              <tr>
                <td class="fw-semibold"><?= e($kantin['name']) ?></td>
                <td><?= e($kantin['location'] ?? '-') ?></td>
                <td class="small text-muted"><?= e($kantin['description'] ?? '-') ?></td>
                <td>
                  <?php if (!empty($kantin['is_active'])): ?>
                    <span class="badge bg-success rounded-pill">Aktif</span>
                  <?php else: ?>
                    <span class="badge bg-secondary rounded-pill">Nonaktif</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex gap-2">
                    <button type="button"
                            class="btn btn-sm btn-outline-primary rounded-pill px-3"
                            data-bs-toggle="modal"
                            data-bs-target="#modalKantin"
                            data-mode="edit"
                            data-id="<?= (int) $kantin['id'] ?>"
                            data-name="<?= e($kantin['name']) ?>"
                            data-location="<?= e($kantin['location'] ?? '') ?>"
                            data-description="<?= e($kantin['description'] ?? '') ?>"
                            data-active="<?= !empty($kantin['is_active']) ? '1' : '0' ?>">
                      <i class="bi bi-pencil me-1"></i>Edit
                    </button>

                    <form method="post"
                          action="<?= e(BASE_URL . 'backend/proses/kantin_hapus.php') ?>"
                          class="m-0"
                          data-konfirmasi="Yakin hapus kantin ini?">
                      <input type="hidden" name="id" value="<?= (int) $kantin['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-trash me-1"></i>Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</section>

<!-- Satu Modal Bootstrap untuk Tambah & Edit Kantin -->
<div class="modal fade" id="modalKantin" tabindex="-1" aria-labelledby="judulModalKantin" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <form method="post" action="<?= e(BASE_URL . 'backend/proses/kantin_simpan.php') ?>" class="needs-validation" novalidate>
        <div class="modal-header border-0 pb-0">
          <h2 class="modal-title h5 fw-bold" id="judulModalKantin">Tambah Kantin</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="kantinId" value="">

          <div class="mb-3">
            <label for="kantinName" class="form-label fw-semibold">Nama Kantin</label>
            <input type="text" class="form-control rounded-3" id="kantinName" name="name" placeholder="Contoh: Kantin Teknik" required>
            <div class="invalid-feedback">Nama kantin wajib diisi.</div>
          </div>

          <div class="mb-3">
            <label for="kantinLocation" class="form-label fw-semibold">Lokasi</label>
            <input type="text" class="form-control rounded-3" id="kantinLocation" name="location" placeholder="Contoh: Gedung A Lantai 1">
          </div>

          <div class="mb-3">
            <label for="kantinDescription" class="form-label fw-semibold">Deskripsi</label>
            <textarea class="form-control rounded-3" id="kantinDescription" name="description" rows="2" placeholder="Keterangan singkat gedung kantin"></textarea>
          </div>

          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="kantinActive" name="is_active" value="1" checked>
            <label class="form-check-label" for="kantinActive">Kantin aktif</label>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Isi form modal kantin berdasarkan tombol Tambah atau Edit yang diklik
  document.addEventListener('DOMContentLoaded', function () {
    const modalKantin = document.getElementById('modalKantin');
    if (!modalKantin) return;

    modalKantin.addEventListener('show.bs.modal', function (event) {
      const tombol = event.relatedTarget;
      if (!tombol) return;

      const modeEdit = tombol.dataset.mode === 'edit';
      document.getElementById('judulModalKantin').textContent = modeEdit ? 'Edit Kantin' : 'Tambah Kantin';
      document.getElementById('kantinId').value = modeEdit ? (tombol.dataset.id || '') : '';
      document.getElementById('kantinName').value = modeEdit ? (tombol.dataset.name || '') : '';
      document.getElementById('kantinLocation').value = modeEdit ? (tombol.dataset.location || '') : '';
      document.getElementById('kantinDescription').value = modeEdit ? (tombol.dataset.description || '') : '';
      document.getElementById('kantinActive').checked = modeEdit ? (tombol.dataset.active === '1') : true;
    });
  });
</script>

<?php include '../../components/layout_admin_bottom.php'; ?>

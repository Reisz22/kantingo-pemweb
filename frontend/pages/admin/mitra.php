<?php
// Halaman admin: verifikasi dan daftar mitra warung per status
require_once '../../../backend/includes/session.php';

// Guard: hanya admin yang boleh mengakses
wajib_role('admin');

// Ambil daftar mitra berdasarkan masing-masing status
$mitraPending  = getWarungsByStatus('pending');
$mitraApproved = getWarungsByStatus('approved');
$mitraRejected = getWarungsByStatus('rejected');

$judul = 'Kelola Mitra — KantinGO';
$menuAktif = 'mitra';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-mitra">
  <header class="mb-4">
    <h1 id="judul-mitra" class="h4 fw-bold mb-1">Kelola Mitra Warung</h1>
    <p class="text-muted small mb-0">Tinjau pengajuan mitra baru dan lihat status warung terdaftar.</p>
  </header>

  <!-- Navigasi Tab Status Mitra -->
  <ul class="nav nav-pills gap-2 mb-3" id="tabStatusMitra" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active rounded-pill" id="tab-pending-btn" data-bs-toggle="pill" data-bs-target="#tab-pending" type="button" role="tab" aria-controls="tab-pending" aria-selected="true">
        Pending <span class="badge bg-warning text-dark ms-1"><?= count($mitraPending) ?></span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link rounded-pill" id="tab-approved-btn" data-bs-toggle="pill" data-bs-target="#tab-approved" type="button" role="tab" aria-controls="tab-approved" aria-selected="false">
        Disetujui <span class="badge bg-success ms-1"><?= count($mitraApproved) ?></span>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link rounded-pill" id="tab-rejected-btn" data-bs-toggle="pill" data-bs-target="#tab-rejected" type="button" role="tab" aria-controls="tab-rejected" aria-selected="false">
        Ditolak <span class="badge bg-danger ms-1"><?= count($mitraRejected) ?></span>
      </button>
    </li>
  </ul>

  <div class="tab-content" id="tabStatusMitraContent">
    <!-- Tab Pending -->
    <div class="tab-pane fade show active" id="tab-pending" role="tabpanel" aria-labelledby="tab-pending-btn">
      <?php if (empty($mitraPending)): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body text-center text-muted py-5">
            <i class="bi bi-check2-circle fs-1 d-block mb-2" aria-hidden="true"></i>
            Tidak ada pengajuan mitra yang menunggu persetujuan.
          </div>
        </div>
      <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Warung</th>
                  <th>Pemilik</th>
                  <th>Kantin</th>
                  <th>Jam Buka</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($mitraPending as $item): ?>
                  <tr>
                    <td>
                      <div class="fw-semibold"><?= e($item['name']) ?></div>
                      <?php if (!empty($item['description'])): ?>
                        <div class="small text-muted"><?= e($item['description']) ?></div>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div><?= e($item['owner_name'] ?? '-') ?></div>
                      <div class="small text-muted"><?= e($item['owner_email'] ?? '-') ?></div>
                    </td>
                    <td><?= e($item['canteen_name'] ?? '-') ?></td>
                    <td class="small"><?= e($item['opening_hours'] ?? '-') ?></td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-2">
                        <!-- Form Setujui Mitra -->
                        <form method="post" action="<?= e(BASE_URL . 'backend/proses/mitra_setujui.php') ?>" class="m-0">
                          <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                          <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                            <i class="bi bi-check-lg me-1"></i>Setujui
                          </button>
                        </form>

                        <!-- Tombol Buka Modal Tolak -->
                        <button type="button"
                                class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-tolak-mitra"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTolakMitra"
                                data-id="<?= (int) $item['id'] ?>"
                                data-nama="<?= e($item['name']) ?>">
                          <i class="bi bi-x-lg me-1"></i>Tolak
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Tab Disetujui -->
    <div class="tab-pane fade" id="tab-approved" role="tabpanel" aria-labelledby="tab-approved-btn">
      <?php if (empty($mitraApproved)): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body text-center text-muted py-5">Belum ada mitra yang disetujui.</div>
        </div>
      <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Warung</th>
                  <th>Pemilik</th>
                  <th>Kantin</th>
                  <th>Status Operasional</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($mitraApproved as $item): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($item['name']) ?></td>
                    <td>
                      <div><?= e($item['owner_name'] ?? '-') ?></div>
                      <div class="small text-muted"><?= e($item['owner_email'] ?? '-') ?></div>
                    </td>
                    <td><?= e($item['canteen_name'] ?? '-') ?></td>
                    <td>
                      <?php if (!empty($item['is_open'])): ?>
                        <span class="badge bg-success rounded-pill">Buka</span>
                      <?php else: ?>
                        <span class="badge bg-secondary rounded-pill">Tutup</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Tab Ditolak -->
    <div class="tab-pane fade" id="tab-rejected" role="tabpanel" aria-labelledby="tab-rejected-btn">
      <?php if (empty($mitraRejected)): ?>
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body text-center text-muted py-5">Belum ada mitra yang ditolak.</div>
        </div>
      <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Warung</th>
                  <th>Pemilik</th>
                  <th>Kantin</th>
                  <th>Alasan Penolakan</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($mitraRejected as $item): ?>
                  <tr>
                    <td class="fw-semibold"><?= e($item['name']) ?></td>
                    <td>
                      <div><?= e($item['owner_name'] ?? '-') ?></div>
                      <div class="small text-muted"><?= e($item['owner_email'] ?? '-') ?></div>
                    </td>
                    <td><?= e($item['canteen_name'] ?? '-') ?></td>
                    <td class="small text-danger"><?= e($item['rejection_reason'] ?? '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Modal Alasan Penolakan Mitra -->
<div class="modal fade" id="modalTolakMitra" tabindex="-1" aria-labelledby="judulModalTolak" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <form method="post" action="<?= e(BASE_URL . 'backend/proses/mitra_tolak.php') ?>" class="needs-validation" novalidate>
        <div class="modal-header border-0 pb-0">
          <h2 class="modal-title h5 fw-bold" id="judulModalTolak">Tolak Pengajuan Mitra</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="tolakMitraId" value="">
          <p class="small text-muted mb-3">
            Anda akan menolak pengajuan warung <strong id="tolakMitraNama">-</strong>.
          </p>
          <div class="mb-2">
            <label for="tolakAlasan" class="form-label fw-semibold">Alasan Penolakan</label>
            <textarea class="form-control rounded-3" id="tolakAlasan" name="rejection_reason" rows="3" placeholder="Tuliskan alasan penolakan yang jelas..." required></textarea>
            <div class="invalid-feedback">Alasan penolakan wajib diisi.</div>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger rounded-pill px-4">Tolak Mitra</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Isi data warung ke modal tolak saat modal dibuka
  document.addEventListener('DOMContentLoaded', function () {
    const modalTolak = document.getElementById('modalTolakMitra');
    if (!modalTolak) return;

    modalTolak.addEventListener('show.bs.modal', function (event) {
      const tombol = event.relatedTarget;
      if (!tombol) return;
      document.getElementById('tolakMitraId').value = tombol.dataset.id || '';
      document.getElementById('tolakMitraNama').textContent = tombol.dataset.nama || '-';
      document.getElementById('tolakAlasan').value = '';
    });
  });
</script>

<?php include '../../components/layout_admin_bottom.php'; ?>

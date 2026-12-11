<?php
/**
 * Komponen Bintang Rating (Mode Tampil & Mode Input).
 * Variabel yang digunakan:
 * - $ratingNilai : float|int nilai rating 0-5 (wajib di mode tampil, opsional di mode input)
 * - $ratingInput : bool true untuk mode input radio interaktif, false/unset untuk mode tampil
 */
$modeInput   = !empty($ratingInput);
$nilaiRating = (float) ($ratingNilai ?? 0);
?>
<?php if ($modeInput) : ?>
  <style>
    /* Gaya interaktif bintang rating murni CSS tanpa JS tambahan */
    .kg-star-input {
      display: inline-flex;
      flex-direction: row-reverse;
      gap: 0.35rem;
    }
    .kg-star-input input[type="radio"] {
      position: absolute;
      opacity: 0;
      width: 1px;
      height: 1px;
      pointer-events: none;
    }
    .kg-star-input label {
      cursor: pointer;
      font-size: 1.75rem;
      color: #ced4da;
      transition: color 0.15s ease, transform 0.15s ease;
    }
    .kg-star-input label:hover,
    .kg-star-input label:hover ~ label,
    .kg-star-input input[type="radio"]:checked ~ label {
      color: #ffc107;
    }
    .kg-star-input label:hover {
      transform: scale(1.1);
    }
  </style>
  <?php $nilaiTerpilih = (int) round($nilaiRating); ?>
  <div class="kg-star-input" role="radiogroup" aria-label="Pilih rating bintang">
    <?php for ($i = 5; $i >= 1; $i--) : ?>
      <?php $idBintang = 'kgBintang' . $i; ?>
      <input type="radio"
             id="<?= e($idBintang) ?>"
             name="rating"
             value="<?= e((string) $i) ?>"
             <?= $nilaiTerpilih === $i ? 'checked' : '' ?>
             <?= $i === 5 ? 'required' : '' ?>>
      <label for="<?= e($idBintang) ?>" title="<?= e((string) $i) ?> bintang">
        <i class="bi bi-star-fill" aria-hidden="true"></i>
        <span class="visually-hidden"><?= e((string) $i) ?> bintang</span>
      </label>
    <?php endfor; ?>
  </div>
<?php else : ?>
  <span class="d-inline-flex align-items-center gap-1 text-warning"
        aria-label="Rating <?= e(number_format($nilaiRating, 1)) ?> dari 5">
    <?php for ($i = 1; $i <= 5; $i++) : ?>
      <?php if ($nilaiRating >= $i) : ?>
        <i class="bi bi-star-fill" aria-hidden="true"></i>
      <?php elseif ($nilaiRating >= ($i - 0.5)) : ?>
        <i class="bi bi-star-half" aria-hidden="true"></i>
      <?php else : ?>
        <i class="bi bi-star text-secondary opacity-50" aria-hidden="true"></i>
      <?php endif; ?>
    <?php endfor; ?>
  </span>
<?php endif; ?>

<?php
/**
 * Komponen stepper jumlah (+/-) yang terhubung dengan initStepper() di app.js.
 * Variabel input opsional: $stepperName, $stepperValue, $stepperMin, $stepperMax.
 */
$namaInput  = $stepperName ?? 'qty';
$nilaiMin   = isset($stepperMin) ? (int) $stepperMin : 1;
$nilaiMax   = isset($stepperMax) ? (int) $stepperMax : 20;
$nilaiAwal  = isset($stepperValue) ? (int) $stepperValue : $nilaiMin;
$nilaiAwal  = max($nilaiMin, min($nilaiMax, $nilaiAwal));
?>
<div class="input-group input-group-sm qty-stepper" style="width: 7.5rem;">
  <button type="button"
          class="btn btn-outline-secondary"
          data-aksi="kurang"
          aria-label="Kurangi jumlah">
    <i class="bi bi-dash"></i>
  </button>
  <input type="number"
         class="form-control text-center qty-input"
         name="<?= e($namaInput) ?>"
         value="<?= e((string) $nilaiAwal) ?>"
         min="<?= e((string) $nilaiMin) ?>"
         max="<?= e((string) $nilaiMax) ?>"
         aria-label="Jumlah">
  <button type="button"
          class="btn btn-outline-secondary"
          data-aksi="tambah"
          aria-label="Tambah jumlah">
    <i class="bi bi-plus"></i>
  </button>
</div>

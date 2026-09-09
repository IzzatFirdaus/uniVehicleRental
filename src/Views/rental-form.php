<?php
// src/Views/rental-form.php
// Template for the applicant-facing rental form.
// Inherits $data from RentalFormController::show() / submit() failure path.

declare(strict_types=1);

/** @var array $data */
/** @var array $errors */

$e = fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$value = static function (string $key, string $default = '') use ($data, $e): string {
          $raw = $data[$key] ?? $default;
          return $e(is_scalar($raw) ? (string) $raw : $default);
};
$error = static function (string $key) use ($errors, $e): string {
          if (empty($errors[$key])) {
                    return '';
          }
          return '<p class="field-error" id="' . $e($key) . '-error" role="alert">' . $e((string) $errors[$key]) . '</p>';
};
$hasError = static fn(string $key): string => empty($errors[$key]) ? '' : ' has-error';
?>
<div class="form-intro">
     <p class="eyebrow">Borang BPKen. PPII/06</p>
     <h1>Permohonan sewaan kenderaan rasmi UiTM</h1>
     <p>Lengkapkan Bahagian A dan B. Bahagian C dikhaskan untuk kegunaan pejabat.</p>
</div>

<?php if (!empty($flash['reference_no'])): ?>
     <div class="alert alert-success" role="status" aria-live="polite">
          Permohonan anda telah berjaya dihantar. No. Rujukan: <strong><?= $e($flash['reference_no']) ?></strong>
     </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
     <div class="alert alert-danger" role="alert" aria-live="assertive">
          Sila semak medan yang ditandakan sebelum menghantar borang.
     </div>
<?php endif; ?>

<form id="rentalForm" class="rental-form" method="post" action="form.php" novalidate>
     <input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">
     <input type="hidden" name="submission_nonce" value="<?= $e($_SESSION['submission_nonce'] ?? '') ?>">
     <fieldset>
          <legend>A. Butiran permohonan</legend>
          <div class="field-grid field-grid--two">
               <div class="field-group field-group--full<?= $hasError('vehicleType') ?>">
                    <span class="field-label">Jenis kenderaan <span aria-hidden="true">*</span></span>
                    <div class="choice-row">
                         <?php foreach (['Bas', 'Lori'] as $vehicle): ?>
                              <label class="choice">
                                   <input type="radio" name="vehicleType" value="<?= $e($vehicle) ?>" required <?= (($data['vehicleType'] ?? '') === $vehicle) ? 'checked' : '' ?>>
                                   <?= $e($vehicle) ?>
                              </label>
                         <?php endforeach; ?>
                    </div>
                    <?= $error('vehicleType') ?>
               </div>
               <div class="field-group">
                    <label for="registrationNumber">No. pendaftaran kenderaan</label>
                    <input id="registrationNumber" name="registrationNumber" type="text" maxlength="20" value="<?= $value('registrationNumber') ?>">
               </div>
               <div class="field-group<?= $hasError('namaPemohon') ?>">
                    <label for="namaPemohon">Nama pemohon <span aria-hidden="true">*</span></label>
                    <input id="namaPemohon" name="namaPemohon" type="text" maxlength="150" required value="<?= $value('namaPemohon') ?>" aria-describedby="namaPemohon-error">
                    <?= $error('namaPemohon') ?>
               </div>
               <div class="field-group">
                    <label for="jawatan">Jawatan</label>
                    <input id="jawatan" name="jawatan" type="text" maxlength="100" value="<?= $value('jawatan') ?>">
               </div>
               <div class="field-group">
                    <label for="bahagian">Bahagian / fakulti</label>
                    <input id="bahagian" name="bahagian" type="text" maxlength="150" value="<?= $value('bahagian') ?>">
               </div>
               <div class="field-group">
                    <label for="program">Program / aktiviti</label>
                    <input id="program" name="program" type="text" maxlength="255" value="<?= $value('program') ?>">
               </div>
               <div class="field-group<?= $hasError('noPekerja') ?>">
                    <label for="noPekerja">No. pekerja / pelajar / kad pengenalan <span aria-hidden="true">*</span></label>
                    <input id="noPekerja" name="noPekerja" type="text" maxlength="30" required value="<?= $value('noPekerja') ?>" aria-describedby="noPekerja-error">
                    <?= $error('noPekerja') ?>
               </div>
               <div class="field-group<?= $hasError('noTelefon') ?>">
                    <label for="noTelefon">No. telefon / telefon bimbit <span aria-hidden="true">*</span></label>
                    <input id="noTelefon" name="noTelefon" type="tel" maxlength="20" required value="<?= $value('noTelefon') ?>" aria-describedby="noTelefon-error">
                    <?= $error('noTelefon') ?>
               </div>
          </div>
     </fieldset>

     <fieldset>
          <legend>B. Kadar sewaan dan butiran perjalanan</legend>
          <div class="field-grid field-grid--two">
                <div class="field-group<?= $hasError('tarikhSewaan') ?>">
                     <label for="tarikhSewaan">Tarikh mula sewaan <span aria-hidden="true">*</span></label>
                     <input id="tarikhSewaan" name="tarikhSewaan" type="date" required value="<?= $value('tarikhSewaan') ?>" aria-describedby="tarikhSewaan-error">
                     <?= $error('tarikhSewaan') ?>
                </div>
                <div class="field-group<?= $hasError('tarikhKembali') ?>">
                     <label for="tarikhKembali">Tarikh kembali / tamat sewaan</label>
                     <input id="tarikhKembali" name="tarikhKembali" type="date" value="<?= $value('tarikhKembali') ?>" aria-describedby="tarikhKembali-error">
                     <small class="field-hint">Kosongkan jika sewaan untuk sehari sahaja.</small>
                     <?= $error('tarikhKembali') ?>
                </div>
               <div class="field-group<?= $hasError('tempatMenunggu') ?>">
                    <label for="tempatMenunggu">Tempat menunggu <span aria-hidden="true">*</span></label>
                    <input id="tempatMenunggu" name="tempatMenunggu" type="text" maxlength="255" required value="<?= $value('tempatMenunggu') ?>" aria-describedby="tempatMenunggu-error">
                    <?= $error('tempatMenunggu') ?>
               </div>
               <div class="field-group<?= $hasError('masaMula') ?>">
                    <label for="masaMula">Masa mula <span aria-hidden="true">*</span></label>
                    <input id="masaMula" name="masaMula" type="time" required value="<?= $value('masaMula') ?>" aria-describedby="masaMula-error">
                    <?= $error('masaMula') ?>
               </div>
               <div class="field-group<?= $hasError('masaTamat') ?>">
                    <label for="masaTamat">Masa tamat <span aria-hidden="true">*</span></label>
                    <input id="masaTamat" name="masaTamat" type="time" required value="<?= $value('masaTamat') ?>" aria-describedby="masaTamat-error">
                    <?= $error('masaTamat') ?>
               </div>
               <div class="field-group">
                    <label for="masaBertolak">Masa bertolak <span aria-hidden="true">*</span></label>
                    <input id="masaBertolak" name="masaBertolak" type="time" required value="<?= $value('masaBertolak') ?>">
               </div>
               <div class="field-group">
                    <label for="masaBalik">Masa balik <span aria-hidden="true">*</span></label>
                    <input id="masaBalik" name="masaBalik" type="time" required value="<?= $value('masaBalik') ?>">
               </div>
               <div class="field-group field-group--full">
                    <label for="destinasi">Destinasi / alamat <span aria-hidden="true">*</span></label>
                    <textarea id="destinasi" name="destinasi" rows="3" maxlength="1000" required><?= $value('destinasi') ?></textarea>
               </div>
               <div class="field-group field-group--full">
                    <label for="nota">Nota pemohon</label>
                    <textarea id="nota" name="nota" rows="3" maxlength="2000"><?= $value('nota') ?></textarea>
               </div>
               <div class="field-group field-group--full">
                    <label for="tandatangan">Tandatangan pemohon / tarikh</label>
                    <input id="tandatangan" name="tandatangan" type="text" maxlength="150" value="<?= $value('tandatangan') ?>">
               </div>
          </div>
     </fieldset>

     <fieldset class="office-section">
          <legend>C. Untuk kelulusan pejabat</legend>
          <p class="section-note">Medan ini dilengkapkan oleh pihak pejabat berdasarkan perjalanan sebenar dan kadar semasa.</p>
          <div class="field-grid field-grid--two">
                <div class="field-group">
                     <label for="jumlahHari">Jumlah hari (dikira automatik)</label>
                     <input id="jumlahHari" name="jumlahHari" type="number" min="1" step="1" readonly value="<?= $value('jumlahHari', '1') ?>">
                </div>
               <div class="field-group<?= $hasError('jarakSebenar') ?>">
                    <label for="jarakSebenar">Jarak sebenar (KM)</label>
                    <input id="jarakSebenar" name="jarakSebenar" type="number" min="0" step="1" value="<?= $value('jarakSebenar') ?>" aria-describedby="jarakSebenar-error">
                    <?= $error('jarakSebenar') ?>
               </div>
               <div class="field-group<?= $hasError('jamSebenar') ?>">
                    <label for="jamSebenar">Jam sebenar</label>
                    <input id="jamSebenar" name="jamSebenar" type="number" min="0" step="0.5" value="<?= $value('jamSebenar') ?>" aria-describedby="jamSebenar-error">
                    <?= $error('jamSebenar') ?>
               </div>
               <div class="field-group<?= $hasError('hargaDieselSemasa') ?>">
                    <label for="hargaDieselSemasa">Harga semasa diesel (RM / liter)</label>
                    <input id="hargaDieselSemasa" name="hargaDieselSemasa" type="number" min="0" step="0.01" value="<?= $value('hargaDieselSemasa') ?>" aria-describedby="hargaDieselSemasa-error">
                    <?= $error('hargaDieselSemasa') ?>
               </div>
               <div class="field-group">
                    <label for="hargaPetrolSemasa">Harga semasa petrol (RM / liter)</label>
                    <input id="hargaPetrolSemasa" name="hargaPetrolSemasa" type="number" min="0" step="0.01" value="<?= $value('hargaPetrolSemasa') ?>">
               </div>
               <div class="field-group">
                    <label for="tarikhPegawai">Tarikh kelulusan</label>
                    <input id="tarikhPegawai" name="tarikhPegawai" type="date" value="<?= $value('tarikhPegawai') ?>">
               </div>
               <div class="field-group">
                    <label for="namaPemandu1">Nama pemandu 1</label>
                    <input id="namaPemandu1" name="namaPemandu1" type="text" maxlength="150" value="<?= $value('namaPemandu1') ?>">
               </div>
               <div class="field-group">
                    <label for="namaPemandu2">Nama pemandu 2</label>
                    <input id="namaPemandu2" name="namaPemandu2" type="text" maxlength="150" value="<?= $value('namaPemandu2') ?>">
               </div>
               <div class="field-group field-group--full">
                    <label for="ulasanCatatan">Ulasan / catatan pejabat</label>
                    <textarea id="ulasanCatatan" name="ulasanCatatan" rows="3" maxlength="2000"><?= $value('ulasanCatatan') ?></textarea>
               </div>
          </div>
     </fieldset>

     <section class="cost-preview" aria-labelledby="cost-preview-title">
          <div class="section-heading">
               <p class="eyebrow">Anggaran semasa</p>
               <h2 id="cost-preview-title">Pratonton pecahan kos</h2>
          </div>
          <dl class="cost-list">
               <div><dt>Kos penyewaan</dt><dd id="rentalCostPreview">RM 0.00</dd></div>
               <div><dt>Kos penyelenggaraan</dt><dd id="maintenanceCostPreview">RM 0.00</dd></div>
               <div><dt>Kos bahan api</dt><dd id="fuelCostPreview">RM 0.00</dd></div>
               <div class="cost-list__total"><dt>Jumlah keseluruhan</dt><dd id="grandTotalPreview">RM 0.00</dd></div>
          </dl>
          <p class="section-note">Pratonton ini berubah apabila maklumat jam, jarak, harga bahan api dan jumlah hari diisi. Pihak pejabat akan mengesahkan jumlah akhir.</p>
     </section>

     <div class="form-actions">
          <button type="submit" class="button button--primary">Hantar permohonan</button>
     </div>
</form>

<?php require __DIR__ . '/partials/rate-schedule.php'; ?>
<script src="assets/js/cost-calculator.js"></script>
<script src="assets/js/form-validator.js"></script>
<script src="assets/js/form-handler.js"></script>
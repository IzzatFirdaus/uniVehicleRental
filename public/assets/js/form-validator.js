// public/assets/js/form-validator.js
// Client-side validation — UX only. Server-side FormValidator is authoritative.

'use strict';

(function () {
  /**
   * Validate FormData and return { valid: boolean, errors: object }.
   * @param {FormData} formData
   * @returns {{ valid: boolean, errors: Object<string, string> }}
   */
  function validateForm(formData) {
    const errors = {};
    const requiredFields = [
      ['vehicleType', 'Wajib pilih jenis kenderaan.'],
      ['namaPemohon', 'Wajib diisi.'],
      ['noPekerja', 'Wajib diisi.'],
      ['noTelefon', 'Wajib diisi.'],
      ['tarikhSewaan', 'Wajib diisi.'],
      ['tempatMenunggu', 'Wajib diisi.'],
      ['masaMula', 'Wajib diisi.'],
      ['masaTamat', 'Wajib diisi.'],
      ['masaBertolak', 'Wajib diisi.'],
      ['masaBalik', 'Wajib diisi.'],
      ['destinasi', 'Wajib diisi.'],
    ];

    requiredFields.forEach(([name, message]) => {
      const value = formData.get(name);
      if (value === null || String(value).trim() === '') {
        errors[name] = message;
      }
    });

    const rentalDate = String(formData.get('tarikhSewaan') || '');
    if (rentalDate !== '') {
      const today = new Date();
      const todayValue = [today.getFullYear(), String(today.getMonth() + 1).padStart(2, '0'), String(today.getDate()).padStart(2, '0')].join('-');
      if (!/^\d{4}-\d{2}-\d{2}$/.test(rentalDate)) {
        errors.tarikhSewaan = 'Tarikh tidak sah.';
      } else if (rentalDate < todayValue) {
        errors.tarikhSewaan = 'Tarikh sewaan mestilah hari ini atau kemudian.';
      }
    }

    const returnDate = String(formData.get('tarikhKembali') || '').trim();
    if (returnDate !== '') {
      if (!/^\d{4}-\d{2}-\d{2}$/.test(returnDate)) {
        errors.tarikhKembali = 'Tarikh kembali tidak sah.';
      } else if (rentalDate !== '' && returnDate < rentalDate) {
        errors.tarikhKembali = 'Tarikh kembali mestilah sama atau selepas tarikh sewaan.';
      }
    }

    const timeFrom = String(formData.get('masaMula') || '');
    const timeUntil = String(formData.get('masaTamat') || '');
    if (timeFrom !== '' && timeUntil !== '' && timeUntil <= timeFrom) {
      errors.masaTamat = 'Masa tamat mestilah selepas masa mula.';
    }

    ['jarakSebenar', 'jamSebenar', 'hargaPetrolSemasa'].forEach((name) => {
      const value = formData.get(name);
      if (value !== null && String(value).trim() !== '' && (!Number.isFinite(Number(value)) || Number(value) < 0)) {
        errors[name] = 'Nilai mesti berupa nombor bukan negatif.';
      }
    });

    const diesel = formData.get('hargaDieselSemasa');
    if (diesel !== null && String(diesel).trim() !== '' && (!Number.isFinite(Number(diesel)) || Number(diesel) <= 0)) {
      errors.hargaDieselSemasa = 'Harga diesel mestilah melebihi 0.';
    }

    const days = formData.get('jumlahHari');
    if (days !== null && String(days).trim() !== '' && (!/^\d+$/.test(String(days).trim()) || Number(days) < 1)) {
      errors.jumlahHari = 'Jumlah hari mestilah sekurang-kurangnya 1.';
    }

    return { valid: Object.keys(errors).length === 0, errors };
  }

  window.RentalFormValidator = { validateForm };
})();
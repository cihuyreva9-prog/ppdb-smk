(function () {
  const form = document.getElementById('registrationForm');
  const modal = document.getElementById('confirmModal');
  const submitBtn = document.getElementById('submitBtn');
  const confirmBtn = document.getElementById('confirmBtn');
  const summary = document.getElementById('summaryData');
  let submitting = false;

  document.getElementById('menuBtn').addEventListener('click', function () {
    const open = document.getElementById('navLinks').classList.toggle('open');
    this.setAttribute('aria-expanded', String(open));
  });
  document.querySelectorAll('.nav-links a').forEach(function (link) {
    link.addEventListener('click', function () {
      document.getElementById('navLinks').classList.remove('open');
    });
  });

  document.querySelectorAll('input[name="nis"], input[name="no_hp"]').forEach(function (input) {
    input.addEventListener('input', function () {
      this.value = this.value.replace(/[^0-9+\-\s]/g, '');
    });
  });

  function clearErrors() {
    document.querySelectorAll('.error').forEach(function (el) { el.textContent = ''; });
    document.querySelectorAll('.invalid').forEach(function (el) { el.classList.remove('invalid'); });
  }

  function showErrors(errors) {
    clearErrors();
    Object.keys(errors || {}).forEach(function (name) {
      const errorEl = document.querySelector('[data-error="' + name + '"]');
      if (errorEl) errorEl.textContent = errors[name];
      const fields = form.querySelectorAll('[name="' + name + '"]');
      fields.forEach(function (field) { field.classList.add('invalid'); });
    });
  }

  function validate() {
    const data = new FormData(form);
    const errors = {};
    const nama = (data.get('nama_lengkap') || '').trim();
    const nis = (data.get('nis') || '').trim();
    const tempat = (data.get('tempat_lahir') || '').trim();
    const tanggal = data.get('tanggal_lahir') || '';
    const gender = data.get('jenis_kelamin') || '';
    const alamat = (data.get('alamat') || '').trim();
    const sekolah = (data.get('asal_sekolah') || '').trim();
    const hp = (data.get('no_hp') || '').trim();
    const jurusan = data.get('jurusan') || '';

    if (!nama) errors.nama_lengkap = 'Nama lengkap wajib diisi.';
    if (!/^\d{10}$/.test(nis)) errors.nis = 'NIS harus terdiri dari tepat 10 digit.';
    if (!tempat) errors.tempat_lahir = 'Tempat lahir wajib diisi.';
    if (!tanggal) errors.tanggal_lahir = 'Tanggal lahir wajib diisi.';
    if (!gender) errors.jenis_kelamin = 'Pilih jenis kelamin.';
    if (!alamat) errors.alamat = 'Alamat wajib diisi.';
    if (!sekolah) errors.asal_sekolah = 'Asal sekolah wajib diisi.';
    if (!/^[0-9+\-\s]{10,15}$/.test(hp)) errors.no_hp = 'Nomor HP tidak valid.';
    if (!['RPL', 'TKJ'].includes(jurusan)) errors.jurusan = 'Pilih jurusan RPL atau TKJ.';
    return errors;
  }

  function openModal() {
    const data = new FormData(form);
    const items = [
      ['Nama', data.get('nama_lengkap')],
      ['NIS', data.get('nis')],
      ['Tempat lahir', data.get('tempat_lahir')],
      ['Tanggal lahir', data.get('tanggal_lahir')],
      ['Jenis kelamin', data.get('jenis_kelamin')],
      ['Asal sekolah', data.get('asal_sekolah')],
      ['Nomor HP', data.get('no_hp')],
      ['Jurusan', data.get('jurusan')]
    ];
    summary.innerHTML = items.map(function (item) {
      return '<div><dt>' + item[0] + '</dt><dd>' + String(item[1] || '-').replace(/[<>&]/g, '') + '</dd></div>';
    }).join('');
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
  }

  function closeModal() {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
  }

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    const errors = validate();
    if (Object.keys(errors).length) {
      showErrors(errors);
      const first = form.querySelector('.invalid');
      if (first) first.focus();
      return;
    }
    clearErrors();
    openModal();
  });

  document.getElementById('modalClose').addEventListener('click', closeModal);
  document.getElementById('editBtn').addEventListener('click', closeModal);
  modal.addEventListener('click', function (event) {
    if (event.target === modal) closeModal();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeModal();
  });

  function showToast(success, title, message) {
    const toast = document.getElementById('toast');
    toast.style.borderLeftColor = success ? '#21a263' : '#dc4d63';
    document.getElementById('toastIcon').textContent = success ? '\u2713' : '!';
    document.getElementById('toastIcon').style.background = success ? '#e6f7ee' : '#fdebed';
    document.getElementById('toastIcon').style.color = success ? '#21a263' : '#dc4d63';
    document.getElementById('toastTitle').textContent = title;
    document.getElementById('toastMessage').textContent = message;
    toast.classList.add('show');
  }
  document.getElementById('toastClose').addEventListener('click', function () {
    document.getElementById('toast').classList.remove('show');
  });

  confirmBtn.addEventListener('click', async function () {
    if (submitting) return;
    submitting = true;
    confirmBtn.disabled = true;
    confirmBtn.textContent = 'Mengirim...';
    try {
      const response = await fetch('process.php', { method: 'POST', body: new FormData(form) });
      const result = await response.json();
      if (!response.ok || !result.success) {
        showErrors(result.errors || {});
        closeModal();
        showToast(false, 'Pendaftaran gagal', result.message || 'Periksa kembali data Anda.');
        return;
      }
      closeModal();
      form.reset();
      showToast(true, 'Pendaftaran berhasil', 'Nomor registrasi #' + String(result.data.id).padStart(5, '0'));
      setTimeout(function () { window.scrollTo({ top: 0, behavior: 'smooth' }); }, 1400);
    } catch (error) {
      closeModal();
      showToast(false, 'Gagal terhubung', 'Pastikan Apache dan MySQL sudah berjalan.');
    } finally {
      submitting = false;
      confirmBtn.disabled = false;
      confirmBtn.textContent = 'Kirim Pendaftaran';
    }
  });
})();

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('registrationForm');
  if (!form) return;
  const modalElement = document.getElementById('confirmModal');
  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
  const fields = ['nama_lengkap', 'nisn', 'asal_sekolah', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp', 'jurusan'];
  const labels = { nama_lengkap: 'Nama lengkap', nisn: 'NISN', asal_sekolah: 'Asal sekolah', tempat_lahir: 'Tempat lahir', tanggal_lahir: 'Tanggal lahir', jenis_kelamin: 'Jenis kelamin', alamat: 'Alamat', no_hp: 'Nomor HP', jurusan: 'Pilihan jurusan' };
  const name = document.getElementById('nama_lengkap');
  const nisn = document.getElementById('nisn');
  const phone = document.getElementById('no_hp');
  const major = document.getElementById('jurusan');
  const setHint = (id, message, valid) => {
    const hint = document.getElementById(id);
    if (!hint) return;
    hint.textContent = message;
    hint.classList.toggle('hint-valid', Boolean(valid));
  };
  const updateNisn = () => {
    const ok = /^\d{10}$/.test(nisn.value);
    setHint('nisnHint', nisn.value.length ? (ok ? 'NISN sudah berjumlah 10 digit.' : `${nisn.value.length}/10 digit — periksa kembali.`) : 'Masukkan tepat 10 angka.', ok);
  };
  const updatePhone = () => {
    const ok = /^\d{10,15}$/.test(phone.value);
    setHint('phoneHint', phone.value.length ? (ok ? 'Nomor HP siap digunakan.' : 'Gunakan 10–15 angka tanpa spasi.') : 'Masukkan angka saja, 10–15 digit.', ok);
  };
  const showSummary = () => {
    const summary = document.getElementById('summaryList');
    summary.replaceChildren();
    const values = Object.fromEntries(fields.map(id => [id, document.getElementById(id).value.trim()]));
    values.jenis_kelamin = form.querySelector('input[name="jenis_kelamin"]:checked')?.value || '';
    fields.concat('jenis_kelamin').forEach(id => {
      const row = document.createElement('div');
      row.className = 'summary-row';
      const dt = document.createElement('dt'); dt.textContent = labels[id];
      const dd = document.createElement('dd'); dd.textContent = values[id] || '—';
      row.append(dt, dd); summary.append(row);
    });
  };
  name.addEventListener('input', () => {
    const clean = name.value.trim();
    setHint('nameHint', clean ? `Nama terisi: ${clean.length} karakter.` : 'Gunakan nama lengkap sesuai dokumen resmi.', Boolean(clean));
  });
  nisn.addEventListener('input', () => { nisn.value = nisn.value.replace(/\D/g, '').slice(0, 10); updateNisn(); });
  nisn.addEventListener('keyup', updateNisn);
  phone.addEventListener('input', () => { phone.value = phone.value.replace(/\D/g, '').slice(0, 15); updatePhone(); });
  major.addEventListener('change', () => {
    const nameText = major.options[major.selectedIndex]?.text || 'Pilih jurusan yang paling kamu minati.';
    setHint('majorHint', major.value ? `Pilihanmu: ${nameText}` : nameText, Boolean(major.value));
  });
  form.addEventListener('submit', event => {
    event.preventDefault();
    if (!form.checkValidity()) { form.reportValidity(); return; }
    if (!/^\d{10}$/.test(nisn.value)) { nisn.setCustomValidity('NISN harus tepat 10 digit.'); nisn.reportValidity(); nisn.setCustomValidity(''); return; }
    if (!/^\d{10,15}$/.test(phone.value)) { phone.setCustomValidity('Nomor HP harus 10–15 digit.'); phone.reportValidity(); phone.setCustomValidity(''); return; }
    showSummary(); modal.show();
  });
  document.getElementById('confirmSubmit').addEventListener('click', () => {
    const submitButton = document.getElementById('confirmSubmit');
    submitButton.disabled = true; submitButton.textContent = 'Mengirim…';
    modal.hide(); form.submit();
  });
  document.querySelectorAll('[data-major]').forEach(link => link.addEventListener('click', () => {
    major.value = link.dataset.major;
    major.dispatchEvent(new Event('change', { bubbles: true }));
  }));
  document.querySelectorAll('a[href^="#"]').forEach(link => link.addEventListener('click', event => {
    const target = document.querySelector(link.getAttribute('href'));
    if (target) { event.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); history.replaceState(null, '', link.getAttribute('href')); }
  }));
  updateNisn(); updatePhone();
});

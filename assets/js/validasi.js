(function () {
    'use strict';

    const form = document.getElementById('formPendaftaran');
    if (!form) return;

    const namaInput = document.getElementById('nama_lengkap');
    const namaFeedback = document.getElementById('namaFeedback');
    const namaCount = document.getElementById('namaCount');

    const nisnInput = document.getElementById('nisn');
    const nisnBadge = document.getElementById('nisnBadge');

    const tempatInput = document.getElementById('tempat_lahir');
    const tanggalInput = document.getElementById('tanggal_lahir');
    const alamatInput = document.getElementById('alamat');
    const asalInput = document.getElementById('asal_sekolah');

    const noHpInput = document.getElementById('no_hp');
    const noHpFeedback = document.getElementById('noHpFeedback');

    const jurusanSelect = document.getElementById('jurusan');
    const jurusanInfo = document.getElementById('jurusanInfo');
    const jurusanInfoTitle = document.getElementById('jurusanInfoTitle');
    const jurusanInfoDesc = document.getElementById('jurusanInfoDesc');

    const progressBar = document.getElementById('formProgressBar');
    const progressText = document.getElementById('formProgressText');

    const clientErrorAlert = document.getElementById('clientErrorAlert');
    const clientErrorList = document.getElementById('clientErrorList');

    const btnKonfirmasi = document.getElementById('btnKonfirmasi');
    const btnKirimFinal = document.getElementById('btnKirimFinal');
    const modalElement = document.getElementById('modalKonfirmasi');
    const modalKonfirmasi = new bootstrap.Modal(modalElement);

    const jurusanData = {
        RPL: {
            title: 'Rekayasa Perangkat Lunak (RPL)',
            desc: 'Fokus kurikulum: Pemrograman Web, Aplikasi Mobile, Basis Data, dan UI/UX. Prospek karier: Web Developer, Mobile App Developer, Software Tester, Database Administrator.'
        },
        TKJ: {
            title: 'Teknik Komputer dan Jaringan (TKJ)',
            desc: 'Fokus kurikulum: Perakitan Komputer, Routing & Switching, Administrasi Server Linux, dan Keamanan Jaringan. Prospek karier: Network Engineer, System Administrator, IT Support.'
        }
    };

    function updateProgress() {
        let validCount = 0;
        const nama = namaInput.value.trim();
        const nisn = nisnInput.value.trim();
        const tempat = tempatInput.value.trim();
        const tanggal = tanggalInput.value.trim();
        const jkChecked = document.querySelector('input[name="jenis_kelamin"]:checked');
        const alamat = alamatInput.value.trim();
        const asal = asalInput.value.trim();
        const noHp = noHpInput.value.trim();
        const jurusan = jurusanSelect.value.trim();

        if (nama !== '' && /^[a-zA-Z\s.,']+$/.test(nama)) validCount++;
        if (/^[0-9]{10}$/.test(nisn)) validCount++;
        if (tempat !== '') validCount++;
        if (tanggal !== '') validCount++;
        if (jkChecked) validCount++;
        if (alamat !== '') validCount++;
        if (asal !== '') validCount++;
        if (/^[0-9]{10,15}$/.test(noHp)) validCount++;
        if (jurusan === 'RPL' || jurusan === 'TKJ') validCount++;

        const percent = Math.round((validCount / 9) * 100);
        if (progressBar && progressText) {
            progressBar.style.width = percent + '%';
            progressBar.setAttribute('aria-valuenow', String(percent));
            progressText.textContent = percent + '% (' + validCount + '/9 field valid)';
            if (percent === 100) {
                progressBar.classList.remove('bg-primary');
                progressBar.classList.add('bg-success');
            } else {
                progressBar.classList.remove('bg-success');
                progressBar.classList.add('bg-primary');
            }
        }
    }

    function updateNisnBadge() {
        const len = nisnInput.value.trim().length;
        nisnBadge.textContent = len + ' / 10 digit';
        nisnBadge.classList.remove('bg-danger', 'bg-warning', 'bg-success', 'text-white', 'text-dark');
        if (len === 10) {
            nisnBadge.classList.add('bg-success', 'text-white');
        } else if (len > 0) {
            nisnBadge.classList.add('bg-warning', 'text-dark');
        } else {
            nisnBadge.classList.add('bg-danger', 'text-white');
        }
    }

    function updateNoHpFeedback() {
        const len = noHpInput.value.trim().length;
        if (len === 0) {
            noHpFeedback.textContent = 'Masukkan 10-15 digit angka.';
            noHpFeedback.className = 'text-muted';
        } else if (len >= 10 && len <= 15) {
            noHpFeedback.textContent = 'Nomor HP valid (' + len + ' digit).';
            noHpFeedback.className = 'text-success fw-semibold';
        } else {
            noHpFeedback.textContent = 'Nomor HP harus 10-15 digit (saat ini ' + len + ' digit).';
            noHpFeedback.className = 'text-danger fw-semibold';
        }
    }

    function updateJurusanInfo() {
        const val = jurusanSelect.value.trim();
        if (jurusanData[val]) {
            jurusanInfoTitle.textContent = jurusanData[val].title;
            jurusanInfoDesc.textContent = jurusanData[val].desc;
            jurusanInfo.classList.remove('d-none');
        } else {
            jurusanInfo.classList.add('d-none');
        }
    }

    function validateForm() {
        const errors = [];
        let firstInvalid = null;

        const nama = namaInput.value.trim();
        const nisn = nisnInput.value.trim();
        const tempat = tempatInput.value.trim();
        const tanggal = tanggalInput.value.trim();
        const jkChecked = document.querySelector('input[name="jenis_kelamin"]:checked');
        const alamat = alamatInput.value.trim();
        const asal = asalInput.value.trim();
        const noHp = noHpInput.value.trim();
        const jurusan = jurusanSelect.value.trim();

        if (nama === '') {
            errors.push('Nama Lengkap wajib diisi.');
            firstInvalid = firstInvalid || namaInput;
        } else if (!/^[a-zA-Z\s.,']+$/.test(nama)) {
            errors.push('Nama Lengkap hanya boleh berisi huruf, spasi, titik, koma, atau apostrof.');
            firstInvalid = firstInvalid || namaInput;
        }

        if (!/^[0-9]{10}$/.test(nisn)) {
            errors.push('NISN wajib diisi tepat 10 digit angka.');
            firstInvalid = firstInvalid || nisnInput;
        }

        if (tempat === '') {
            errors.push('Tempat Lahir wajib diisi.');
            firstInvalid = firstInvalid || tempatInput;
        }

        if (tanggal === '') {
            errors.push('Tanggal Lahir wajib diisi.');
            firstInvalid = firstInvalid || tanggalInput;
        }

        if (!jkChecked) {
            errors.push('Jenis Kelamin wajib dipilih.');
            firstInvalid = firstInvalid || document.getElementById('jk_laki');
        }

        if (alamat === '') {
            errors.push('Alamat Lengkap wajib diisi.');
            firstInvalid = firstInvalid || alamatInput;
        }

        if (asal === '') {
            errors.push('Asal Sekolah wajib diisi.');
            firstInvalid = firstInvalid || asalInput;
        }

        if (!/^[0-9]{10,15}$/.test(noHp)) {
            errors.push('Nomor HP wajib diisi 10-15 digit angka.');
            firstInvalid = firstInvalid || noHpInput;
        }

        if (jurusan !== 'RPL' && jurusan !== 'TKJ') {
            errors.push('Pilihan Jurusan wajib dipilih (RPL atau TKJ).');
            firstInvalid = firstInvalid || jurusanSelect;
        }

        return { errors, firstInvalid };
    }

    function showClientErrors(errors, firstInvalid) {
        clientErrorList.innerHTML = '';
        errors.forEach(function (err) {
            const li = document.createElement('li');
            li.textContent = err;
            clientErrorList.appendChild(li);
        });
        clientErrorAlert.classList.remove('d-none');
        if (firstInvalid && typeof firstInvalid.focus === 'function') {
            firstInvalid.focus();
        }
        clientErrorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function hideClientErrors() {
        clientErrorAlert.classList.add('d-none');
        clientErrorList.innerHTML = '';
    }

    // EVENT 1: oninput (nama_lengkap, nisn, no_hp)
    namaInput.oninput = function () {
        const val = namaInput.value.trim();
        namaCount.textContent = val.length + ' karakter';
        if (val.length === 0) {
            namaFeedback.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Nama lengkap tidak boleh kosong.';
            namaFeedback.className = 'text-danger fw-semibold';
        } else if (!/^[a-zA-Z\s.,']+$/.test(val)) {
            namaFeedback.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Hanya boleh huruf, spasi, titik, koma, atau apostrof.';
            namaFeedback.className = 'text-danger fw-semibold';
        } else {
            namaFeedback.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Format nama valid.';
            namaFeedback.className = 'text-success fw-semibold';
        }
        updateProgress();
    };

    nisnInput.oninput = function () {
        nisnInput.value = nisnInput.value.replace(/[^0-9]/g, '');
        updateNisnBadge();
        updateProgress();
    };

    noHpInput.oninput = function () {
        noHpInput.value = noHpInput.value.replace(/[^0-9]/g, '');
        updateNoHpFeedback();
        updateProgress();
    };

    // EVENT 2: onkeyup (nisn & no_hp)
    nisnInput.onkeyup = function () {
        updateNisnBadge();
        updateProgress();
    };

    noHpInput.onkeyup = function () {
        updateNoHpFeedback();
        updateProgress();
    };

    // EVENT 3: onchange (jurusan)
    jurusanSelect.onchange = function () {
        updateJurusanInfo();
        updateProgress();
    };

    // Update progress untuk field lainnya
    [tempatInput, tanggalInput, alamatInput, asalInput].forEach(function (el) {
        el.addEventListener('input', updateProgress);
    });
    document.querySelectorAll('input[name="jenis_kelamin"]').forEach(function (radio) {
        radio.addEventListener('change', updateProgress);
    });

    // EVENT 4: onclick (Tombol Konfirmasi Pendaftaran -> Bootstrap Modal)
    btnKonfirmasi.onclick = function () {
        const { errors, firstInvalid } = validateForm();
        if (errors.length > 0) {
            showClientErrors(errors, firstInvalid);
            return;
        }
        hideClientErrors();

        const jkChecked = document.querySelector('input[name="jenis_kelamin"]:checked');

        document.getElementById('modalNama').textContent = namaInput.value.trim();
        document.getElementById('modalNisn').textContent = nisnInput.value.trim();
        document.getElementById('modalTtl').textContent = tempatInput.value.trim() + ', ' + tanggalInput.value.trim();
        document.getElementById('modalJk').textContent = jkChecked ? jkChecked.value : '';
        document.getElementById('modalAlamat').textContent = alamatInput.value.trim();
        document.getElementById('modalAsal').textContent = asalInput.value.trim();
        document.getElementById('modalHp').textContent = noHpInput.value.trim();
        document.getElementById('modalJurusan').textContent = jurusanSelect.value.trim();

        modalKonfirmasi.show();
    };

    btnKirimFinal.onclick = function () {
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    };

    // EVENT 5: onsubmit (Validasi akhir sebelum submit)
    form.onsubmit = function (event) {
        const { errors, firstInvalid } = validateForm();
        if (errors.length > 0) {
            event.preventDefault();
            showClientErrors(errors, firstInvalid);
        }
    };

    // Inisialisasi awal
    updateNisnBadge();
    updateNoHpFeedback();
    updateJurusanInfo();
    updateProgress();
})();

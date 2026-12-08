(() => {
  const FILTER_SCROLL_KEY = 'siklinik_filter_scroll_y_v2';

  // Hindari animasi scroll saat posisi halaman dipulihkan setelah filter GET.
  try {
    if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
  } catch (error) {
    // Lanjutkan tanpa pemulihan native bila browser membatasi history API.
  }

  const restoreFilterScroll = () => {
    let savedScroll = null;
    try {
      savedScroll = sessionStorage.getItem(FILTER_SCROLL_KEY);
      if (savedScroll !== null) sessionStorage.removeItem(FILTER_SCROLL_KEY);
    } catch (error) {
      return;
    }

    if (savedScroll === null) return;
    const scrollY = Number(savedScroll);
    if (!Number.isFinite(scrollY) || scrollY < 0) return;

    document.documentElement.style.scrollBehavior = 'auto';
    document.body.style.scrollBehavior = 'auto';
    window.scrollTo(0, scrollY);
    requestAnimationFrame(() => window.scrollTo(0, scrollY));
  };

  const rememberFilterScroll = () => {
    try {
      sessionStorage.setItem(FILTER_SCROLL_KEY, String(window.scrollY));
    } catch (error) {
      // Filter tetap berfungsi jika sessionStorage tidak tersedia.
    }
  };

  // Pulihkan scroll segera setelah dokumen siap ditampilkan.
  if (document.readyState === 'complete') {
    restoreFilterScroll();
  } else {
    window.addEventListener('load', restoreFilterScroll, { once: true });
  }

  document.querySelectorAll('[data-preserve-scroll]').forEach((form) => {
    form.addEventListener('submit', rememberFilterScroll);
  });

  // Dashboard: terapkan periode laporan otomatis ketika bulan/tahun berubah.
  // Form memakai GET agar URL menyimpan periode aktif dan seluruh query server
  // (ringkasan bulanan, kinerja dokter, tren tahunan) dihitung ulang sesuai pilihan.
  document.querySelectorAll('[data-auto-dashboard-period]').forEach((form) => {
    const monthInput = form.querySelector('input[name="bulan"]');
    if (!monthInput) return;

    monthInput.addEventListener('change', () => {
      if (!/^\d{4}-(0[1-9]|1[0-2])$/.test(monthInput.value)) return;
      const pageInput = form.querySelector('input[name="page"]');
      if (pageInput) pageInput.value = 'dashboard';
      // Handler data-preserve-scroll pada form menyimpan posisi sebelum reload.
      form.requestSubmit();
    });
  });

  // Filter dropdown spesialis dokter: langsung submit saat pilihan berubah.
  document.querySelectorAll('[data-auto-submit-filter]').forEach((select) => {
    select.addEventListener('change', () => {
      const form = select.form;
      if (!form) return;
      const pageInput = form.querySelector('input[name="halaman"]');
      if (pageInput) pageInput.value = '1';
      rememberFilterScroll();
      form.requestSubmit();
    });
  });

  // Filter kunjungan: pencarian teks memakai debounce, bulan langsung diterapkan.
  document.querySelectorAll('[data-auto-filter-form]').forEach((form) => {
    let searchTimer = null;
    const submitFilters = () => {
      const pageInput = form.querySelector('input[name="halaman"]');
      if (pageInput) pageInput.value = '1';
      rememberFilterScroll();
      form.requestSubmit();
    };

    form.querySelectorAll('[data-auto-filter-text]').forEach((input) => {
      input.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(submitFilters, 450);
      });
    });

    // Filter select (misalnya usia pasien) diterapkan langsung saat pilihan berubah.
    // Batalkan debounce pencarian yang mungkin masih menunggu agar tidak terjadi reload ganda.
    form.querySelectorAll('[data-auto-filter-select]').forEach((select) => {
      select.addEventListener('change', () => {
        window.clearTimeout(searchTimer);
        submitFilters();
      });
    });

    const monthSelect = form.querySelector('[data-month-select]');
    const yearSelect = form.querySelector('[data-year-select]');
    const combinedMonthInput = form.querySelector('input[name="bulan"]');

    // Dropdown bulan dan tahun digabung menjadi nilai YYYY-MM untuk filter SQL.
    // Tahun mengikuti TANGGAL_ACUAN; pengguna dapat menggantinya kapan saja.
    const applyMonthYear = () => {
      if (!monthSelect || !yearSelect || !combinedMonthInput) return;
      const previousValue = combinedMonthInput.value;
      const nextValue = monthSelect.value && yearSelect.value
        ? `${yearSelect.value}-${monthSelect.value}`
        : '';

      if (nextValue === previousValue) return;
      combinedMonthInput.value = nextValue;

      // Jika bulan dipilih, terapkan langsung. Jika bulan dikosongkan,
      // hapus filter bulan dan tampilkan kembali seluruh kunjungan.
      if (nextValue !== '' || previousValue !== '') {
        window.clearTimeout(searchTimer);
        submitFilters();
      }
    };

    monthSelect?.addEventListener('change', applyMonthYear);
    yearSelect?.addEventListener('change', applyMonthYear);
  });

  document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('click', (event) => {
      const message = element.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
      if (!window.confirm(message)) event.preventDefault();
    });
  });
})();

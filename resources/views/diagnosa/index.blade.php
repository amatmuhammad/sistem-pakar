@extends('layouts.app')

@section('content')
<div class="container-xxl container-p-y">

    <h4 class="fw-bold mb-4">Diagnosa Hama & Penyakit Jagung</h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Diagnosis Hama & Penyakit Jagung Metode CBR & CF</h5>

            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-md"
                        data-bs-toggle="modal"
                        data-bs-target="#modalDiagnosa">
                    <i class="bx bx-search"></i> Mulai Diagnosa
                </button>

                <form action="{{ route('diagnosa.clear-session') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-md">
                        <i class="bx bx-trash me-1"></i> Bersihkan Hasil Diagnosa
                    </button>
                </form>
            </div>
        </div>

        <div class="card-body">
            @if(session('hasil_cbr') || session('hasil_cf'))
                @php
                    $cbr = session('hasil_cbr');
                    $cf = session('hasil_cf');

                    // Label hasil: "Hama Terdeteksi" atau "Penyakit Terdeteksi"
                    $labelCbr = ($cbr && strtolower((string) $cbr->penyakit->jenis) === 'hama')
                        ? 'Hama Terdeteksi'
                        : 'Penyakit Terdeteksi';
                    $labelCf = ($cf && strtolower((string) $cf->penyakit->jenis) === 'hama')
                        ? 'Hama Terdeteksi'
                        : 'Penyakit Terdeteksi';
                @endphp

                <div class="row g-4">
                    {{-- ================= HASIL METODE CBR ================= --}}
                    <div class="col-lg-6">
                        <div class="card border shadow-none mb-0">
                            <div class="card-header bg-label-success d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-success"><i class="bx bx-check-double me-1"></i> Hasil Metode CBR</h5>
                                <small class="text-muted">{{ date('d M Y, H:i') }}</small>
                            </div>
                            <div class="card-body pt-4">
                                @if($cbr)
                                    <div class="mb-3">
                                        <label class="text-muted small text-uppercase fw-semibold">{{ $labelCbr }}</label>
                                        <h3 class="text-primary mt-1">{{ $cbr->penyakit->nama_penyakit }}</h3>
                                    </div>

                                    <div class="mb-3">
                                        <label class="text-muted small text-uppercase fw-semibold">Tingkat Kepercayaan (Similarity)</label>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <div class="progress w-100" style="height: 10px;">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: {{ $cbr->similarity_final * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold text-success">{{ number_format($cbr->similarity_final * 100, 2) }}%</span>
                                        </div>
                                    </div>

                                    <hr>

                                    <label class="text-muted small text-uppercase fw-semibold mb-3 d-block">Gejala yang Anda Masukkan:</label>
                                    <div class="list-group list-group-flush mb-3">
                                        @foreach($cbr->kasus->fitur as $f)
                                            <div class="list-group-item px-0 py-2 border-0 d-flex align-items-start">
                                                <i class="bx bx-check-square text-success me-2 mt-1"></i>
                                                <span>{{ $f->gejala->nama_gejala }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="alert bg-label-primary border-0 mt-4">
                                        <h6 class="alert-heading fw-bold mb-1"><i class="bx bx-bulb me-1"></i> Solusi Penanganan:</h6>
                                        <p class="mb-0 small">{{ $cbr->penyakit->solusi }}</p>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="bx bx-info-circle fs-1"></i>
                                        <p class="mt-2 mb-0">Tidak ditemukan hasil yang cocok untuk metode CBR.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ================= HASIL METODE CF ================= --}}
                    <div class="col-lg-6">
                        <div class="card border shadow-none mb-0">
                            <div class="card-header bg-label-info d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-info"><i class="bx bx-check-double me-1"></i> Hasil Metode CF</h5>
                                <small class="text-muted">{{ date('d M Y, H:i') }}</small>
                            </div>
                            <div class="card-body pt-4">
                                @if($cf)
                                    <div class="mb-3">
                                        <label class="text-muted small text-uppercase fw-semibold">{{ $labelCf }}</label>
                                        <h3 class="text-primary mt-1">{{ $cf->penyakit->nama_penyakit }}</h3>
                                    </div>

                                    <div class="mb-3">
                                        <label class="text-muted small text-uppercase fw-semibold">Tingkat Keyakinan (CF)</label>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <div class="progress w-100" style="height: 10px;">
                                                <div class="progress-bar bg-info" role="progressbar"
                                                    style="width: {{ $cf->cf_final * 100 }}%"></div>
                                            </div>
                                            <span class="fw-bold text-info">{{ number_format($cf->cf_final * 100, 2) }}%</span>
                                        </div>
                                    </div>

                                    <hr>

                                    <label class="text-muted small text-uppercase fw-semibold mb-3 d-block">Gejala yang Anda Masukkan:</label>
                                    <div class="list-group list-group-flush mb-3">
                                        @foreach($cf->kasus->gejala as $item)
                                            <div class="list-group-item px-0 py-2 border-0 d-flex align-items-start">
                                                <i class="bx bx-check-square text-info me-2 mt-1"></i>
                                                <span>{{ $item->gejala->nama_gejala }}</span>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="alert bg-label-warning border-0 mt-4">
                                        <h6 class="alert-heading fw-bold mb-1"><i class="bx bx-bulb me-1"></i> Solusi Penanganan:</h6>
                                        <p class="mb-0 small">{{ $cf->penyakit->solusi ?? '-' }}</p>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-muted">
                                        <i class="bx bx-info-circle fs-1"></i>
                                        <p class="mt-2 mb-0">Tidak ditemukan hasil yang cocok untuk metode CF.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <img src="{{ asset('assets/img/backgrounds/search.png') }}"
                        alt="no-data"
                        width="500"
                        class="mb-3" style="border-radius: 20px;">
                    <h5 class="text-muted">Siap untuk mendiagnosa?</h5>
                    <p class="text-muted">Klik tombol "Mulai Diagnosa" untuk memasukkan gejala tanaman jagung Anda.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- MODAL DIAGNOSA -->
<div class="modal fade" id="modalDiagnosa" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form action="{{ route('diagnosa.proses') }}" method="POST" id="formDiagnosa" class="modal-content border-0 shadow-lg" style="border-radius: 1.25rem;">

      @csrf

      <!-- Header -->
      <div class="modal-header border-0 px-4 py-4" style="background: linear-gradient(135deg, #40e300 0%, #FBEC5D 100%); border-radius: 1.25rem 1.25rem 0 0;">
        <div>
          <h5 class="modal-title fw-bold text-white mb-1">
            <i class="bi bi-stethoscope me-2" style="font-size: 1.3rem;"></i>Diagnosa Hama & Penyakit Jagung
          </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body px-4 py-4">

        <!-- Search Bar Section -->
        <div class="mb-4">
          <div class="input-group" style="background: #f8f9fa; border-radius: 2rem; overflow: hidden; border: 2px solid #e9ecef;">
            <span class="input bg-transparent border-0 ps-4">
              <i class="bi bi-search text-primary fw-bold" style="font-size: 1.1rem;"></i>
            </span>
            <input type="text" id="searchGejala"
                  class="form-control border-0 bg-transparent ps-0"
                  placeholder="Cari gejala..."
                  autocomplete="off"
                  style="box-shadow: none !important; font-size: 0.95rem;">
            <button type="button" id="clearSearch"
                    class="btn border-0 text-danger fw-bold d-none pe-3"
                    aria-label="Hapus pencarian"
                    style="background: transparent;">
              <i class="bi bi-x-circle-fill" style="font-size: 1.1rem;"></i>
            </button>
          </div>
        </div>

        <!-- Actions & Count Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="d-flex gap-2">
            <button type="button" id="btnPilihSemua" class="btn btn-sm btn-info fw-medium text-white border border-primary rounded-pill px-3 py-2" style="transition: all 0.3s ease;">
              <i class="bi bi-check-all me-1"></i> Pilih Cepat
            </button>
            <button type="button" id="btnHapusSemua" class="btn btn-sm btn-danger fw-medium text-white border border-danger rounded-pill px-3 py-2" style="transition: all 0.3s ease;">
              <i class="bi bi-x-circle me-1"></i> Hapus Semua
            </button>
          </div>
          <span id="countGejala" class="badge bg-danger rounded-pill px-3 py-2 fw-medium" style="font-size: 0.85rem;">0 gejala</span>
        </div>

        <div class="alert alert-info border-0 py-2 px-3 small mb-4">
          <i class="bi bi-info-circle me-1"></i>
          Pilih <strong>minimal 2 gejala</strong> (idealnya 3–4 gejala). Diagnosa tidak dapat diproses jika gejala kurang dari 2 atau lebih dari 4.
          <div class="mt-1 text-warning fw-medium">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Catatan: memilih hanya 2 gejala tetap bisa diproses, tetapi <strong>akurasi hasilnya kurang baik</strong>.
          </div>
        </div>

        <!-- Symptoms List -->
        <div class="gejala-list" style="max-height: 380px; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #ccc transparent;">
          <div class="row g-3">
            @php $gejalaTerpilih = old('gejala', []); @endphp
            @foreach($gejala as $g)
            <div class="col-md-6 gejala-item">
              <label class="gejala-card d-flex align-items-center border border-2 rounded-3 p-3 mb-0 cursor-pointer"
                     for="gejala-{{ $g->id }}"
                     style="cursor: pointer; transition: all 0.25s ease; border-color: #e9ecef; background: #fff; position: relative;">
                <input class="form-check-input flex-shrink-0 me-3 gejala-checkbox"
                       type="checkbox"
                       name="gejala[]"
                       id="gejala-{{ $g->id }}"
                       value="{{ $g->id }}"
                       @checked(in_array($g->id, $gejalaTerpilih))
                       style="width: 1.25rem; height: 1.25rem; cursor: pointer;">
                <span class="badge bg-label-primary me-2 flex-shrink-0" style="font-size: 0.75rem;">{{ $g->kode_gejala }}</span>
                <span class="fw-medium text-dark gejala-nama" style="font-size: 0.95rem;">{{ $g->nama_gejala }}</span>
                <i class="bi bi-check-circle-fill text-success ms-auto opacity-0" style="font-size: 1.1rem; transition: opacity 0.2s ease;"></i>
              </label>
            </div>
            @endforeach
          </div>

          <!-- Empty State -->
          <div class="text-center py-5 d-none" id="emptySearchState">
            <i class="bi bi-search text-muted" style="font-size: 2.5rem; opacity: 0.5;"></i>
            <p class="text-muted mt-2 small">Tidak ada gejala yang cocok</p>
          </div>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer bg-light border-top-0 px-4 py-4" style="border-radius: 0 0 1.25rem 1.25rem;">
        <button type="button" class="btn btn-danger text-white fw-medium border px-4 rounded-pill" data-bs-dismiss="modal" style="transition: all 0.2s ease;">
          <i class="bi bi-x-lg me-1"></i> Batal
        </button>
        <button type="submit" class="btn btn-primary fw-medium px-4 rounded-pill" style="background: linear-gradient(135deg, #40e300 0%, #FBEC5D 100%); border-radius: 1.25rem;">
          <i class="bi bi-check-circle me-1"></i> Proses Diagnosa
        </button>
      </div>

    </form>
  </div>
</div>

<style>
  /* Pastikan SweetAlert selalu tampil di atas modal Bootstrap */
  .swal2-container {
    z-index: 20000 !important;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.gejala-checkbox');
    const countEl = document.getElementById('countGejala');
    const searchInput = document.getElementById('searchGejala');
    const clearBtn = document.getElementById('clearSearch');
    const form = document.getElementById('formDiagnosa');
    const items = document.querySelectorAll('.gejala-item');
    const emptyState = document.getElementById('emptySearchState');

    const MIN_GEJALA = 2;
    const IDEAL_MIN_GEJALA = 3;
    const MAX_GEJALA = 4;

    function jumlahTerpilih() {
      return document.querySelectorAll('.gejala-checkbox:checked').length;
    }

    function tampilkanPeringatan(judul, pesan) {
      Swal.fire({
        icon: 'warning',
        title: judul,
        text: pesan,
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#40e300',
        customClass: { popup: 'rounded-4' }
      });
    }

    function updateCount() {
      const checked = jumlahTerpilih();
      countEl.textContent = checked + ' / ' + MAX_GEJALA + ' gejala';

      if (checked >= IDEAL_MIN_GEJALA && checked <= MAX_GEJALA) {
        // Jumlah ideal (3-4 gejala).
        countEl.style.background = 'linear-gradient(135deg, #28a745 0%, #20c997 100%)';
        countEl.style.boxShadow = '0 0.25rem 0.5rem rgba(40, 167, 69, 0.2)';
      } else if (checked >= MIN_GEJALA && checked < IDEAL_MIN_GEJALA) {
        // Boleh diproses, tetapi akurasi kurang baik (2 gejala).
        countEl.style.background = 'linear-gradient(135deg, #ffc107 0%, #ff9f43 100%)';
        countEl.style.boxShadow = '0 0.25rem 0.5rem rgba(255, 193, 7, 0.25)';
      } else {
        countEl.style.background = 'linear-gradient(135deg, #dc3545 0%, #ff7b7b 100%)';
        countEl.style.boxShadow = '0 0.25rem 0.5rem rgba(220, 53, 69, 0.2)';
      }
    }

    function batasiPilihan(cb) {
      if (jumlahTerpilih() > MAX_GEJALA) {
        cb.checked = false;
        tampilkanPeringatan(
          'Batas Gejala Tercapai',
          'Maksimal ' + MAX_GEJALA + ' gejala yang dapat dipilih. Silakan hapus salah satu gejala terlebih dahulu.'
        );
      }
      updateCount();
    }

    checkboxes.forEach(cb => {
      cb.addEventListener('change', function () {
        batasiPilihan(cb);
      });
    });

    document.getElementById('btnPilihSemua').addEventListener('click', function (e) {
      e.preventDefault();
      const sisaKuota = MAX_GEJALA - jumlahTerpilih();

      if (sisaKuota <= 0) {
        tampilkanPeringatan(
          'Batas Gejala Tercapai',
          'Maksimal ' + MAX_GEJALA + ' gejala yang dapat dipilih. Silakan hapus salah satu gejala terlebih dahulu.'
        );
        return;
      }

      let dipilih = 0;
      checkboxes.forEach(cb => {
        const item = cb.closest('.gejala-item');
        if (!cb.checked && dipilih < sisaKuota && item && item.style.display !== 'none') {
          cb.checked = true;
          dipilih++;
        }
      });

      updateCount();
    });

    document.getElementById('btnHapusSemua').addEventListener('click', function (e) {
      e.preventDefault();
      checkboxes.forEach(cb => {
        cb.checked = false;
      });
      updateCount();
    });

    function filterGejala() {
      const keyword = searchInput.value.toLowerCase().trim();
      let visibleCount = 0;

      items.forEach(item => {
        const label = item.textContent.toLowerCase();
        const isMatch = label.includes(keyword);
        item.style.display = isMatch ? '' : 'none';
        if (isMatch) visibleCount++;
      });

      if (keyword.length > 0 && visibleCount === 0) {
        emptyState.classList.remove('d-none');
      } else {
        emptyState.classList.add('d-none');
      }

      clearBtn.classList.toggle('d-none', keyword.length === 0);
    }

    searchInput.addEventListener('input', filterGejala);

    clearBtn.addEventListener('click', function (e) {
      e.preventDefault();
      searchInput.value = '';
      searchInput.dispatchEvent(new Event('input'));
      searchInput.focus();
    });

    form.addEventListener('submit', function (e) {
      const checked = jumlahTerpilih();
      if (checked < MIN_GEJALA) {
        e.preventDefault();
        tampilkanPeringatan(
          'Gejala Belum Cukup',
          'Silakan pilih minimal ' + MIN_GEJALA + ' gejala untuk melanjutkan diagnosa. Anda baru memilih ' + checked + ' gejala.'
        );
      } else if (checked > MAX_GEJALA) {
        e.preventDefault();
        tampilkanPeringatan(
          'Gejala Terlalu Banyak',
          'Maksimal ' + MAX_GEJALA + ' gejala yang dapat dipilih untuk diagnosa.'
        );
      } else if (checked === MIN_GEJALA) {
        e.preventDefault();
        Swal.fire({
          icon: 'warning',
          title: 'Akurasi Hasil Kurang Baik',
          html: 'Anda hanya memilih <strong>' + checked + ' gejala</strong>.<br>'
            + 'Diagnosa tetap dapat diproses, tetapi hasilnya <strong>kurang akurat</strong>. '
            + 'Disarankan memilih 3 sampai 4 gejala untuk hasil yang lebih baik.',
          showCancelButton: true,
          confirmButtonText: 'Tetap Proses',
          cancelButtonText: 'Tambah Gejala',
          confirmButtonColor: '#ffc107',
          cancelButtonColor: '#6c757d',
          reverseButtons: true,
          customClass: { popup: 'rounded-4' }
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      }
    });

    // ===== Konfirmasi saat menutup modal diagnosa =====
    const modalEl = document.getElementById('modalDiagnosa');
    let bolehTutup = false;

    modalEl.addEventListener('hide.bs.modal', function (e) {
      if (bolehTutup) {
        return;
      }

      e.preventDefault();
      e.stopPropagation();

      const checked = jumlahTerpilih();
      const pesan = checked > 0
        ? 'Anda telah memilih ' + checked + ' gejala yang belum diproses. Yakin ingin menutup form diagnosa?'
        : 'Yakin ingin menutup form diagnosa?';

      Swal.fire({
        icon: 'question',
        title: 'Tutup Form Diagnosa?',
        text: pesan,
        showCancelButton: true,
        confirmButtonText: 'Ya, Tutup',
        cancelButtonText: 'Lanjut Diagnosa',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' }
      }).then((result) => {
        if (result.isConfirmed) {
          bolehTutup = true;
          bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }
      });
    });

    // Reset izin tutup agar konfirmasi muncul lagi pada pembukaan berikutnya.
    modalEl.addEventListener('show.bs.modal', function () {
      bolehTutup = false;
    });

    updateCount();
  });
</script>
@endsection

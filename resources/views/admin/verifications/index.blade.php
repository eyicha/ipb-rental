@extends('layouts.admin')
@section('title', 'Verifikasi Identitas')

@push('styles')
<style>
  .verif-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid rgba(46,65,86,0.06);
    box-shadow: 0 4px 20px rgba(46,65,86,0.04);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }
  .verif-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(46,65,86,0.1);
    border-color: rgba(86,124,141,0.2);
  }
  .verif-header {
    padding: 20px;
    border-bottom: 1px solid rgba(46,65,86,0.04);
  }
  .verif-body {
    padding: 20px;
    flex: 1;
  }
  .verif-footer {
    padding: 16px 20px;
    background: #fafaf9;
    border-top: 1px solid rgba(46,65,86,0.04);
  }
  .doc-preview-wrap {
    position: relative;
    border-radius: 14px;
    overflow: hidden;
    background: #f0f0f0;
    aspect-ratio: 16/10;
    margin-bottom: 15px;
    cursor: zoom-in;
  }
  .doc-preview-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  .doc-preview-wrap:hover img {
    transform: scale(1.05);
  }
  .doc-overlay {
    position: absolute;
    inset: 0;
    background: rgba(46,65,86,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  .doc-preview-wrap:hover .doc-overlay {
    opacity: 1;
  }
  .status-pill {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 100px;
  }
  .status-pending { background: rgba(212,164,90,0.12); color: #8a6020; }
  .status-verified { background: rgba(90,154,120,0.12); color: #2d6a4f; }
  .status-rejected { background: rgba(192,118,106,0.12); color: #8a3a30; }

  .filter-pill {
    padding: 8px 18px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    border: 1px solid transparent;
  }
  .filter-pill.active {
    background: var(--ipb-navy);
    color: #fff;
  }
  .filter-pill:not(.active) {
    background: #fff;
    color: var(--ipb-slate);
    border-color: rgba(46,65,86,0.1);
  }
  .filter-pill:not(.active):hover {
    background: var(--ipb-cream);
    border-color: var(--ipb-slate);
  }
</style>
@endpush

@section('content')
<div class="container-fluid py-2">
  <div class="row align-items-end mb-4">
    <div class="col-lg-6">
      <h2 style="font-weight:800; color:var(--ipb-navy); margin-bottom:4px;">Verifikasi Identitas</h2>
      <p style="color:#7a8fa0; font-size:15px; margin:0;">Tinjau dokumen mahasiswa untuk akses penuh layanan.</p>
    </div>
    <div class="col-lg-6 mt-3 mt-lg-0">
      <div class="d-flex gap-2 justify-content-lg-end overflow-x-auto pb-2">
        <a href="{{ route('admin.verifications.index') }}" class="filter-pill {{ !request('status') ? 'active' : '' }}">Semua</a>
        <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}" class="filter-pill {{ request('status') === 'pending' ? 'active' : '' }}">Pending</a>
        <a href="{{ route('admin.verifications.index', ['status' => 'verified']) }}" class="filter-pill {{ request('status') === 'verified' ? 'active' : '' }}">Terverifikasi</a>
        <a href="{{ route('admin.verifications.index', ['status' => 'rejected']) }}" class="filter-pill {{ request('status') === 'rejected' ? 'active' : '' }}">Ditolak</a>
      </div>
    </div>
  </div>

  <div class="row g-4">
    @forelse($verifications as $verif)
    <div class="col-xl-4 col-md-6">
      <div class="verif-card">
        <div class="verif-header d-flex align-items-center gap-3">
          <div class="nav-avatar-chip" style="width:40px; height:40px; background:linear-gradient(135deg, var(--ipb-navy), #3a526a);">
            {{ $verif->user->initials }}
          </div>
          <div class="flex-1 overflow-hidden">
            <h6 style="font-weight:700; color:var(--ipb-navy); margin:0;" class="text-truncate">{{ $verif->user->name }}</h6>
            <p style="font-size:12px; color:#7a8fa0; margin:0;" class="text-truncate">{{ $verif->user->email }}</p>
          </div>
          <span class="status-pill status-{{ $verif->status }}">
            {{ $verif->status }}
          </span>
        </div>

        <div class="verif-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span style="font-size:11px; font-weight:700; color:var(--ipb-slate); letter-spacing:1px; text-transform:uppercase;">
              DOKUMEN: {{ $verif->tipe }}
            </span>
            <span style="font-size:11px; color:#a0aec0;">
              {{ $verif->created_at->diffForHumans() }}
            </span>
          </div>

          <div class="doc-preview-wrap" onclick="openPreview('{{ Storage::url($verif->file) }}', '{{ $verif->user->name }}')">
            <img src="{{ Storage::url($verif->file) }}" onerror="this.src='https://placehold.co/600x400/f5efeb/2e4156?text=Dokumen+Tidak+Tersedia'">
            <div class="doc-overlay">
              <div class="btn btn-sm btn-light rounded-pill px-3 fw-bold">
                <i class="mdi mdi-magnify me-1"></i> Perbesar
              </div>
            </div>
          </div>
          
          <div class="d-flex align-items-center gap-2" style="background:#f8f9fa; padding:10px 14px; border-radius:12px;">
            <i class="mdi mdi-information-outline text-slate" style="font-size:18px;"></i>
            <span style="font-size:12px; color:var(--ipb-navy); font-weight:500;">
              NIM: <span class="fw-bold">{{ $verif->user->nim ?? '-' }}</span>
            </span>
          </div>
        </div>

        <div class="verif-footer">
          <form method="POST" action="{{ route('admin.verifications.update', $verif) }}" class="row g-2">
            @csrf @method('PATCH')
            <div class="col-8">
              <select name="status" class="form-select form-select-sm" style="border-radius:10px; font-weight:600; border-color:rgba(46,65,86,0.1);">
                <option value="pending" {{ $verif->status === 'pending' ? 'selected' : '' }}>Set Pending</option>
                <option value="verified" {{ $verif->status === 'verified' ? 'selected' : '' }}>Verifikasi</option>
                <option value="rejected" {{ $verif->status === 'rejected' ? 'selected' : '' }}>Tolak</option>
              </select>
            </div>
            <div class="col-4">
              <button type="submit" class="btn btn-sm btn-navy w-100" style="border-radius:10px; font-weight:700;">
                Update
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @empty
    <div class="col-12">
      <div class="ipb-card p-5 text-center" style="background:rgba(255,255,255,0.5); border-style:dashed;">
        <div style="width:80px; height:80px; background:rgba(46,65,86,0.05); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:20px;">
          <i class="mdi mdi-shield-check-outline" style="font-size:40px; color:rgba(46,65,86,0.2);"></i>
        </div>
        <h5 style="font-weight:700; color:var(--ipb-navy);">Tidak Ada Pengajuan</h5>
        <p style="color:#7a8fa0; max-width:300px; margin:0 auto;">Semua data verifikasi telah diproses atau belum ada pengajuan baru.</p>
      </div>
    </div>
    @endforelse
  </div>

  @if($verifications->hasPages())
  <div class="d-flex justify-content-center mt-5">
    {{ $verifications->withQueryString()->links('pagination::bootstrap-5') }}
  </div>
  @endif
</div>

<!-- Modal Preview -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:24px; overflow:hidden; border:none;">
      <div class="modal-header border-0 pb-0">
        <h6 class="modal-title fw-800" id="previewTitle"></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <img id="previewImage" src="" style="width:100%; border-radius:16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function openPreview(url, name) {
  document.getElementById('previewImage').src = url;
  document.getElementById('previewTitle').innerText = 'Dokumen: ' + name;
  new bootstrap.Modal(document.getElementById('previewModal')).show();
}
</script>
@endpush


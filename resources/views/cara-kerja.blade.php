@extends('layouts.guest')
@section('title', 'Cara Kerja')
@push('styles')
<style>
.hw-hero{background:var(--warm-white);padding:160px 0 100px;text-align:center;position:relative;overflow:hidden;}
.hw-wm{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-family:var(--font-display);font-size:clamp(100px,18vw,200px);font-weight:800;color:rgba(46,65,86,0.03);white-space:nowrap;pointer-events:none;line-height:1;}
.hw-label{font-family:var(--font-body);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.18em;color:var(--azure-accent);display:inline-flex;align-items:center;gap:10px;margin-bottom:24px;}
.hw-label::before{content:'';width:28px;height:1px;background:var(--azure-accent);opacity:.5;}
.hw-heading{font-family:var(--font-display);font-size:clamp(48px,7vw,80px);font-weight:600;line-height:1.1;color:var(--primary-dark);margin-bottom:20px;letter-spacing:-.02em;}
.hw-sub{font-family:var(--font-body);font-size:18px;color:var(--azure-accent);max-width:520px;margin:0 auto;line-height:1.7;opacity:.85;}
.hw-tl{padding:100px 0 120px;background:var(--pure-white);}
.hw-tl-inner{max-width:900px;margin:0 auto;position:relative;padding:0 24px;}
.hw-track{position:absolute;left:50%;top:0;bottom:0;width:2px;background:rgba(86,124,141,.12);transform:translateX(-50%);z-index:0;}
.hw-fill{position:absolute;left:50%;top:0;width:2px;height:0;background:var(--azure-accent);transform:translateX(-50%);z-index:1;}
.hw-step{display:grid;grid-template-columns:1fr 80px 1fr;align-items:center;margin-bottom:80px;position:relative;z-index:2;}
.hw-step:last-child{margin-bottom:0;}
.hw-card{background:var(--warm-white);border:1px solid rgba(86,124,141,.1);border-radius:20px;padding:36px 40px 44px;position:relative;transition:box-shadow .3s,transform .3s cubic-bezier(.16,1,.3,1);}
.hw-card:hover{box-shadow:0 16px 40px rgba(46,65,86,.09);transform:translateY(-4px);}
.hw-card-step{font-family:var(--font-body);font-size:11px;font-weight:700;color:var(--azure-accent);letter-spacing:.14em;text-transform:uppercase;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
.hw-dot{width:7px;height:7px;border-radius:50%;background:var(--azure-accent);opacity:.5;}
.hw-card-title{font-family:var(--font-display);font-size:30px;font-weight:600;color:var(--primary-dark);margin-bottom:14px;line-height:1.2;}
.hw-card-desc{font-family:var(--font-body);font-size:15px;color:var(--azure-accent);line-height:1.7;margin:0;}
.hw-bar{position:absolute;bottom:28px;width:36px;height:3px;border-radius:2px;background:rgba(86,124,141,.25);}
.hw-step--left .hw-bar{left:40px;}.hw-step--right .hw-bar{right:40px;}
.hw-node{display:flex;align-items:center;justify-content:center;position:relative;z-index:3;}
.hw-nc{width:68px;height:68px;border-radius:50%;background:var(--pure-white);border:2px solid rgba(86,124,141,.25);display:flex;align-items:center;justify-content:center;position:relative;transition:border-color .3s,box-shadow .3s;}
.hw-nc i{font-size:28px;color:var(--azure-accent);}
.hw-nn{position:absolute;top:-8px;right:-8px;width:26px;height:26px;border-radius:50%;background:var(--azure-accent);color:#fff;display:flex;align-items:center;justify-content:center;font-family:var(--font-body);font-size:11px;font-weight:700;}
.hw-step:hover .hw-nc{border-color:var(--azure-accent);box-shadow:0 0 0 8px rgba(86,124,141,.07);}
.hw-cta{background:var(--primary-dark);padding:80px 24px;text-align:center;}
.hw-cta h2{font-family:var(--font-display);font-size:clamp(36px,5vw,52px);font-weight:600;color:#fff;margin-bottom:16px;}
.hw-cta p{font-family:var(--font-body);font-size:17px;color:rgba(255,255,255,.7);margin-bottom:36px;}
.hw-cta-btn{display:inline-flex;align-items:center;gap:10px;padding:16px 40px;border:1.5px solid rgba(255,255,255,.5);border-radius:9999px;background:transparent;color:#fff;font-family:var(--font-body);font-size:15px;font-weight:600;text-decoration:none;transition:all .25s ease;}
.hw-cta-btn:hover{background:rgba(255,255,255,.1);border-color:#fff;color:#fff;}
@media(prefers-reduced-motion:no-preference){
  .hw-fl{opacity:0;transform:translateX(-48px);transition:opacity .7s ease-out,transform .7s cubic-bezier(.16,1,.3,1);}
  .hw-fr{opacity:0;transform:translateX(48px);transition:opacity .7s ease-out,transform .7s cubic-bezier(.16,1,.3,1);}
  .hw-fn{opacity:0;transform:scale(.5);transition:opacity .45s ease-out .1s,transform .45s cubic-bezier(.16,1,.3,1) .1s;}
  .hw-fl.vis,.hw-fr.vis,.hw-fn.vis{opacity:1;transform:none;}
}
@media(max-width:767px){
  .hw-step{grid-template-columns:60px 1fr;gap:16px;}
  .hw-spacer{display:none;}
  .hw-track,.hw-fill{left:30px;transform:none;}
}
</style>
@endpush
@section('content')
<section class="hw-hero">
  <div class="hw-wm">PROSES</div>
  <div class="container" style="max-width:800px;position:relative;z-index:1;">
    <span class="hw-label">THE PROCESS</span>
    <h1 class="hw-heading">Mudah dari<br><em style="color:var(--azure-accent);font-weight:500;">Awal ke Akhir.</em></h1>
    <p class="hw-sub">Lima langkah sederhana yang dirancang agar pengalaman sewa kampusmu terasa mudah, aman, dan menyenangkan.</p>
  </div>
</section>

<section class="hw-tl" id="hwTl">
  <div class="hw-tl-inner" id="hwInner">
    <div class="hw-track"></div>
    <div class="hw-fill" id="hwFill"></div>

    @php $steps = [
      ['01','shield-check-outline','Verifikasi Akun','Daftar dan submit KTM aktif kamu. Tim kami memverifikasi identitas dalam waktu singkat. Hanya butuh 2 menit.'],
      ['02','magnify','Pilih Barang','Telusuri katalog terkurasi. Filter berdasarkan kategori, harga, atau ketersediaan. Barang dari mahasiswa terverifikasi.'],
      ['03','credit-card-outline','Bayar DP 50%','Amankan penyewaan dengan membayar uang muka 50% via sistem pembayaran terintegrasi yang aman.'],
      ['04','handshake-outline','Ambil & Pakai','Hubungi pemilik, atur waktu pengambilan di area kampus. Semua komunikasi tercatat untuk transparansi penuh.'],
      ['05','check-circle-outline','Kembalikan & Selesai','Kembalikan barang, lunasi sisa 50%, konfirmasi selesai dan beri rating. Sesederhana itu!'],
    ]; @endphp

    @foreach($steps as $i => $s)
    @php $isLeft = ($i % 2 === 0); @endphp
    <div class="hw-step hw-step--{{ $isLeft ? 'left' : 'right' }}">
      @if($isLeft)
        <div class="hw-card hw-fl"><div class="hw-card-step"><span class="hw-dot"></span>LANGKAH {{ $s[0] }}</div><h2 class="hw-card-title">{{ $s[2] }}</h2><p class="hw-card-desc">{{ $s[3] }}</p><div class="hw-bar"></div></div>
        <div class="hw-node"><div class="hw-nc hw-fn"><i class="mdi mdi-{{ $s[1] }}"></i><span class="hw-nn">{{ $s[0] }}</span></div></div>
        <div class="hw-spacer"></div>
      @else
        <div class="hw-spacer"></div>
        <div class="hw-node"><div class="hw-nc hw-fn"><i class="mdi mdi-{{ $s[1] }}"></i><span class="hw-nn">{{ $s[0] }}</span></div></div>
        <div class="hw-card hw-fr"><div class="hw-card-step"><span class="hw-dot"></span>LANGKAH {{ $s[0] }}</div><h2 class="hw-card-title">{{ $s[2] }}</h2><p class="hw-card-desc">{{ $s[3] }}</p><div class="hw-bar"></div></div>
      @endif
    </div>
    @endforeach
  </div>
</section>

<section class="hw-cta">
  <div class="container" style="max-width:640px;">
    <h2>Siap untuk mulai menyewa?</h2>
    <p>Bergabung dengan ribuan mahasiswa yang sudah mempercayai IPB Rental.</p>
    <a href="{{ route('explore') }}" class="hw-cta-btn">Jelajahi Barang <i class="mdi mdi-arrow-right" style="color:var(--azure-accent);"></i></a>
  </div>
</section>
@endsection
@push('scripts')
<script>
(function(){
  if(window.matchMedia('(prefers-reduced-motion:reduce)').matches)return;
  const io=new IntersectionObserver(e=>{e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('vis');io.unobserve(x.target);}});},{threshold:.2});
  document.querySelectorAll('.hw-fl,.hw-fr,.hw-fn').forEach(el=>io.observe(el));
  const inner=document.getElementById('hwInner'),fill=document.getElementById('hwFill');
  if(inner&&fill){
    const upd=()=>{const r=inner.getBoundingClientRect(),h=inner.offsetHeight,wh=window.innerHeight;fill.style.height=(Math.min(Math.max((-r.top+wh*.7)/(h+wh*.4),0),1)*h)+'px';};
    window.addEventListener('scroll',upd,{passive:true});upd();
  }
})();
</script>
@endpush

@extends('layouts.guest')
@section('title', 'Tentang Kami')
@push('styles')
<style>
.ab-hero{background:var(--warm-white);padding:160px 0 80px;position:relative;overflow:hidden;}
.ab-wm{position:absolute;right:-60px;top:50%;transform:translateY(-50%);font-family:var(--font-display);font-size:clamp(120px,18vw,240px);font-weight:800;color:rgba(46,65,86,.03);white-space:nowrap;pointer-events:none;line-height:1;}
.ab-hero .container{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;position:relative;z-index:1;}
.ab-label{font-family:var(--font-body);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.18em;color:var(--azure-accent);display:inline-flex;align-items:center;gap:10px;margin-bottom:24px;}
.ab-label::before{content:'';width:28px;height:1px;background:var(--azure-accent);opacity:.5;}
.ab-heading{font-family:var(--font-display);font-size:clamp(42px,6vw,72px);font-weight:700;line-height:1.1;color:var(--primary-dark);margin-bottom:0;letter-spacing:-.02em;}
.ab-heading em{color:var(--azure-accent);font-weight:500;}
.ab-body{font-family:var(--font-body);font-size:16px;color:var(--azure-accent);line-height:1.8;margin-bottom:20px;opacity:.9;}

/* Stats strip */
.ab-stats{background:var(--pure-white);border-top:1px solid rgba(86,124,141,.1);border-bottom:1px solid rgba(86,124,141,.1);}
.ab-stats-inner{max-width:1100px;margin:0 auto;padding:56px 24px;display:grid;grid-template-columns:repeat(3,1fr);gap:0;}
.ab-stat{text-align:center;padding:0 40px;border-right:1px solid rgba(86,124,141,.12);}
.ab-stat:last-child{border-right:none;}
.ab-stat-n{font-family:var(--font-display);font-size:clamp(48px,6vw,72px);font-weight:700;color:var(--primary-dark);line-height:1;margin-bottom:8px;}
.ab-stat-l{font-family:var(--font-body);font-size:13px;font-weight:600;color:var(--azure-accent);text-transform:uppercase;letter-spacing:.1em;}

/* Values */
.ab-values{background:var(--warm-white);padding:100px 0;}
.ab-values-grid{max-width:1100px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:1fr 1fr;gap:24px;}
.ab-val-card{background:var(--pure-white);border:1px solid rgba(86,124,141,.1);border-radius:20px;padding:40px 44px;position:relative;overflow:hidden;transition:box-shadow .3s,transform .3s cubic-bezier(.16,1,.3,1);}
.ab-val-card:hover{box-shadow:0 16px 40px rgba(46,65,86,.09);transform:translateY(-4px);}
.ab-val-icon{width:48px;height:48px;background:rgba(86,124,141,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;}
.ab-val-icon i{font-size:24px;color:var(--azure-accent);}
.ab-val-num{position:absolute;right:32px;top:24px;font-family:var(--font-display);font-size:80px;font-weight:800;color:rgba(46,65,86,.04);line-height:1;}
.ab-val-title{font-family:var(--font-display);font-size:26px;font-weight:600;color:var(--primary-dark);margin-bottom:12px;line-height:1.2;}
.ab-val-desc{font-family:var(--font-body);font-size:15px;color:var(--azure-accent);line-height:1.7;margin:0;}

/* Mission */
.ab-mission{background:var(--primary-dark);padding:100px 0;}
.ab-mission-inner{max-width:800px;margin:0 auto;padding:0 24px;text-align:center;}
.ab-mission-label{font-family:var(--font-body);font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.18em;color:rgba(255,255,255,.4);margin-bottom:24px;display:block;}
.ab-mission-q{font-family:var(--font-display);font-size:clamp(28px,4vw,44px);font-weight:500;color:#fff;line-height:1.4;margin-bottom:0;}
.ab-mission-q em{color:var(--azure-accent);}
.ab-mission-div{width:60px;height:1px;background:rgba(255,255,255,.15);margin:40px auto;}

@media(max-width:767px){
  .ab-hero .container{grid-template-columns:1fr;gap:40px;}
  .ab-stats-inner{grid-template-columns:1fr;gap:40px;}
  .ab-stat{border-right:none;border-bottom:1px solid rgba(86,124,141,.12);padding:0 0 40px;}
  .ab-stat:last-child{border-bottom:none;padding-bottom:0;}
  .ab-values-grid{grid-template-columns:1fr;}
}
@media(prefers-reduced-motion:no-preference){
  .ab-anim{opacity:0;transform:translateY(32px);transition:opacity .7s ease-out,transform .7s cubic-bezier(.16,1,.3,1);}
  .ab-anim-l{opacity:0;transform:translateX(-40px);transition:opacity .7s ease-out,transform .7s cubic-bezier(.16,1,.3,1);}
  .ab-anim-r{opacity:0;transform:translateX(40px);transition:opacity .7s ease-out,transform .7s cubic-bezier(.16,1,.3,1);}
  .ab-anim.vis,.ab-anim-l.vis,.ab-anim-r.vis{opacity:1;transform:none;}
  [data-delay="1"]{transition-delay:.1s;}[data-delay="2"]{transition-delay:.2s;}[data-delay="3"]{transition-delay:.3s;}[data-delay="4"]{transition-delay:.4s;}
}
</style>
@endpush
@section('content')

<section class="ab-hero">
  <div class="ab-wm">KAMI</div>
  <div class="container" style="max-width:1100px;">
    <div class="ab-anim-l">
      <span class="ab-label">TENTANG IPBRENTAL</span>
      <h1 class="ab-heading">Dibuat karena<br><em>ada yang kurang.</em></h1>
    </div>
    <div class="ab-anim-r">
      <p class="ab-body">IPB Rental lahir dari keresahan nyata mahasiswa — sulitnya menemukan barang sewaan yang terpercaya di lingkungan kampus. Terlalu sering transaksi berakhir dengan ketidakjelasan, atau barang tidak sesuai ekspektasi.</p>
      <p class="ab-body">Kami tidak sekadar membuat marketplace. Kami membangun ekosistem sewa yang didesain atas kepercayaan, verifikasi ketat, dan kemudahan yang sesungguhnya — untuk dan oleh mahasiswa IPB.</p>
    </div>
  </div>
</section>

<div class="ab-stats">
  <div class="ab-stats-inner">
    <div class="ab-stat ab-anim" data-delay="1">
      <div class="ab-stat-n" data-count="500" data-suffix="++">500++</div>
      <div class="ab-stat-l">Pengguna Terverifikasi</div>
    </div>
    <div class="ab-stat ab-anim" data-delay="2">
      <div class="ab-stat-n" data-count="380" data-suffix="">380</div>
      <div class="ab-stat-l">Rental Aktif</div>
    </div>
    <div class="ab-stat ab-anim" data-delay="3">
      <div class="ab-stat-n" data-count="98" data-suffix="%">98%</div>
      <div class="ab-stat-l">Tingkat Keberhasilan</div>
    </div>
  </div>
</div>

<section class="ab-values">
  <div class="ab-values-grid">
    <div class="ab-val-card ab-anim" data-delay="1">
      <div class="ab-val-icon"><i class="mdi mdi-shield-check-outline"></i></div>
      <div class="ab-val-num">01</div>
      <h3 class="ab-val-title">Kepercayaan, bukan asumsi</h3>
      <p class="ab-val-desc">Setiap pengguna diverifikasi menggunakan KTM aktif. Bukan karena kami tidak percaya — tapi karena kepercayaan harus dibangun di atas bukti nyata.</p>
    </div>
    <div class="ab-val-card ab-anim" data-delay="2">
      <div class="ab-val-icon"><i class="mdi mdi-lightning-bolt-outline"></i></div>
      <div class="ab-val-num">02</div>
      <h3 class="ab-val-title">Kemudahan adalah standar</h3>
      <p class="ab-val-desc">Dari cari barang hingga pembayaran DP, setiap langkah dirancang sesederhana mungkin. Waktu mahasiswa berharga — kami menghargai itu.</p>
    </div>
    <div class="ab-val-card ab-anim" data-delay="3">
      <div class="ab-val-icon"><i class="mdi mdi-cash-lock-outline"></i></div>
      <div class="ab-val-num">03</div>
      <h3 class="ab-val-title">Harga yang adil</h3>
      <p class="ab-val-desc">Tidak ada biaya platform tersembunyi. Harga yang kamu lihat adalah harga yang kamu bayar. Transparan dari awal hingga akhir transaksi.</p>
    </div>
    <div class="ab-val-card ab-anim" data-delay="4">
      <div class="ab-val-icon"><i class="mdi mdi-account-group-outline"></i></div>
      <div class="ab-val-num">04</div>
      <h3 class="ab-val-title">Komunitas, bukan sekadar pasar</h3>
      <p class="ab-val-desc">Kami membangun ruang di mana mahasiswa bisa saling tolong-menolong. Setiap transaksi memperkuat ekosistem kampus yang lebih mandiri.</p>
    </div>
  </div>
</section>

<section class="ab-mission">
  <div class="ab-mission-inner ab-anim">
    <span class="ab-mission-label">MISI KAMI</span>
    <blockquote class="ab-mission-q">
      "Menjadikan akses lebih penting dari kepemilikan —<br>
      <em>satu rental, satu kepercayaan, satu langkah maju.</em>"
    </blockquote>
    <div class="ab-mission-div"></div>
    <a href="{{ route('explore') }}" style="display:inline-flex;align-items:center;gap:10px;padding:16px 40px;border:1.5px solid rgba(255,255,255,.4);border-radius:9999px;color:#fff;font-family:var(--font-body);font-weight:600;font-size:15px;text-decoration:none;transition:all .25s ease;" onmouseover="this.style.background='rgba(255,255,255,.1)'" onmouseout="this.style.background='transparent'">
      Mulai Jelajahi <i class="mdi mdi-arrow-right" style="color:var(--azure-accent);"></i>
    </a>
  </div>
</section>
@endsection
@push('scripts')
<script>
(function(){
  if(window.matchMedia('(prefers-reduced-motion:reduce)').matches)return;
  const io=new IntersectionObserver(e=>{e.forEach(x=>{if(x.isIntersecting){x.target.classList.add('vis');io.unobserve(x.target);}});},{threshold:.15});
  document.querySelectorAll('.ab-anim,.ab-anim-l,.ab-anim-r').forEach(el=>io.observe(el));
})();
</script>
@endpush

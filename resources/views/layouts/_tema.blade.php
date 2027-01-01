{{-- Tema biru Borang Digital. Dipakai bersama oleh tampilan admin dan Super Admin. --}}
<link rel="icon" href="{{ route('logo') }}">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
html:root{--primary:#1c4378;--primary-dark:#163660;--primary-light:#e6edf6;--accent:#1c4378;--bg-body:#f6f7f9;--text-dark:#1c2128;--text-muted:#58606b;--border-light:#dde1e7;--sidebar-width:236px;--topbar-height:64px;--shadow-sm:none;--shadow-md:none;--shadow-lg:0 8px 24px rgba(20,35,60,.12);--radius-md:8px;--radius-lg:10px;--dash-primary:#1c4378;--dash-primary-light:#e6edf6;--dash-border:#dde1e7;--dash-text:#1c2128;--dash-text-light:#58606b}
body,.form-control,.main-content input,.main-content select,.main-content textarea,.main-content button{font-family:'Plus Jakarta Sans','Segoe UI',system-ui,sans-serif;letter-spacing:0}
body{font-size:16px}

.sidebar{background:var(--primary);box-shadow:none}
.sidebar-brand{padding:16px 18px;gap:12px}
.sidebar-brand .brand-icon{width:38px;height:44px;background:none;box-shadow:none;border-radius:0;font-size:24px}
.brand-icon img{max-width:100%;max-height:100%;display:block}
.sidebar-brand .brand-text h6{font-size:18px;letter-spacing:0}
.sidebar-brand .brand-text .pimpinan,.sidebar-brand .brand-text small{font-size:14px;color:#d3deed;text-transform:none;letter-spacing:0;margin-top:0;font-weight:400}
.sidebar-nav{padding:0 0 12px}
.sidebar-nav .nav-section-title{padding:14px 18px 4px;font-size:14px;font-weight:600;letter-spacing:0;text-transform:none;color:#b9cae2}
.sidebar-nav .nav-item{padding:0;margin:0}
.sidebar-nav .nav-item a{padding:0 18px;min-height:42px;gap:12px;border-radius:0;font-size:16px;color:#e6edf6;transition:none}
.sidebar-nav .nav-icon,.sidebar-nav .nav-item a:hover .nav-icon{width:20px;height:auto;background:none;color:inherit;font-size:15px;opacity:.85;transform:none;box-shadow:none}
.sidebar-nav .nav-item a:hover{background:rgba(255,255,255,.09);color:#fff}
.sidebar-nav .nav-item a.active,.sidebar-nav .nav-item a.active:hover{background:#fff;color:var(--primary);font-weight:700;box-shadow:none}
.sidebar-nav .nav-item a.active .nav-icon{background:none;color:inherit;box-shadow:none;transform:none;opacity:1}
.nav-badge{background:#fff;color:var(--primary);font-size:13px;box-shadow:none}
.sidebar-footer{padding:14px 18px;background:none;border-top:1px solid rgba(255,255,255,.2)}
.user-info{margin-bottom:12px}.user-avatar{box-shadow:none}
.user-details h6{font-size:15px}.user-details small{font-size:14px;color:#c9d6e9}
.btn-logout{min-height:42px;font-size:15px;color:#fff;border-color:rgba(255,255,255,.4);border-radius:8px}
.btn-logout:hover{background:rgba(255,255,255,.12);color:#fff;border-color:#fff}

.topbar{background:#fff;backdrop-filter:none;-webkit-backdrop-filter:none;border-bottom:1px solid var(--border-light)}
.topbar-title-text h5{font-size:21px;letter-spacing:0;line-height:1.2}.topbar-title-text small{font-size:14px;font-weight:400}
.topbar-badge{display:none}.mobile-menu-btn{width:44px;height:44px}
.main-content{padding:24px 32px 40px}

.card{border-color:var(--border-light)}.card-header h6{font-size:18px}
.stat-card{border-color:var(--border-light);padding:18px 20px;gap:16px}.stat-card:hover{transform:none;box-shadow:none}
.stat-icon,.stat-icon.primary,.stat-icon.success,.stat-icon.warning,.stat-icon.danger{width:44px;height:44px;border-radius:8px;font-size:18px;background:var(--primary-light);color:var(--primary)}
.stat-info h3{font-weight:700}.stat-info p{font-size:15px}
.badge{font-size:13px;text-transform:none;letter-spacing:0;padding:3px 10px;border-radius:6px}.badge::first-letter{text-transform:uppercase}
.badge.bg-success{background:#dff1e6;color:#14713f}.badge.bg-warning{background:#fff0c7;color:#6b4d00}.badge.bg-secondary,.badge.bg-light{background:#e6e9ed;color:#3d4550}.badge.bg-danger{background:#fbe3e4;color:#a3161f}.badge.bg-primary{background:var(--primary-light);color:var(--primary)}
.table-container>table>thead th{font-size:14px;text-transform:none;letter-spacing:0;background:#f1f4f8;color:var(--text-dark)}
.table-container>table>tbody td{font-size:15px}.table-custom th{text-transform:none!important;letter-spacing:0!important;font-size:14px!important}
.form-label{font-size:15px}.form-control{background:#fff;border-color:#9aa4b1;border-radius:8px;font-size:16px;min-height:46px}
.form-control:focus{box-shadow:0 0 0 3px rgba(28,67,120,.2)}

.main-content .btn{font-size:15px;min-height:42px;border-radius:8px;box-shadow:none;transform:none!important}
.main-content .btn-sm{font-size:14px;min-height:36px}
.main-content .btn-primary{background:var(--primary);box-shadow:none}
.main-content .btn-primary:hover,.main-content .btn-primary:focus{background:var(--primary-dark);color:#fff;box-shadow:none}
.main-content .btn-success{background:#14713f;box-shadow:none}.main-content .btn-success:hover{background:#0f5a32}
.main-content .btn-danger{background:#c81e28}.main-content .btn-danger:hover{background:#a3161f}
.main-content .btn-warning{background:#ffd76a;color:#3d2d00}
.main-content .btn:focus-visible,.sidebar a:focus-visible,.sidebar button:focus-visible{outline:3px solid #5b93dd;outline-offset:2px}

.pilih-pelatihan{display:flex;align-items:center;flex-wrap:wrap;gap:6px 12px;margin-bottom:18px}
.pilih-pelatihan label{font-weight:600}
.pilih-pelatihan select{flex:0 1 520px;min-width:0;min-height:44px;padding:0 12px;border:1px solid #9aa4b1;border-radius:8px;background:#fff;color:inherit;font-size:16px;font-weight:500}
.pilih-pelatihan p{flex-basis:100%;background:#fff6dd;border-radius:8px;padding:9px 14px;font-size:15px}
@media(max-width:1023px){.sidebar{width:272px;transform:translateX(-100%)}.sidebar.active{transform:translateX(0)}.topbar{left:0;padding:0 14px}.main-content{margin-left:0;padding:20px 24px 36px}.mobile-menu-btn{display:flex;align-items:center;justify-content:center}.topbar-title{gap:8px}}
@media(max-width:768px){.main-content{padding:16px 16px 32px}.topbar{padding:0 10px}.topbar-title{gap:8px}.topbar-title-text h5{font-size:19px}.pilih-pelatihan label{flex-basis:100%}.pilih-pelatihan select{flex:1 1 100%}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;animation:none!important}}

/* ===== konfirmasi ===== */
.tanya{width:min(430px,calc(100vw - 32px));margin:auto;border:0;border-radius:12px;padding:22px;color:var(--text-dark);box-shadow:0 20px 60px rgba(10,20,40,.35);font-size:16px;line-height:1.45}
.tanya::backdrop{background:rgba(15,25,45,.55)}.tanya h2{font-size:21px;line-height:1.25;margin-bottom:8px;overflow-wrap:anywhere}
.tanya label{display:block;margin-top:14px;font-weight:600}.tanya [hidden]{display:none}.tanya textarea{display:block;width:100%;margin-top:6px;padding:10px 12px;border:1px solid #9aa4b1;border-radius:8px;font:inherit;font-weight:400}
.tanya-tombol{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:20px}.tanya button{min-height:48px;border-radius:8px;font:inherit;font-weight:700;cursor:pointer;border:1px solid #87909c;background:#fff;color:inherit}
.tanya .ya{background:var(--primary);border-color:var(--primary);color:#fff}.tanya .ya.bahaya{background:#c81e28;border-color:#c81e28}.tanya button:focus-visible{outline:3px solid #5b93dd;outline-offset:2px}

/* ===== halaman umum ===== */
.main-content .form-group>label,.main-content .row label{display:block;margin-bottom:5px}.main-content form h6.text-muted{font-size:18px!important;text-transform:none!important;letter-spacing:0!important;color:var(--text-dark);margin:14px 0 10px}.main-content label{font-weight:600}.main-content .row{display:flex;flex-wrap:wrap;gap:0 20px}.main-content .row>*{flex:1 1 260px;min-width:0}.main-content .row>.col-12{flex-basis:100%}
.kepala{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px 16px;margin:0 0 14px}.kepala h2{font-size:20px;font-weight:700}.kepala p{color:var(--text-muted);font-size:15px}
.papan{background:#fff;border:1px solid var(--border-light);border-radius:10px;margin-bottom:28px}
.papan.isi{padding:18px 20px}.kosong{padding:30px 20px;color:var(--text-muted)}
.sub{display:block;color:var(--text-muted);font-size:14px;font-weight:400;overflow-wrap:anywhere}
.tbl{width:100%;border-collapse:collapse;font-size:15px}.tbl th{text-align:left;font-size:14px;font-weight:600;padding:11px 14px;background:#f1f4f8;border-bottom:1px solid var(--border-light);white-space:nowrap}
.tbl thead tr:first-child th:first-child{border-top-left-radius:9px}.tbl thead tr:first-child th:last-child{border-top-right-radius:9px}
.tbl td{padding:12px 14px;border-bottom:1px solid #eceff3;vertical-align:middle}.tbl tr:last-child td{border-bottom:0}.tbl td:first-child{font-weight:600}.tbl td .sub{overflow-wrap:break-word}.tbl .ang{text-align:right;font-variant-numeric:tabular-nums}
.aksi{display:flex;gap:6px;align-items:center;justify-content:flex-end}.aksi form{display:contents}.aksi .spasi{width:8px}
.tmb{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 12px;border:1px solid #9aa4b1;border-radius:7px;background:#fff;color:var(--text-dark);font:inherit;font-size:14px;font-weight:600;text-decoration:none;cursor:pointer;white-space:nowrap}
.tmb:hover{background:#eef2f7}.tmb.utama{background:var(--primary);border-color:var(--primary);color:#fff}.tmb.utama:hover{background:var(--primary-dark)}.tmb.hapus{color:#b3161f;border-color:#dfa9ad}.tmb.hapus:hover{background:#fbe9ea}.tmb.besar{min-height:44px;padding:0 18px;font-size:16px}
.tmb:focus-visible{outline:3px solid #5b93dd;outline-offset:2px}
.kode{font-family:ui-monospace,Consolas,monospace;font-weight:700;letter-spacing:1px;white-space:nowrap}
.angka4{display:flex;flex-wrap:wrap;gap:1px;background:var(--border-light);overflow:hidden;border:1px solid var(--border-light);border-radius:10px;margin-bottom:28px}
.angka4>*{flex:1 1 150px;background:#fff;padding:14px 20px;color:inherit;text-decoration:none}.angka4 b{display:block;font-size:28px;line-height:1.1;font-variant-numeric:tabular-nums}.angka4 span{color:var(--text-muted);font-size:15px}
.dua-kol{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 28px;align-items:start}
.maju{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:6px 26px;margin-top:14px}.maju a{color:inherit;text-decoration:none;padding:6px 0;font-weight:500}.maju a:hover{text-decoration:underline}.maju span{float:right;color:var(--text-muted);font-weight:400}.maju i{display:block;height:8px;border-radius:4px;background:var(--border-light);margin-top:5px;overflow:hidden}.maju i::after{content:"";display:block;height:100%;width:var(--p);background:var(--primary)}
.rinci{display:grid;grid-template-columns:minmax(130px,190px) minmax(0,1fr);font-size:16px}.rinci dt,.rinci dd{padding:9px 0;border-bottom:1px solid #eceff3}.rinci dt{color:var(--text-muted);padding-right:14px}.rinci dd{font-weight:500;overflow-wrap:anywhere}.rinci a{color:var(--primary)}.rinci>:nth-last-child(-n+2){border-bottom:0}
.daftar{padding-left:22px}.daftar li{padding:4px 0}.kunci{background:#eceff3;border-radius:8px;padding:11px 16px;margin-bottom:18px;font-size:15px}
.tautan{display:flex;align-items:center;flex-wrap:wrap;gap:10px 18px}.tautan .kode{font-size:24px}.tautan>div{flex:1 1 260px;min-width:0}
.hal{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-top:1px solid var(--border-light);font-size:15px}.hal div{display:flex;gap:8px}
.bar-simpan{position:sticky;bottom:0;z-index:20;background:#fff;border-top:1px solid #c5ccd5;margin:0 -32px -40px;padding:10px 32px;display:flex;align-items:center;justify-content:space-between;gap:14px}.bar-simpan[hidden]{display:none}
.geser{overflow-x:auto;-webkit-overflow-scrolling:touch}
@media(max-width:1023px){.bar-simpan{margin:0 -24px -36px;padding:10px 24px}}
@media(max-width:1100px){.dua-kol{grid-template-columns:minmax(0,1fr)}}
@media(max-width:768px){
.bar-simpan{margin:0 -16px -32px;padding:10px 16px}.angka4>*{flex-basis:40%;padding:12px 16px}
}
@media(max-width:1150px){
.tbl.kartu thead{display:none}.tbl.kartu,.tbl.kartu tbody{display:block}.tbl.kartu tr{display:block;padding:14px 16px;border-bottom:1px solid var(--border-light)}.tbl.kartu tr:last-child{border-bottom:0}
.tbl.kartu td{display:flex;justify-content:space-between;gap:16px;padding:3px 0;border:0;text-align:right}.tbl.kartu td::before{content:attr(data-l);color:var(--text-muted);font-weight:400;text-align:left;flex:none}
.tbl.kartu td:first-child{display:block;text-align:left;font-size:17px;padding-bottom:6px}.tbl.kartu td:first-child::before,.tbl.kartu td.aksi-sel::before{display:none}
.tbl.kartu .aksi-sel{display:block}.aksi{flex-wrap:wrap;justify-content:flex-start;padding-top:8px}.aksi .tmb{min-height:44px;flex:1 1 auto}.aksi .spasi{display:none}
}
@media(min-width:640px) and (max-width:1150px){.tbl.kartu tbody{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.tbl.kartu tr:nth-child(odd):not(:last-child){border-right:1px solid var(--border-light)}.tbl.kartu tr{display:flex;flex-direction:column}.tbl.kartu td.aksi-sel{margin-top:auto}}
@media(max-width:600px){.rinci{grid-template-columns:minmax(0,1fr)}.rinci dt{border:0;padding-bottom:0;font-size:14px}.rinci dd{padding-top:0}}

/* ===== huruf di HP: sedikit lebih kecil, area sentuh tetap besar ===== */
@media(max-width:600px){
body{font-size:14.5px}.topbar-title-text h5{font-size:17px}:root{--topbar-height:56px}html:root{--topbar-height:56px}
.main-content{padding:14px 14px 32px}.kepala{margin-bottom:10px}.kepala h2{font-size:17px}.kepala p,.main-content .alert,.pilih-pelatihan p,.kunci{font-size:14px}
.sub,.badge,.maju span,.angka4 span,.hal{font-size:13px}.angka4 b{font-size:22px}.papan{margin-bottom:20px}.papan.isi{padding:14px 16px}
.tbl,.tbl.kartu td{font-size:14px}.tbl.kartu td:first-child{font-size:15.5px}.tbl th{font-size:13px}.tmb{font-size:13.5px}.tmb.besar{font-size:14.5px;padding:0 14px}.tautan .kode{font-size:20px}.rinci{font-size:14.5px}.rinci dt{font-size:13px}
.form-label,.main-content label{font-size:14px}.main-content form h6.text-muted{font-size:16px!important}.card-header h6{font-size:16px}.main-content .btn{font-size:14px}
.sidebar-nav .nav-item a{font-size:15px}.sidebar-nav .nav-section-title{font-size:13px}
.tanya{font-size:14.5px;padding:18px}.tanya h2{font-size:18px}.tanya button{min-height:46px}
/* isian tetap 16px, karena di bawah itu iPhone memperbesar layar sendiri */
.main-content input,.main-content select,.main-content textarea,.tanya textarea{font-size:16px!important}
#pn{font-size:14.5px}#pn .pn-siapa h2{font-size:19px}#pn .pn-satu h2{font-size:17.5px}#pn .pn-aspek h3{font-size:16.5px}#pn small,#pn .redup,.pn-total small{font-size:13px}#pn .pn-pandu,#pn .pn-catat{font-size:13.5px}
#pn .pn-kotak{width:28px;height:28px}#pn .pn-cek>button:first-child,#pn .pn-org{min-height:52px;gap:11px}#pnOrang em,.hf-nilai b{font-size:16px}.pn-total b{font-size:21px}.pn-bawah .pn-lanjut{min-height:46px;font-size:14.5px!important;padding:0 15px}.pn-bawah .pn-mundur{min-height:46px;width:46px}.pn-bawah{padding:8px 14px}
.hf-ayat span{padding:4px 12px}.hf-nol,.hf-nilai b.belum{font-size:13.5px}
}

/* ===== ukuran untuk Plus Jakarta Sans, yang hurufnya lebih lebar ===== */
body,#pn{font-size:15px}.tbl{font-size:14px}.sidebar-nav .nav-item a{font-size:14.5px}.sidebar-brand .brand-text h6{font-size:17px}.topbar-title-text h5{font-size:20px}.kepala h2{font-size:18.5px}.sub,#pn small{font-size:13px}.tmb{font-size:13.5px}.tmb.besar{font-size:15px}.angka4 span,.kepala p{font-size:14px}.rinci{font-size:15px}.tanya{font-size:15px}.tanya h2{font-size:19px}
@media(max-width:600px){
body,#pn{font-size:13.5px}.topbar-title-text h5{font-size:16.5px}.kepala h2{font-size:16px}.sub,.badge,.maju span,.angka4 span,#pn small,#pn .redup,.pn-total small{font-size:12.5px}.kepala p{font-size:13px}.angka4 b{font-size:21px}
.tbl,.tbl.kartu td{font-size:13px}.tbl.kartu td:first-child{font-size:14.5px}.tbl th{font-size:12.5px}.tmb{font-size:12.5px}.tmb.besar{font-size:13.5px}.rinci,.tanya{font-size:13.5px}.tanya h2{font-size:17px}.sidebar-nav .nav-item a{font-size:14px}.form-label,.main-content label{font-size:13px}
#pn .pn-siapa h2{font-size:17.5px}#pn .pn-satu h2{font-size:16px}#pn .pn-aspek h3{font-size:15px}#pn .pn-pandu,#pn .pn-catat{font-size:13px}.pn-total b{font-size:20px}.pn-bawah .pn-lanjut{font-size:13.5px!important}
}
@media(min-width:1151px) and (max-width:1300px){.tbl{font-size:13px}.tbl th,.tbl td{padding-left:8px;padding-right:8px}.aksi .tmb{font-size:12.5px;padding-left:10px;padding-right:10px}}
</style>

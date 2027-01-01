{{-- Tema biru Borang Digital. Dipakai bersama oleh tampilan admin dan Super Admin. --}}
<link rel="icon" href="{{ route('logo') }}">
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
html:root{--primary:#1c4378;--primary-dark:#163660;--primary-light:#e6edf6;--accent:#1c4378;--bg-body:#f6f7f9;--text-dark:#1c2128;--text-muted:#58606b;--border-light:#dde1e7;--sidebar-width:236px;--topbar-height:64px;--shadow-sm:none;--shadow-md:none;--shadow-lg:0 8px 24px rgba(20,35,60,.12);--radius-md:8px;--radius-lg:10px;--dash-primary:#1c4378;--dash-primary-light:#e6edf6;--dash-border:#dde1e7;--dash-text:#1c2128;--dash-text-light:#58606b}
body,.form-control,.main-content input,.main-content select,.main-content textarea,.main-content button{font-family:Barlow,'Segoe UI',system-ui,sans-serif;letter-spacing:0}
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
@media(max-width:768px){.sidebar{width:272px}.main-content{padding:16px 16px 32px}.topbar{padding:0 10px}.topbar-title{gap:8px}.topbar-title-text h5{font-size:19px}.pilih-pelatihan label{flex-basis:100%}.pilih-pelatihan select{flex:1 1 100%}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;animation:none!important}}
</style>

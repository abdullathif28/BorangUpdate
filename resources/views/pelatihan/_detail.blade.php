{{-- Isi halaman detail pelatihan, dipakai admin dan Super Admin --}}
@php $link = $pelatihan->token_pendaftaran ? url('/daftar-peserta?token=' . $pelatihan->token_pendaftaran) : null; @endphp
@if($pelatihan->terkunci())<p class="kunci">Pelatihan ini sudah selesai dan dikunci. Datanya hanya bisa dilihat.</p>@endif

@if($link && $pelatihan->isAktif())
<section class="papan isi tautan">
    <div>Token pendaftaran peserta<br><span class="kode">{{ $pelatihan->token_pendaftaran }}</span><span class="sub">{{ $link }}</span></div>
    <button type="button" class="tmb utama besar" data-salin="{{ $link }}">Salin link</button>
    <a class="tmb besar" href="{{ $link }}" target="_blank" rel="noopener">Buka formulir</a>
</section>
@endif

<div class="angka4">
    <div><b>{{ $pelatihan->pesertas->count() }}</b><span>Peserta</span></div>
    <div><b>{{ $pelatihan->materi->count() }}</b><span>Materi</span></div>
    <div><b>{{ $pelatihan->imamahKajian->count() }}</b><span>Imamah dan kajian</span></div>
    <div><b>{{ $pelatihan->games->count() }}</b><span>Games</span></div>
    <div><b>{{ $pelatihan->ayatPelatihan->count() }}</b><span>Ayat hafalan</span></div>
</div>

<div class="dua-kol">
    <section>
        <div class="kepala"><h2>Pelaksanaan</h2></div>
        <dl class="papan isi rinci">
            <dt>Penyelenggara</dt><dd>{{ $pelatihan->penyelenggara }}</dd>
            <dt>Tanggal</dt><dd>{{ $pelatihan->getTanggalFormatted() }}</dd>
            <dt>Tempat</dt><dd>{{ $pelatihan->tempat_pelatihan }}</dd>
            <dt>Ketua Umum</dt><dd>{{ $pelatihan->nama_ketum }}<span class="sub">NBA {{ $pelatihan->nba_ketum ?: '-' }}</span></dd>
        </dl>
    </section>
    <section>
        <div class="kepala"><h2>Fasilitator</h2></div>
        <dl class="papan isi rinci">
            <dt>Master of Training</dt><dd>{{ $pelatihan->nama_mot ?: '-' }}<span class="sub">NBA {{ $pelatihan->nba_mot ?: '-' }}</span></dd>
            <dt>Asisten MOT</dt><dd>{{ $pelatihan->nama_asisten_mot ?: '-' }}@if($pelatihan->hp_asisten_mot)<br><a href="tel:{{ $pelatihan->hp_asisten_mot }}">{{ $pelatihan->hp_asisten_mot }}</a>@endif</dd>
            <dt>LFP</dt><dd>{{ $pelatihan->nama_lfp ?: '-' }}@if($pelatihan->email_lfp)<br><a href="mailto:{{ $pelatihan->email_lfp }}">{{ $pelatihan->email_lfp }}</a>@endif</dd>
        </dl>
    </section>
</div>

<div class="kepala"><h2>Sesi pelatihan</h2></div>
<div class="papan isi" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px 32px">
    @foreach([['Materi', $pelatihan->materi->sortBy('urutan'), 'nama_materi'], ['FGD', $pelatihan->fgd, 'nama_fgd'], ['Imamah dan kajian', $pelatihan->imamahKajian->sortBy('urutan'), 'nama_kajian'], ['Games', $pelatihan->games->sortBy('urutan'), 'nama_games'], ['Ayat hafalan', $pelatihan->ayatPelatihan->sortBy('urutan'), 'nama_ayat']] as [$judul, $isi, $kolom])
    <div><strong>{{ $judul }}</strong>
        @if($isi->isEmpty())<p class="sub">Belum ada</p>@else<ol class="daftar">@foreach($isi as $x)<li>{{ $x->$kolom }}</li>@endforeach</ol>@endif
    </div>
    @endforeach
</div>

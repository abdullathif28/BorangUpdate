{{-- Logo dari resources/syahadah/logo-ipm.png. Kalau belum ada, memakai ikon biasa. --}}
@if(app(\App\Services\DesainDokumen::class)->logo(40, 40))
    <img src="{{ route('logo') }}" alt="Logo IPM">
@else
    <i class="fas fa-graduation-cap"></i>
@endif

@if($errors->any())<div class="alert alert-danger" role="alert"><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif

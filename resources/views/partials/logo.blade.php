@php $teks = $teks ?? true; @endphp
<a href="{{ route('home') }}" class="logo">
    <img class="logo-mark" src="{{ asset('images/logo-mark.png') }}" alt="Logo UBHINUS">
    @if($teks)
        <span class="logo-text">
            <strong>UBHINUS</strong>
            <small>{{ $sub ?? 'Universitas Bhinneka Nusantara' }}</small>
        </span>
    @endif
</a>

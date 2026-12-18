@php
    $variant = $variant ?? 'light';
    $admin   = $admin ?? false;
    $user    = auth()->user();

    if ($admin) {
        $menu = [
            ['Dashboard', route('dashboard'), request()->routeIs('dashboard')],
            ['Data Alumni', route('alumni.kelola'), request()->routeIs('alumni.kelola', 'alumni.create', 'alumni.edit') && request('status') !== 'menunggu'],
            ['Verifikasi', route('alumni.kelola', ['status' => 'menunggu']), request()->routeIs('alumni.kelola') && request('status') === 'menunggu'],
            ['Direktori Alumni', route('alumni.index'), request()->routeIs('alumni.index', 'alumni.show')],
        ];
        if ($user && $user->hasRole('admin')) {
            $menu[] = ['Pengguna', route('pengguna.index'), request()->routeIs('pengguna.*')];
        }
        $menunggu = \App\Models\Alumni::where('status', 'menunggu')->count();
    } else {
        $menu = [
            ['Beranda', route('home'), request()->routeIs('home')],
            ['Tentang', route('tentang'), false],
            ['Direktori Alumni', route('alumni.index'), request()->routeIs('alumni.*')],
            ['Informasi', route('informasi'), false],
            ['Kontak', route('kontak'), false],
        ];
    }
@endphp
<header class="navbar navbar-{{ $variant }}">
    <div class="navbar-inner">
        @include('partials.logo', ['teks' => $variant === 'dark', 'sub' => $admin ? 'Alumni Portal' : null])
        <nav class="nav-links" aria-label="Navigasi utama">
            @foreach($menu as $m)
                <a href="{{ $m[1] }}" class="{{ $m[2] ? 'active' : '' }}">
                    {{ $m[0] }}
                    @if($admin && $m[0] === 'Verifikasi' && $menunggu > 0)<span class="badge-count">{{ $menunggu }}</span>@endif
                </a>
            @endforeach

            @auth
                @if(! $admin && $user->isStaff())
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @endif
                <span class="nav-user">
                    <span class="avatar avatar-xs">{{ strtoupper(mb_substr($user->name, 0, 2)) }}</span>
                    <span class="nav-user-name">{{ $user->name }} <em>{{ $user->role }}</em></span>
                </span>
                <form action="{{ route('logout') }}" method="post" class="logout-form">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $variant === 'dark' ? 'btn-white' : 'btn-outline' }}">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm {{ $variant === 'dark' ? 'btn-white' : 'btn-navy' }}">Login</a>
            @endauth
        </nav>
    </div>
</header>

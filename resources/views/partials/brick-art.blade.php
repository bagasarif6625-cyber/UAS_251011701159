{{-- Ilustrasi balok: setiap karakter pada $peta adalah satu balok. "O" = roda. --}}
@php
    $warna = ['Y' => '#FFD500', 'D' => '#C9A800', 'K' => '#2B2B2B', 'G' => '#8A8A93', 'W' => '#F4F4F5', 'R' => '#D9372B', 'N' => '#2F8F46'];
    $u = 24;
    $lebar = max(array_map('strlen', $peta)) * $u;
    $tinggi = count($peta) * $u + 24;
@endphp
<svg viewBox="0 0 {{ $lebar }} {{ $tinggi }}" class="{{ $class ?? '' }}" role="img" aria-label="{{ $label }}">
    @foreach ($peta as $b => $baris)
        @foreach (str_split($baris) as $k => $c)
            @if (isset($warna[$c]))
                <rect x="{{ $k * $u }}" y="{{ $b * $u + 8 }}" width="{{ $u }}" height="{{ $u }}" fill="{{ $warna[$c] }}" stroke="#000" stroke-opacity=".28"/>
                @if ($b === 0 || ($peta[$b - 1][$k] ?? '.') === '.')
                    <rect x="{{ $k * $u + 5 }}" y="{{ $b * $u + 2 }}" width="14" height="6" rx="2" fill="{{ $warna[$c] }}"/>
                @endif
            @endif
        @endforeach
    @endforeach
    @foreach ($peta as $b => $baris)
        @foreach (str_split($baris) as $k => $c)
            @if ($c === 'O')
                <circle cx="{{ $k * $u + 12 }}" cy="{{ $b * $u + 8 }}" r="34" fill="#111" stroke="#3f3f46" stroke-width="5"/>
                <circle cx="{{ $k * $u + 12 }}" cy="{{ $b * $u + 8 }}" r="15" fill="#A1A1AA"/>
                <circle cx="{{ $k * $u + 12 }}" cy="{{ $b * $u + 8 }}" r="6" fill="#FFD500"/>
            @endif
        @endforeach
    @endforeach
</svg>

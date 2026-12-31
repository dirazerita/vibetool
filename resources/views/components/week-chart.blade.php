@props(['sales', 'href', 'unit' => 'penjualan'])
{{-- Batang penjualan 7 hari terakhir. $sales berasal dari App\Support\WeeklySales. --}}
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'dk-card dk-chart']) }}>
    <div class="dk-chart-head">
        <div>
            <h2>Penjualan</h2>
            <p>{{ $sales['count'] ? $sales['count'] . ' ' . $unit . ' dalam' : 'Belum ada dalam' }} 7 hari terakhir</p>
        </div>
        <span class="dk-chart-total">Rp {{ number_format($sales['amount'], 0, ',', '.') }}</span>
    </div>
    <ul class="dk-bars">
        @foreach($sales['days'] as $i => $day)
            <li class="{{ $day['today'] ? 'is-today' : '' }}">
                <b>{{ $day['count'] ?: '' }}</b>
                <i style="--h:{{ $day['height'] }};--i:{{ $i }}"></i>
                <span>{{ $day['label'] }}<span class="sr-only">: {{ $day['count'] }} {{ $unit }}</span></span>
            </li>
        @endforeach
    </ul>
</a>

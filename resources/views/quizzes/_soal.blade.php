{{-- Soal beserta kuncinya. $jawaban berisi pilihan mahasiswa kalau dipakai untuk pembahasan. --}}
<div class="soal">
    <h3><span>{{ $nomor }}.</span> {{ $question->body }}</h3>
    <ul>
        @foreach ($question->options as $i => $pilihan)
            @php
                $benar = $i === $question->correct;
                $dipilih = isset($jawaban) && ($jawaban[$question->id] ?? null) === $i;
            @endphp
            <li @class(['benar' => $benar, 'salah' => $dipilih && ! $benar])>
                <i class="bi {{ $benar ? 'bi-check-circle-fill' : ($dipilih ? 'bi-x-circle-fill' : 'bi-circle') }}" aria-hidden="true"></i>
                <span>{{ $pilihan }}@if ($benar) <small>jawaban benar</small>@endif @if ($dipilih) <small>pilihanmu</small>@endif</span>
            </li>
        @endforeach
    </ul>
    @if (isset($jawaban) && ! array_key_exists($question->id, $jawaban)) <p class="small mb-0">Tidak dijawab.</p> @endif
</div>

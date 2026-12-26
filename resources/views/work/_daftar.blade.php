{{-- Tugas dan kuis dari sisi mahasiswa. $items dari WorkController::forStudent, $tampilMatkul menyebut mata kuliahnya. --}}
<ul class="panel-daftar">
    @foreach ($items as ['item' => $item, 'status' => $status, 'warna' => $warna, 'aksi' => $aksi])
        @php $kuis = $item instanceof \App\Models\Quiz; @endphp
        <li>
            <i class="ubin bi {{ $kuis ? 'bi-ui-radios' : 'bi-file-earmark-text' }}" aria-hidden="true"></i>
            <div class="teks">
                <h3>{{ $item->title }}</h3>
                <small>{{ $kuis ? "Kuis, {$item->duration} menit" : 'Tugas' }}@isset($tampilMatkul), {{ $item->course->name }}@endisset</small>
                <small>Batas {{ $item->due_text }}</small>
            </div>
            <div class="aksi align-items-center">
                <span class="lencana {{ $warna ? "lencana-{$warna}" : '' }}">{{ $status }}</span>
                <a href="{{ route($kuis ? 'mahasiswa.quizzes.show' : 'mahasiswa.assignments.show', [$item->course, $item]) }}" class="tombol-aksi"
                   aria-label="{{ $aksi }} {{ $item->title }}">{{ $aksi }}</a>
            </div>
        </li>
    @endforeach
</ul>

{{-- Materi dikelompokkan per pertemuan --}}
@foreach ($meetings as $meeting => $materials)
    <section class="panel materi" aria-labelledby="pertemuan-{{ $meeting }}">
        <div class="panel-kepala">
            <h2 id="pertemuan-{{ $meeting }}">Pertemuan {{ $meeting }}</h2>
        </div>
        <ul class="panel-daftar">
            @foreach ($materials as $material)
                @include('materials._item')
            @endforeach
        </ul>
    </section>
@endforeach

{{-- Isian satu soal. Baris yang dikosongkan tidak ikut jadi pilihan. --}}
@csrf
<div class="col-12">
    <label for="body" class="form-label">Pertanyaan</label>
    <textarea id="body" name="body" rows="3" maxlength="2000" required class="form-control @error('body') is-invalid @enderror"
              @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $question->body) }}</textarea>
    @error('body') <div id="body-error" class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<fieldset class="col-12">
    <legend class="form-label">Pilihan jawaban</legend>
    <p class="form-text mt-0">Isi dua sampai lima pilihan, lalu tandai bulatan di jawaban yang benar.</p>
    @foreach (\App\Models\Question::LETTERS as $i => $huruf)
        <div class="isi-pilihan">
            <label><input type="radio" name="correct" value="{{ $i }}" required class="form-check-input" @checked((string) old('correct', $question->correct) === (string) $i)>
                <span class="visually-hidden">Jawaban benar: </span>{{ $huruf }}</label>
            <input type="text" name="options[{{ $i }}]" maxlength="500" class="form-control" @required($i < 2)
                   value="{{ old("options.{$i}", $question->options[$i] ?? '') }}" aria-label="Pilihan {{ $huruf }}">
        </div>
    @endforeach
    @if ($errors->hasAny(['options', 'options.*', 'correct']))
        <div class="invalid-feedback d-block" role="alert">{{ $errors->first('options') ?: ($errors->first('options.*') ?: $errors->first('correct')) }}</div>
    @endif
</fieldset>

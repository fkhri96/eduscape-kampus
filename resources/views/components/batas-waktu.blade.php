{{-- Isian batas waktu dalam WIB untuk model yang memakai HasDeadline --}}
@props(['pemilik'])
<label for="due_at" class="form-label">Batas waktu (WIB)</label>
<input type="datetime-local" id="due_at" name="due_at" required max="2099-12-31T23:59"
       class="form-control @error('due_at') is-invalid @enderror"
       value="{{ old('due_at', $pemilik->due_input) }}" @error('due_at') aria-invalid="true" aria-describedby="due_at-error" @enderror>
@error('due_at') <div id="due_at-error" class="invalid-feedback">{{ $message }}</div> @enderror

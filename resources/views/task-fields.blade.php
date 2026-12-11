@php
    $name = old('name', $task->name ?? '');
    $description = old('description', $task->description ?? '');
@endphp
<div class="mb-3">
    <label class="form-label" for="name">Nama tugas</label>
    <input class="form-control @error('name') is-invalid @enderror"
           id="name" name="name" value="{{ is_string($name) ? $name : '' }}"
           maxlength="255" required @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
    @error('name') <div class="invalid-feedback" id="name-error">{{ $message }}</div> @enderror
</div>
<div class="mb-4">
    <label class="form-label" for="description">Deskripsi</label>
    <textarea class="form-control @error('description') is-invalid @enderror"
              id="description" name="description" rows="4"
              maxlength="4000" required @error('description') aria-invalid="true" aria-describedby="description-error" @enderror>{{ is_string($description) ? $description : '' }}</textarea>
    @error('description') <div class="invalid-feedback" id="description-error">{{ $message }}</div> @enderror
</div>

@php
    $name = old('name');
    $email = old('email');
@endphp
@if ($register)
    <div class="mb-3">
        <label class="form-label" for="name">Nama</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name"
               value="{{ is_string($name) ? $name : '' }}" required maxlength="100" autocomplete="name"
               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
        @error('name') <div class="invalid-feedback" id="name-error">{{ $message }}</div> @enderror
    </div>
@endif
<div class="mb-3">
    <label class="form-label" for="email">Email</label>
    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email"
           value="{{ is_string($email) ? $email : '' }}" required maxlength="255" autocomplete="email"
           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
    @error('email') <div class="invalid-feedback" id="email-error">{{ $message }}</div> @enderror
</div>
<div class="{{ $register ? 'mb-3' : 'mb-4' }}">
    <label class="form-label" for="password">Kata sandi</label>
    <input class="form-control @error('password') is-invalid @enderror" id="password" name="password"
           type="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}"
           required maxlength="72"
           @if ($register) minlength="8" @endif
           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
    @error('password') <div class="invalid-feedback" id="password-error">{{ $message }}</div> @enderror
</div>
@if ($register)
    <div class="mb-4">
        <label class="form-label" for="password_confirmation">Konfirmasi kata sandi</label>
        <input class="form-control" id="password_confirmation" name="password_confirmation"
               type="password" autocomplete="new-password" required minlength="8" maxlength="72">
    </div>
@endif

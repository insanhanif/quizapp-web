{{-- =========================
    DATA AKUN
========================= --}}

<h5 class="fw-bold mb-3">Data Akun</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input
            type="text"
            name="name"
            value="{{ old('name', $teacher->user->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $teacher->user->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror">
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Password
            @isset($teacher)
            <small class="text-muted">(Kosongkan jika tidak ingin diubah)</small>
            @endisset
        </label>

        <input
            type="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror">

        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">
            Konfirmasi Password
            @isset($teacher)
            <small class="text-muted">(Kosongkan jika tidak ingin diubah)</small>
            @endisset
        </label>

        <input
            type="password"
            name="password_confirmation"
            class="form-control">
    </div>
</div>

<hr>

{{-- =========================
    DATA GURU
========================= --}}

<h5 class="fw-bold mb-3">Data Guru</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">NIP</label>
        <input
            type="text"
            name="nip"
            value="{{ old('nip', $teacher->nip ?? '') }}"
            class="form-control @error('nip') is-invalid @enderror">
        @error('nip')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="gender" class="form-select @error('gender') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('gender', $teacher->gender ?? '') == 'L')>Laki-laki</option>
            <option value="P" @selected(old('gender', $teacher->gender ?? '') == 'P')>Perempuan</option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor HP</label>
        <input type="text" name="phone" value="{{ old('phone', $teacher->phone ?? '') }}" class="form-control">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="address" rows="3" class="form-control">{{ old('address', $teacher->address ?? '') }}</textarea>
    </div>
</div>

<hr>

{{-- =========================
    MATA PELAJARAN
========================= --}}

<h5 class="fw-bold mb-3">Mata Pelajaran</h5>

<div class="row">
    @foreach($subjects as $subject)
    <div class="col-md-4 mb-2">
        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="subjects[]"
                value="{{ $subject->id }}"
                id="subject{{ $subject->id }}"
                @checked(collect(old('subjects', isset($teacher) ? $teacher->subjects->pluck('id')->toArray() : []))->contains($subject->id))
            >
            <label class="form-check-label" for="subject{{ $subject->id }}">
                {{ $subject->name }}
            </label>
        </div>
    </div>
    @endforeach
</div>

<hr>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('administrator.teachers.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        Simpan
    </button>
</div>
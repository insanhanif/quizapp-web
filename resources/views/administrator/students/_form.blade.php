<div class="row">
    {{-- Nama --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $student->user->name ?? '') }}">

        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input
            type="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $student->user->email ?? '') }}">

        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Password --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">
            Password
            @isset($student)
            <small class="text-muted">(Kosongkan jika tidak diubah)</small>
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

    {{-- Konfirmasi Password --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            class="form-control">
    </div>

    {{-- NIS --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">NIS</label>
        <input
            type="text"
            name="nis"
            class="form-control @error('nis') is-invalid @enderror"
            value="{{ old('nis', $student->nis ?? '') }}">

        @error('nis')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Kelas --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Kelas</label>

        <select
            name="classroom_id"
            class="form-select @error('classroom_id') is-invalid @enderror">
            <option value="">-- Pilih Kelas --</option>

            @foreach($classrooms as $classroom)
            <option
                value="{{ $classroom->id }}"
                @selected(old('classroom_id', $student->classroom_id ?? '') == $classroom->id)
                >
                {{ $classroom->name }}
            </option>
            @endforeach
        </select>

        @error('classroom_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Jenis Kelamin --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>

        <select
            name="gender"
            class="form-select @error('gender') is-invalid @enderror">
            <option value="">-- Pilih --</option>

            <option
                value="L"
                @selected(old('gender', $student->gender ?? '') == 'L')
                >
                Laki-laki
            </option>

            <option
                value="P"
                @selected(old('gender', $student->gender ?? '') == 'P')
                >
                Perempuan
            </option>
        </select>

        @error('gender')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nomor HP --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Nomor HP</label>

        <input
            type="text"
            name="phone"
            class="form-control @error('phone') is-invalid @enderror"
            value="{{ old('phone', $student->phone ?? '') }}">

        @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Alamat --}}
    <div class="col-12 mb-3">
        <label class="form-label">Alamat</label>

        <textarea
            name="address"
            rows="3"
            class="form-control @error('address') is-invalid @enderror">{{ old('address', $student->address ?? '') }}</textarea>

        @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr>

<div class="d-flex justify-content-end gap-2">
    <a
        href="{{ route('administrator.students.index') }}"
        class="btn btn-secondary">
        Batal
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-2"></i>
        Simpan
    </button>
</div>
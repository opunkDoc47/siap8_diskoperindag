@php
    $name = old('name', isset($event) ? $event->name : '');
    $category = old('category', isset($event) ? $event->category : '');
    $location = old('location', isset($event) ? $event->location : '');
    $startDate = old('start_date', isset($event) && $event->start_date ? $event->start_date->format('Y-m-d') : '');
    $endDate = old('end_date', isset($event) && $event->end_date ? $event->end_date->format('Y-m-d') : '');
    $tenantQuota = old('tenant_quota', isset($event) ? $event->tenant_quota : '');
    $status = old('status', isset($event) ? $event->status : '');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="name" class="block font-medium text-on-surface mb-2">Nama Event <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ $name }}" required maxlength="255"
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category" class="block font-medium text-on-surface mb-2">Kategori <span class="text-red-500">*</span></label>
        <select id="category" name="category" required
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @foreach (['Lokal', 'Nasional', 'Internasional'] as $option)
                <option value="{{ $option }}" {{ $category === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="location" class="block font-medium text-on-surface mb-2">Lokasi <span class="text-red-500">*</span></label>
        <input type="text" id="location" name="location" value="{{ $location }}" required maxlength="255"
            placeholder="Contoh: GOR TGH. Lalu M. Zainuddin Abdul Madjid"
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
        @error('location')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="block font-medium text-on-surface mb-2">Status <span class="text-red-500">*</span></label>
        <select id="status" name="status" required
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
            @foreach (['Pendaftaran Dibuka', 'Berjalan', 'Selesai', 'Dibatalkan'] as $option)
                <option value="{{ $option }}" {{ $status === $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="start_date" class="block font-medium text-on-surface mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
        <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" required
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
        @error('start_date')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="end_date" class="block font-medium text-on-surface mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
        <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" required
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
        @error('end_date')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tenant_quota" class="block font-medium text-on-surface mb-2">Kuota Tenant <span class="text-red-500">*</span></label>
        <input type="number" id="tenant_quota" name="tenant_quota" value="{{ $tenantQuota }}" required min="0"
            class="w-full rounded-md border-outline-variant/50 focus:border-primary focus:ring focus:ring-primary/20">
        @error('tenant_quota')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

@php($template = \App\Http\Controllers\BuilderController::TEMPLATES[$draft['template'] ?? 'minimalist'])
@foreach([
    'education' => [$template['education_heading'], 'Tambahkan pendidikan, pelatihan, atau sertifikasi yang mendukung bidang Anda.', ['school' => ['Institusi', 'Contoh: universitas, akademi, atau lembaga sertifikasi', 180], 'degree' => ['Jurusan / kualifikasi', 'Contoh: S1 Arsitektur atau sertifikasi profesional', 180], 'period' => ['Periode', 'Contoh: 2020 - 2024', 80]]],
    'experience' => [$template['experience_heading'], 'Ceritakan peran, kontribusi, klien, dan dampak pekerjaan Anda.', ['company' => ['Perusahaan / klien', 'Contoh: Studio Kreatif', 180], 'role' => ['Posisi / peran', 'Contoh: Designer', 180], 'period' => ['Periode', 'Contoh: 2024 - Sekarang', 80], 'description' => ['Kontribusi & pencapaian', 'Jelaskan tanggung jawab, proses kerja, dan hasil yang terukur...', 2000]]],
] as $group => [$title, $description, $fields])
<section class="form-card" data-repeat-group="{{ $group }}">
    <div class="card-heading"><span class="section-icon" aria-hidden="true">{{ $loop->iteration === 1 ? '02' : '03' }}</span><div><h2>{{ $title }}</h2><p>{{ $description }} Opsional.</p></div></div>
    <div data-rows>
        @foreach(old($group, $draft[$group] ?? [[]]) as $index => $row)
            @include('builder.row', ['group' => $group, 'index' => $index, 'row' => $row, 'fields' => $fields])
        @endforeach
    </div>
    <template data-row-template>@include('builder.row', ['group' => $group, 'index' => '__INDEX__', 'row' => [], 'fields' => $fields])</template>
    <button type="button" class="button add-button" data-add>+ Tambah {{ strtolower($title) }}</button>
</section>
@endforeach

@php($template = \App\Http\Controllers\BuilderController::TEMPLATES[$draft['template'] ?? 'minimalist'])
<section class="form-card">
    <div class="card-heading"><span class="section-icon" aria-hidden="true">04</span><div><h2>{{ $template['skills_heading'] }}</h2><p>Tuliskan kemampuan, perangkat, layanan, atau bidang kerja yang relevan. Opsional.</p></div></div>
    <div class="field"><label for="skills">Keahlian / perangkat</label><textarea id="skills" name="skills" rows="3" maxlength="1000" placeholder="Pisahkan dengan koma">{{ old('skills', implode(', ', $draft['skills'] ?? [])) }}</textarea><span class="field-help">Pisahkan setiap item dengan koma.</span></div>
</section>
@php($fields = ['title' => [$template['project_label'], 'Contoh: proyek pilihan yang paling mewakili karya Anda', 180], 'url' => ['Tautan proyek (opsional)', 'https://...', 2048], 'description' => ['Cerita, proses & hasil', 'Jelaskan konteks, kontribusi, proses, dan hasil karya ini.', 2000]])
<section class="form-card" data-repeat-group="projects">
    <div class="card-heading"><span class="section-icon" aria-hidden="true">05</span><div><h2>{{ $template['project_heading'] }}</h2><p>{{ $template['project_prompt'] }} Opsional. Tautan menjadi tombol pada website dan alamat referensi tertulis di PDF.</p></div></div>
    <div data-rows>@foreach(old('projects', $draft['projects'] ?? [[]]) as $index => $row)@include('builder.row', ['group' => 'projects', 'index' => $index, 'row' => $row, 'fields' => $fields])@endforeach</div>
    <template data-row-template>@include('builder.row', ['group' => 'projects', 'index' => '__INDEX__', 'row' => [], 'fields' => $fields])</template>
    <button type="button" class="button add-button" data-add>+ Tambah proyek</button>
</section>

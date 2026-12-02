<div class="template-grid">
    @foreach(\App\Http\Controllers\BuilderController::TEMPLATES as $key => $template)
        <div class="template-option">
            <label class="template-choice">
            <input type="radio" name="template" value="{{ $key }}" @checked(old('template', $draft['template'] ?? 'minimalist') === $key) required>
            <span class="template-visual {{ $key }}" aria-hidden="true"><span class="mini-nav">YOUR NAME <span>ABOUT &nbsp; WORK</span></span><span class="mini-avatar">N</span><span class="mini-eyebrow">{{ $template['name'] }}</span><span class="mini-title">{{ $template['headline'] }}</span><span class="mini-description"></span><span class="mini-cta">Lihat karya</span><span class="mini-projects"><i></i><i></i><i></i></span></span>
            <span class="template-label"><span class="template-category">{{ $template['category'] }}</span><strong>{{ $template['name'] }}</strong><span>{{ $template['description'] }}</span></span>
            </label>
            <button class="template-use" type="submit" name="template" value="{{ $key }}" aria-label="Lanjutkan dengan template {{ $template['name'] }}">Lanjutkan</button>
        </div>
    @endforeach
</div>
<div class="help-card"><strong>Pilih gaya yang cocok dengan bidang Anda.</strong><p>Setiap template menyesuaikan judul bagian dan kolom sorotan dengan jenis portofolionya. Data pribadi, pengalaman, pendidikan, dan proyek tetap dapat digunakan saat Anda mengganti template. Semua tampilan menyesuaikan desktop maupun ponsel.</p></div>

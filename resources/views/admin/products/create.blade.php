@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<div class="dk-head">
    <div>
        <a class="dk-back" href="{{ route('admin.products.index') }}"><x-icon name="back"/>Kelola Produk</a>
        <h1>Tambah Produk</h1>
    </div>
</div>

{{-- AI Agent: membuat produk dan landing page dari link repo. --}}
<section class="vt-aurora dk-ai" x-data="aiAgent()">
    <div>
        <h2>Buat produk dengan AI Agent</h2>
        <p>Tempel link repo GitHub. AI membaca repo, menulis judul dan deskripsi, membuat thumbnail, lalu menyusun landing page-nya. Memakai FAL.AI.</p>
    </div>
    <div class="dk-ai-box">
        <div x-show="!running && !done && !error">
            <label for="repo_url" class="dk-label">Link Repo atau Halaman Produk</label>
            <div class="dk-ai-row">
                <input type="url" id="repo_url" x-model="repoUrl" placeholder="https://github.com/username/nama-repo" class="dk-input" :disabled="running">
                <button type="button" @click="run()" :disabled="!repoUrl || running" class="dk-btn dk-btn-lime">Jalankan AI Agent</button>
            </div>
            <label class="dk-check mt-4"><input type="checkbox" x-model="activate" class="dk-checkbox">Langsung aktifkan produk setelah dibuat. Harga bisa diedit belakangan.</label>
        </div>
        <div x-show="running || done || error" x-cloak role="status">
            <ol class="dk-steps">
                <template x-for="(step, i) in steps" :key="i"><li :data-state="step.state" x-text="step.label"></li></template>
            </ol>
            <p x-show="error" x-cloak class="dk-alert dk-alert-error mt-4 mb-0" x-text="error"></p>
            <button type="button" x-show="error" x-cloak @click="reset()" class="dk-btn dk-btn-lime mt-4">Coba Lagi</button>
            <p x-show="done" x-cloak class="dk-alert dk-alert-success mt-4 mb-0">Produk dan landing page berhasil dibuat. Membuka tab Landing Page AI…</p>
        </div>
    </div>
</section>

<script>
function aiAgent() {
    return {
        repoUrl: '',
        activate: true,
        running: false,
        done: false,
        error: null,
        steps: [],
        reset() { this.running = false; this.done = false; this.error = null; this.steps = []; },
        async post(url, body) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                        || '{{ csrf_token() }}',
                },
                body: JSON.stringify(body),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.ok) {
                throw new Error(data.message || ('Gagal (HTTP ' + res.status + ')'));
            }
            return data;
        },
        async run() {
            this.reset();
            this.running = true;
            this.steps = [
                { label: 'Membaca repo dan menyusun data produk…', state: 'run' },
                { label: 'Membuat thumbnail produk (FLUX)…', state: 'pending' },
                { label: 'Menambahkan produk…', state: 'pending' },
                { label: 'Menyusun landing page…', state: 'pending' },
            ];
            try {
                const analysis = await this.post('{{ route('admin.ai-agent.analyze') }}', { repo_url: this.repoUrl });
                this.steps[0].state = 'done';
                this.steps[0].label = 'Data produk siap: "' + analysis.title + '"';
                // Isi juga form manual di bawah, biar hasil AI terlihat & bisa diedit.
                try {
                    document.getElementById('title').value = analysis.title;
                    document.getElementById('description').value = analysis.description;
                    document.getElementById('product_type').value = analysis.product_type;
                    document.getElementById('price').value = analysis.price_suggestion;
                    document.getElementById('title').dispatchEvent(new Event('input'));
                    document.getElementById('product_type').dispatchEvent(new Event('change'));
                } catch (e) { /* form manual opsional */ }

                this.steps[1].state = 'run';
                const thumb = await this.post('{{ route('admin.ai-agent.thumbnail') }}', { prompt: analysis.thumbnail_prompt });
                this.steps[1].state = 'done';
                this.steps[1].label = 'Thumbnail dibuat';

                this.steps[2].state = 'run';
                const product = await this.post('{{ route('admin.ai-agent.create-product') }}', {
                    title: analysis.title,
                    description: analysis.description,
                    product_type: analysis.product_type,
                    price: analysis.price_suggestion,
                    thumbnail_path: thumb.thumbnail_path,
                    repo_url: this.repoUrl,
                    activate: this.activate,
                });
                this.steps[2].state = 'done';
                this.steps[2].label = 'Produk ditambahkan';

                this.steps[3].state = 'run';
                const lpUrl = '{{ url('admin/ai-agent/landing-page') }}/' + product.product_id;
                await this.post(lpUrl, { summary: analysis.summary + '\n\nPoin jual:\n- ' + (analysis.selling_points || []).join('\n- ') });
                this.steps[3].state = 'done';
                this.steps[3].label = 'Landing page selesai dan dipublikasikan';

                this.done = true;
                setTimeout(() => { window.location.href = product.lp_ai_url; }, 1200);
            } catch (e) {
                this.error = e.message;
                this.steps.forEach(s => { if (s.state === 'run') s.state = 'fail'; });
            } finally {
                this.running = this.done; // biarkan log tampil saat redirect
            }
        },
    };
}
</script>

<h2 class="dk-tile-title mb-4 mt-6">Atau isi manual</h2>
@include('admin.products._form')
@endsection

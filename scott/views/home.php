<?php require_once __DIR__ . '/layout/header.php'; ?>

<section class="hero text-center mb-10">
    <div class="hero-badge inline-flex items-center gap-[6px] px-[14px] py-[6px] bg-[#6366f1]/[0.12] border border-[#6366f1]/30 rounded-[30px] text-[#a5b4fc] text-[0.85rem] font-semibold mb-4">✨ Suara Anda Menentukan Masa Depan OSIS</div>
    <h1 class="hero-title text-[2.5rem] max-sm:text-[1.8rem] font-extrabold leading-[1.2] mb-3">Pemilihan Ketua & Wakil Ketua OSIS <span class="bg-gradient-to-br from-[#6366f1] to-[#06b6d4] bg-clip-text text-transparent">Masa Bakti 2026/2027</span></h1>
    <p class="hero-subtitle text-[#9ca3af] text-[1rem] max-w-[600px] mx-auto">Gunakan hak pilih Anda secara bijak, jujur, dan adil. Pilih calon pemimpin OSIS terbaik untuk kemajuan sekolah kita.</p>
</section>

<!-- Tab Navigation -->
<div class="tab-navigation flex justify-center gap-2 mb-8 bg-[#0f172a]/60 p-[6px] rounded-[40px] w-fit mx-auto border border-[rgba(255,255,255,0.08)]">
    <button class="tab-btn active px-[22px] py-[10px] rounded-[30px] border-none bg-transparent text-[#9ca3af] font-semibold text-[0.9rem] cursor-pointer transition-all duration-200" id="tab-candidates">📋 Daftar Calon</button>
    <button class="tab-btn px-[22px] py-[10px] rounded-[30px] border-none bg-transparent text-[#9ca3af] font-semibold text-[0.9rem] cursor-pointer transition-all duration-200" id="tab-results">📊 Hasil Perolehan Suara</button>
</div>

<!-- Section 1: Candidates View -->
<div id="candidates-container" class="candidates-grid grid grid-cols-[repeat(auto-fit,minmax(320px,1fr))] max-sm:grid-cols-1 gap-6 mb-10">
    <!-- Rendered dynamically by JavaScript (app.js) -->
</div>

<!-- Section 2: Live Results View -->
<div id="view-results" style="display: none;">
    <div class="results-card bg-[rgba(18,24,38,0.75)] border border-[rgba(255,255,255,0.08)] rounded-[18px] p-[30px] backdrop-blur-[16px] mb-10">
        <div class="results-header flex justify-between items-center mb-6">
            <div>
                <h2 class="text-[1.4rem] font-bold">Statistik Voting Real-Time</h2>
                <div id="total-votes-badge" class="text-[#06b6d4] font-semibold text-[0.9rem] mt-1">Total Suara Masuk: 0</div>
            </div>
            <button class="btn btn-danger px-[18px] py-[10px] rounded-[12px] bg-[#f43f5e]/15 text-[#f43f5e] border border-[#f43f5e]/30 hover:bg-[#f43f5e]/25 font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200" id="btn-reset-votes">Reset Suara (DELETE API)</button>
        </div>
        <div id="results-container">
            <!-- Rendered dynamically by JavaScript -->
        </div>
    </div>
</div>

<!-- Modal 1: Voting Confirmation Form -->
<div class="modal-backdrop fixed inset-0 w-screen h-screen bg-black/75 backdrop-blur-[8px] z-[999] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-200" id="vote-modal">
    <div class="modal bg-[#111827] border border-[rgba(99,102,241,0.4)] rounded-[18px] w-[90%] max-w-[520px] p-[28px] shadow-[0_20px_50px_rgba(0,0,0,0.6)] scale-95 transition-transform duration-200">
        <div class="modal-header flex justify-between items-center mb-5 border-b border-[rgba(255,255,255,0.08)] pb-3">
            <div class="modal-title text-[1.2rem] font-bold">Konfirmasi Voting</div>
            <button class="close-btn bg-none border-none text-[#9ca3af] text-[1.4rem] cursor-pointer hover:text-white">&times;</button>
        </div>
        <div class="alert hidden p-[12px_16px] rounded-[12px] mb-4 text-[0.88rem]" id="vote-alert"></div>
        <form id="vote-form">
            <p class="text-[#9ca3af] text-[0.9rem] mb-4">
                Anda akan memberikan suara untuk pasangan calon: <br>
                <strong id="vote-candidate-name" class="text-[#06b6d4] text-[1rem]">-</strong>
            </p>
            <div class="form-group mb-4">
                <label class="form-label block text-[0.85rem] font-semibold text-[#9ca3af] mb-[6px]" for="voter-code">Masukkan NIS / Kode Pemilih Anda:</label>
                <input type="text" id="voter-code" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200" placeholder="Contoh: NIS12345" required autocomplete="off">
                <span class="text-[0.75rem] text-[#6b7280] block mt-1">Setiap NIS hanya dapat memilih 1 kali.</span>
            </div>
            <div class="flex gap-[10px] mt-5">
                <button type="button" class="btn btn-secondary modal-close-trigger flex-1 px-[18px] py-[10px] rounded-[12px] bg-white/[0.06] text-[#f3f4f6] border border-[rgba(255,255,255,0.08)] hover:bg-white/[0.12] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200">Batal</button>
                <button type="submit" class="btn btn-primary flex-1 px-[18px] py-[10px] rounded-[12px] bg-gradient-to-br from-[#6366f1] to-[#8b5cf6] text-white shadow-[0_4px_12px_rgba(99,102,241,0.35)] hover:opacity-92 hover:shadow-[0_6px_18px_rgba(99,102,241,0.35)] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200">Kirim Voting</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Candidate Visi & Misi Detail -->
<div class="modal-backdrop fixed inset-0 w-screen h-screen bg-black/75 backdrop-blur-[8px] z-[999] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-200" id="detail-modal">
    <div class="modal bg-[#111827] border border-[rgba(99,102,241,0.4)] rounded-[18px] w-[90%] max-w-[600px] p-[28px] shadow-[0_20px_50px_rgba(0,0,0,0.6)] scale-95 transition-transform duration-200">
        <div class="modal-header flex justify-between items-center mb-5 border-b border-[rgba(255,255,255,0.08)] pb-3">
            <div class="modal-title text-[1.2rem] font-bold">Detail Visi & Misi Paslon</div>
            <button class="close-btn bg-none border-none text-[#9ca3af] text-[1.4rem] cursor-pointer hover:text-white">&times;</button>
        </div>
        <div class="text-center mb-4">
            <img id="detail-img" src="" alt="" class="w-[100px] h-[100px] rounded-full object-cover border-2 border-[#6366f1] mx-auto">
            <h3 id="detail-name" class="text-[1.3rem] mt-2 font-bold"></h3>
            <div id="detail-class" class="text-[#06b6d4] text-[0.88rem] font-semibold"></div>
        </div>
        <div class="mb-4">
            <div class="section-label text-[0.75rem] font-bold uppercase text-[#6b7280] tracking-[0.5px] mb-1">VISI</div>
            <p id="detail-vision" class="text-[#9ca3af] text-[0.92rem] leading-[1.5]"></p>
        </div>
        <div>
            <div class="section-label text-[0.75rem] font-bold uppercase text-[#6b7280] tracking-[0.5px] mb-1">MISI</div>
            <pre id="detail-mission" class="text-[#9ca3af] text-[0.9rem] leading-[1.6] whitespace-pre-wrap font-sans"></pre>
        </div>
        <div class="mt-5 text-right">
            <button type="button" class="btn btn-secondary modal-close-trigger px-[18px] py-[10px] rounded-[12px] bg-white/[0.06] text-[#f3f4f6] border border-[rgba(255,255,255,0.08)] hover:bg-white/[0.12] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal 3: Admin Add/Edit Candidate -->
<div class="modal-backdrop fixed inset-0 w-screen h-screen bg-black/75 backdrop-blur-[8px] z-[999] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-200" id="candidate-modal">
    <div class="modal bg-[#111827] border border-[rgba(99,102,241,0.4)] rounded-[18px] w-[90%] max-w-[520px] p-[28px] shadow-[0_20px_50px_rgba(0,0,0,0.6)] scale-95 transition-transform duration-200">
        <div class="modal-header flex justify-between items-center mb-5 border-b border-[rgba(255,255,255,0.08)] pb-3">
            <div class="modal-title text-[1.2rem] font-bold" id="modal-candidate-title">Tambah Kandidat OSIS Baru</div>
            <button class="close-btn bg-none border-none text-[#9ca3af] text-[1.4rem] cursor-pointer hover:text-white">&times;</button>
        </div>
        <div class="alert hidden p-[12px_16px] rounded-[12px] mb-4 text-[0.88rem]" id="candidate-alert"></div>
        <form id="candidate-form">
            <input type="hidden" id="candidate-id" value="">
            <div class="form-group mb-4">
                <label class="form-label block text-[0.85rem] font-semibold text-[#9ca3af] mb-[6px]" for="input-name">Nama Pasangan Calon:</label>
                <input type="text" id="input-name" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200" placeholder="Contoh: 04. Rizky & Maya" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label block text-[0.85rem] font-semibold text-[#9ca3af] mb-[6px]" for="input-class">Kelas:</label>
                <input type="text" id="input-class" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200" placeholder="Contoh: XI MIPA 2 & XI IPS 1" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label block text-[0.85rem] font-semibold text-[#9ca3af] mb-[6px]" for="input-vision">Visi:</label>
                <textarea id="input-vision" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200 resize-y min-h-[80px]" placeholder="Tuliskan visi paslon..." required></textarea>
            </div>
            <div class="form-group mb-4">
                <label class="form-label block text-[0.85rem] font-semibold text-[#9ca3af] mb-[6px]" for="input-mission">Misi:</label>
                <textarea id="input-mission" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200 resize-y min-h-[80px]" placeholder="Tuliskan poin-poin misi paslon..." required></textarea>
            </div>
            <div class="form-group mb-4">
                <label class="form-label block text-[0.85rem] font-semibold text-[#9ca3af] mb-[6px]">Foto Paslon (Pilih File / Upload):</label>
                <input type="file" id="input-file-photo" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200 mb-2" accept="image/*">
                <input type="url" id="input-photo" class="form-control w-full px-[14px] py-[12px] bg-white/5 border border-[rgba(255,255,255,0.08)] rounded-[12px] text-white text-[0.95rem] outline-none focus:border-[#6366f1] focus:shadow-[0_0_10px_rgba(99,102,241,0.35)] transition-colors duration-200" placeholder="Atau masukkan URL foto (https://...)">
            </div>
            <div class="flex gap-[10px] mt-5">
                <button type="button" class="btn btn-secondary modal-close-trigger flex-1 px-[18px] py-[10px] rounded-[12px] bg-white/[0.06] text-[#f3f4f6] border border-[rgba(255,255,255,0.08)] hover:bg-white/[0.12] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200">Batal</button>
                <button type="submit" class="btn btn-primary flex-1 px-[18px] py-[10px] rounded-[12px] bg-gradient-to-br from-[#6366f1] to-[#8b5cf6] text-white shadow-[0_4px_12px_rgba(99,102,241,0.35)] hover:opacity-92 hover:shadow-[0_6px_18px_rgba(99,102,241,0.35)] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200">Simpan Kandidat</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>

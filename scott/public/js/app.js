document.addEventListener('DOMContentLoaded', () => {
    // Initialize Particles.js background
    if (typeof particlesJS !== 'undefined') {
        particlesJS('particles-js', {
            particles: {
                number: { value: 65 },
                color: { value: '#6366f1' },
                line_linked: { color: '#8b5cf6' }
            }
        });
    }

    // State Variables
    let candidatesData = [];
    let selectedCandidateId = null;

    // DOM Elements
    const candidatesContainer = document.getElementById('candidates-container');
    const viewCandidatesSection = document.getElementById('candidates-container');
    const resultsContainer = document.getElementById('results-container');
    const viewResultsSection = document.getElementById('view-results');
    const totalVotesBadge = document.getElementById('total-votes-badge');

    // Modals
    const voteModal = document.getElementById('vote-modal');
    const detailModal = document.getElementById('detail-modal');
    const candidateModal = document.getElementById('candidate-modal');
    
    // Alert Boxes
    const voteAlert = document.getElementById('vote-alert');
    const candidateAlert = document.getElementById('candidate-alert');

    // Forms
    const voteForm = document.getElementById('vote-form');
    const candidateForm = document.getElementById('candidate-form');

    // Tabs
    const tabCandidates = document.getElementById('tab-candidates');
    const tabResults = document.getElementById('tab-results');

    // Tab Switching
    if (tabCandidates && tabResults) {
        tabCandidates.addEventListener('click', () => {
            tabCandidates.classList.add('active');
            tabResults.classList.remove('active');
            viewCandidatesSection.style.display = 'grid';
            viewResultsSection.style.display = 'none';
        });

        tabResults.addEventListener('click', () => {
            tabResults.classList.add('active');
            tabCandidates.classList.remove('active');
            viewCandidatesSection.style.display = 'none';
            viewResultsSection.style.display = 'block';
            loadResults();
        });
    }

    // Initial Load
    loadCandidates();

    // Fetch Candidates from GET API
    async function loadCandidates() {
        try {
            const res = await fetch('/api/get.php?action=candidates');
            const data = await res.json();

            if (data.status === 200) {
                candidatesData = data.data;
                renderCandidates(candidatesData);
            }
        } catch (err) {
            console.error('Error fetching candidates:', err);
        }
    }

    // Render Candidate Cards
    function renderCandidates(candidates) {
        if (!candidatesContainer) return;
        
        if (candidates.length === 0) {
            candidatesContainer.innerHTML = `<div class="col-span-full text-center text-[#9ca3af] p-10">Belum ada kandidat OSIS. Silakan tambah kandidat baru.</div>`;
            return;
        }

        candidatesContainer.innerHTML = candidates.map(c => `
            <div class="candidate-card bg-[#121826]/75 border border-[rgba(255,255,255,0.08)] rounded-[18px] overflow-hidden backdrop-blur-[16px] transition-all duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] flex flex-col hover:-translate-y-1.5 hover:border-[rgba(99,102,241,0.4)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.4),0_0_20px_rgba(99,102,241,0.35)] group">
                <div class="card-img-wrapper relative w-full h-[220px] overflow-hidden bg-[#1e293b]">
                    <img src="${c.photo || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80'}" alt="${escapeHtml(c.name)}" class="card-img w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:scale-105">
                    <span class="badge-number absolute top-3.5 left-3.5 bg-[#0b0f19]/85 border border-[rgba(99,102,241,0.4)] backdrop-blur-[8px] text-[#06b6d4] px-3.5 py-1.5 rounded-[30px] font-bold text-[0.85rem]">Kandidat #${c.id}</span>
                </div>
                <div class="card-body p-[22px] flex flex-col flex-grow">
                    <h3 class="candidate-name text-[1.25rem] font-bold mb-1">${escapeHtml(c.name)}</h3>
                    <div class="candidate-class text-[#06b6d4] text-[0.85rem] font-semibold mb-3.5">Kelas: ${escapeHtml(c.class_name)}</div>
                    
                    <div class="section-label text-[0.75rem] font-bold uppercase text-[#6b7280] tracking-[0.5px] mb-1">Visi Utama</div>
                    <p class="candidate-vision text-[0.9rem] text-[#9ca3af] leading-[1.5] mb-4 line-clamp-3">${escapeHtml(c.vision)}</p>

                    <div class="card-footer mt-auto flex gap-2.5 pt-3.5 border-t border-[rgba(255,255,255,0.08)]">
                        <button class="btn btn-secondary btn-detail px-[18px] py-[10px] rounded-[12px] bg-white/[0.06] text-[#f3f4f6] border border-[rgba(255,255,255,0.08)] hover:bg-white/[0.12] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200" data-id="${c.id}">Detail</button>
                        <button class="btn btn-primary btn-vote flex-1 px-[18px] py-[10px] rounded-[12px] bg-gradient-to-br from-[#6366f1] to-[#8b5cf6] text-white shadow-[0_4px_12px_rgba(99,102,241,0.35)] hover:opacity-92 hover:shadow-[0_6px_18px_rgba(99,102,241,0.35)] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200" data-id="${c.id}" data-name="${escapeHtml(c.name)}">Pilih Sekarang</button>
                    </div>
                </div>
            </div>
        `).join('');

        // Attach event listeners to detail and vote buttons
        document.querySelectorAll('.btn-detail').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.target.getAttribute('data-id'));
                showDetailModal(id);
            });
        });

        document.querySelectorAll('.btn-vote').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = parseInt(e.target.getAttribute('data-id'));
                const name = e.target.getAttribute('data-name');
                openVoteModal(id, name);
            });
        });
    }

    // Open Vote Modal
    function openVoteModal(id, name) {
        selectedCandidateId = id;
        document.getElementById('vote-candidate-name').innerText = name;
        voteAlert.style.display = 'none';
        voteForm.reset();
        voteModal.classList.add('active');
    }

    // Submit Vote via POST API
    if (voteForm) {
        voteForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const voterCode = document.getElementById('voter-code').value.trim();

            if (!voterCode || !selectedCandidateId) return;

            try {
                const res = await fetch('/api/post.php?action=vote', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        voter_code: voterCode,
                        candidate_id: selectedCandidateId
                    })
                });

                const data = await res.json();

                voteAlert.style.display = 'block';
                if (res.ok && data.success) {
                    voteAlert.className = 'alert alert-success';
                    voteAlert.innerText = data.message;
                    voteForm.reset();
                    setTimeout(() => {
                        closeModal(voteModal);
                        loadCandidates();
                    }, 1500);
                } else {
                    voteAlert.className = 'alert alert-error';
                    voteAlert.innerText = data.message || 'Gagal mengirim voting.';
                }
            } catch (err) {
                console.error(err);
                voteAlert.style.display = 'block';
                voteAlert.className = 'alert alert-error';
                voteAlert.innerText = 'Terjadi kesalahan koneksi server.';
            }
        });
    }

    // Show Detail Modal
    function showDetailModal(id) {
        const candidate = candidatesData.find(c => c.id === id);
        if (!candidate) return;

        document.getElementById('detail-name').innerText = candidate.name;
        document.getElementById('detail-class').innerText = 'Kelas: ' + candidate.class_name;
        document.getElementById('detail-vision').innerText = candidate.vision;
        document.getElementById('detail-mission').innerText = candidate.mission;
        document.getElementById('detail-img').src = candidate.photo;

        detailModal.classList.add('active');
    }

    // Load Live Results from GET API
    async function loadResults() {
        try {
            const res = await fetch('/api/get.php?action=results');
            const data = await res.json();

            if (data.status === 200) {
                const results = data.data;
                totalVotesBadge.innerText = `Total Suara Masuk: ${results.total_votes}`;

                resultsContainer.innerHTML = results.candidates.map(c => `
                    <div class="result-item mb-5">
                        <div class="result-info flex justify-between mb-2 font-semibold">
                            <span>${escapeHtml(c.name)} (${escapeHtml(c.class_name)})</span>
                            <span>${c.votes} Suara (${c.percentage}%)</span>
                        </div>
                        <div class="progress-bar-bg w-full h-[12px] bg-white/[0.08] rounded-[10px] overflow-hidden">
                            <div class="progress-bar-fill h-full bg-gradient-to-r from-[#6366f1] to-[#06b6d4] rounded-[10px] transition-all duration-600 ease-[cubic-bezier(0.4,0,0.2,1)]" style="width: ${c.percentage}%"></div>
                        </div>
                    </div>
                `).join('');
            }
        } catch (err) {
            console.error('Error fetching results:', err);
        }
    }

    // Admin Operations (Add/Edit Candidate)
    const btnAddCandidate = document.getElementById('btn-add-candidate');
    if (btnAddCandidate) {
        btnAddCandidate.addEventListener('click', () => {
            document.getElementById('modal-candidate-title').innerText = 'Tambah Kandidat OSIS Baru';
            document.getElementById('candidate-id').value = '';
            candidateForm.reset();
            candidateAlert.style.display = 'none';
            candidateModal.classList.add('active');
        });
    }

    if (candidateForm) {
        candidateForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('candidate-id').value;
            const name = document.getElementById('input-name').value.trim();
            const className = document.getElementById('input-class').value.trim();
            const vision = document.getElementById('input-vision').value.trim();
            const mission = document.getElementById('input-mission').value.trim();
            let photo = document.getElementById('input-photo').value.trim();
            const fileInput = document.getElementById('input-file-photo');

            // If a file is selected in the choose file input, read as Base64
            if (fileInput && fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];
                photo = await new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = (e) => resolve(e.target.result);
                    reader.onerror = () => resolve(photo);
                    reader.readAsDataURL(file);
                });
            }

            const payload = { name, class_name: className, vision, mission, photo };

            let url = '/api/post.php?action=candidate';
            let method = 'POST';

            if (id) {
                url = `/api/put.php?id=${id}`;
                method = 'PUT';
            }

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                candidateAlert.style.display = 'block';

                if (res.ok && data.success) {
                    candidateAlert.className = 'alert alert-success';
                    candidateAlert.innerText = data.message;
                    setTimeout(() => {
                        closeModal(candidateModal);
                        loadCandidates();
                    }, 1200);
                } else {
                    candidateAlert.className = 'alert alert-error';
                    candidateAlert.innerText = data.message || 'Gagal menyimpan data kandidat.';
                }
            } catch (err) {
                console.error(err);
                candidateAlert.style.display = 'block';
                candidateAlert.className = 'alert alert-error';
                candidateAlert.innerText = 'Terjadi kesalahan sistem.';
            }
        });
    }

    // Reset Votes Button (DELETE API test)
    const btnResetVotes = document.getElementById('btn-reset-votes');
    if (btnResetVotes) {
        btnResetVotes.addEventListener('click', async () => {
            if (!confirm('Apakah Anda yakin ingin memulihkan (reset) seluruh perolehan suara ke 0?')) return;

            try {
                const res = await fetch('/api/delete.php?action=reset_votes', {
                    method: 'DELETE'
                });
                const data = await res.json();
                alert(data.message);
                loadResults();
                loadCandidates();
            } catch (err) {
                console.error(err);
                alert('Gagal melakukan reset suara.');
            }
        });
    }

    // Close Modals logic
    document.querySelectorAll('.close-btn, .modal-close-trigger').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const modal = e.target.closest('.modal-backdrop');
            if (modal) closeModal(modal);
        });
    });

    function closeModal(modal) {
        modal.classList.remove('active');
    }

    // Utility: HTML Escaper
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>"']/g, function(m) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[m];
        });
    }
});

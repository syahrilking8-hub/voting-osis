<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting OSIS - Sistem Pemilihan Ketua OSIS Online</title>
    <meta name="description" content="Aplikasi Voting Ketua OSIS Berbasis Web dengan REST API dan SQLite">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
            },
            colors: {
              'bg-dark': '#0b0f19',
              'card-bg': 'rgba(18, 24, 38, 0.75)',
              'card-border': 'rgba(255, 255, 255, 0.08)',
              'card-hover-border': 'rgba(99, 102, 241, 0.4)',
              'primary-glow': 'rgba(99, 102, 241, 0.35)',
              primary: '#6366f1',
              'primary-hover': '#4f46e5',
              secondary: '#8b5cf6',
              'accent-cyan': '#06b6d4',
              'accent-emerald': '#10b981',
              'accent-rose': '#f43f5e',
              'text-main': '#f3f4f6',
              'text-muted': '#9ca3af',
              'text-dim': '#6b7280',
            }
          }
        }
      }
    </script>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body class="bg-[#0b0f19] text-[#f3f4f6] min-h-screen relative pb-[60px] font-sans overflow-x-hidden">
    <div id="particles-js" class="fixed top-0 left-0 w-full h-full z-0 pointer-events-none"></div>
    <div class="app-wrapper relative z-10 max-w-[1240px] mx-auto px-5">
        <header class="flex justify-between items-center py-6 border-b border-[rgba(255,255,255,0.08)] mb-9 backdrop-blur-md">
            <div class="brand flex items-center gap-[14px]">
                <div class="brand-icon w-[44px] h-[44px] bg-gradient-to-br from-[#6366f1] to-[#8b5cf6] rounded-[12px] flex items-center justify-center text-[22px] shadow-[0_0_20px_rgba(99,102,241,0.35)]">🗳️</div>
                <div>
                    <div class="brand-title text-[1.4rem] font-extrabold tracking-[-0.5px] bg-gradient-to-r from-white to-[#94a3b8] bg-clip-text text-transparent">E-VOTING OSIS</div>
                    <div class="brand-subtitle text-[0.75rem] text-[#06b6d4] font-semibold uppercase tracking-[1px]">Sistem Pemilihan Ketua OSIS</div>
                </div>
            </div>
            <div class="nav-actions flex gap-3">
                <button class="btn btn-secondary px-[18px] py-[10px] rounded-[12px] bg-[rgba(255,255,255,0.06)] text-[#f3f4f6] border border-[rgba(255,255,255,0.08)] hover:bg-[rgba(255,255,255,0.12)] font-semibold text-[0.9rem] cursor-pointer inline-flex items-center justify-center gap-2 transition-all duration-200" id="btn-add-candidate">+ Tambah Kandidat</button>
            </div>
        </header>

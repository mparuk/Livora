<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Livora &mdash; My Invoices &amp; Payment Upload</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-[#F9F7F2] text-[#1B3B36] antialiased min-h-screen">
    <!-- Top Navbar -->
    <header class="bg-white/80 backdrop-blur-md border-b border-[#1B3B36]/10 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Logo -->
            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-[#1B3B36] text-white flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </div>
                <span class="font-bold tracking-wider text-sm sm:text-base text-[#1B3B36]">LIVORA</span>
            </div>

            <!-- Horizontal Tabs (Desktop) -->
            <nav class="hidden md:flex items-center gap-1.5 text-sm">
                <a href="#" class="px-4 py-2 rounded-full text-[#1B3B36]/70 hover:text-[#1B3B36] hover:bg-[#1B3B36]/5 font-medium transition">
                    Dashboard
                </a>
                <a href="{{ route('tenant.invoices') }}" class="px-4 py-2 rounded-full bg-[#1B3B36] text-white font-semibold transition">
                    My Invoices
                </a>
                <a href="#" class="px-4 py-2 rounded-full text-[#1B3B36]/70 hover:text-[#1B3B36] hover:bg-[#1B3B36]/5 font-medium transition">
                    Complaints
                </a>
                <a href="#" class="px-4 py-2 rounded-full text-[#1B3B36]/70 hover:text-[#1B3B36] hover:bg-[#1B3B36]/5 font-medium transition">
                    Announcements
                </a>
            </nav>

            <!-- Right Controls -->
            <div class="flex items-center gap-2.5">
                <!-- ID | EN Toggle -->
                <div class="hidden sm:inline-flex items-center bg-[#F9F7F2] rounded-full p-1 border border-[#1B3B36]/10 text-xs font-semibold">
                    <span class="px-2.5 py-1 rounded-full text-[#1B3B36]/60 cursor-pointer">ID</span>
                    <span class="px-2.5 py-1 rounded-full bg-[#1B3B36] text-white cursor-pointer">EN</span>
                </div>

                <!-- Notification Bell -->
                <button type="button" onclick="showToast('1 payment notification: Receipt re-upload required')" class="relative w-9 h-9 rounded-full bg-[#F9F7F2] border border-[#1B3B36]/10 flex items-center justify-center text-[#1B3B36] hover:bg-[#1B3B36]/5 transition" aria-label="Notifications">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#C86D44]"></span>
                </button>

                <!-- Tenant Avatar -->
                <div class="inline-flex items-center gap-2 bg-[#F9F7F2] rounded-full pl-1.5 pr-3 py-1 border border-[#1B3B36]/10">
                    <span class="w-7 h-7 rounded-full bg-[#1B3B36] text-white flex items-center justify-center text-xs font-bold">BS</span>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-xs font-semibold text-[#1B3B36]">Budi Santoso</p>
                        <p class="text-[11px] text-[#1B3B36]/60">Room A-101</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Horizontal Tabs -->
        <div class="md:hidden border-t border-[#1B3B36]/10 px-4 py-2 overflow-x-auto flex items-center gap-1.5 text-xs">
            <a href="#" class="px-3.5 py-1.5 rounded-full text-[#1B3B36]/75 font-medium shrink-0">Dashboard</a>
            <a href="{{ route('tenant.invoices') }}" class="px-3.5 py-1.5 rounded-full bg-[#1B3B36] text-white font-semibold shrink-0">My Invoices</a>
            <a href="#" class="px-3.5 py-1.5 rounded-full text-[#1B3B36]/75 font-medium shrink-0">Complaints</a>
            <a href="#" class="px-3.5 py-1.5 rounded-full text-[#1B3B36]/75 font-medium shrink-0">Announcements</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
        <!-- Flash & Validation Messages -->
        @if (session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-3.5 text-sm text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Page Header -->
        <section class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1B3B36]">My Invoices</h1>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#1B3B36]/10 text-xs font-semibold text-[#1B3B36]">
                    Room A-101
                </span>
                <span class="px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                    1 Unpaid Invoice
                </span>
            </div>
        </section>

        <!-- Highlighted Active Invoice Card -->
        <section class="bg-white rounded-3xl p-5 sm:p-7 border border-[#1B3B36]/10 shadow-sm space-y-6">
            <!-- Top Row -->
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="font-mono text-xs font-semibold text-[#1B3B36]/60">INV-202612-0001</p>
                    <h2 class="text-xl font-bold text-[#1B3B36] mt-0.5">December 2026</h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                    Rejected &mdash; Re-upload Required
                </span>
            </div>

            <!-- Soft Red Alert Box for Rejection Reason -->
            <div class="rounded-2xl bg-red-50 border border-red-200 p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div class="text-xs sm:text-sm">
                    <p class="font-semibold text-red-800">Admin Note: Rejection Reason</p>
                    <p class="text-red-700 mt-0.5">Transfer receipt image is blurry</p>
                </div>
            </div>

            <!-- Middle Row: Amount + Due Date & Kost Bank Transfer Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-2xl bg-[#F9F7F2] border border-[#1B3B36]/10 p-5 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Total Amount</p>
                        <p class="text-3xl font-bold text-[#1B3B36] mt-1">Rp 1.850.000</p>
                    </div>
                    <div class="flex items-center justify-between pt-4 mt-4 border-t border-[#1B3B36]/10 text-xs">
                        <span class="text-[#1B3B36]/60 font-medium">Due Date</span>
                        <span class="font-semibold text-[#1B3B36]">10 Dec 2026</span>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#1B3B36] text-white p-5 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-white/65">Kost Bank Transfer Info</p>
                        <p class="text-lg font-bold tracking-wide mt-2">BCA 1234567890</p>
                        <p class="text-xs text-white/80 mt-0.5">a.n. Pemilik Kost Livora</p>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="button" onclick="copyBankAccount()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-xs font-semibold text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span id="copy-label">Copy</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Upload Form Section -->
            <form onsubmit="submitProof(event)" class="space-y-4 pt-2 border-t border-[#1B3B36]/10">
                <h3 class="text-base font-bold text-[#1B3B36]">Upload Payment Proof</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="payment-date" class="block text-xs font-semibold uppercase tracking-wider text-[#1B3B36]/65 mb-1.5">
                            Payment Date
                        </label>
                        <input id="payment-date" name="paid_at" type="date" value="2026-12-15" required class="w-full rounded-2xl border border-[#1B3B36]/15 bg-[#F9F7F2] px-4 py-2.5 text-sm text-[#1B3B36] focus:outline-none focus:border-[#C86D44]" />
                    </div>
                    <div>
                        <label for="payment-amount" class="block text-xs font-semibold uppercase tracking-wider text-[#1B3B36]/65 mb-1.5">
                            Amount
                        </label>
                        <input id="payment-amount" name="amount" type="number" step="1" value="1850000" required class="w-full rounded-2xl border border-[#1B3B36]/15 bg-[#F9F7F2] px-4 py-2.5 text-sm font-semibold text-[#1B3B36] focus:outline-none focus:border-[#C86D44]" />
                    </div>
                </div>

                <!-- Dashed Drag-and-Drop File Upload Box -->
                <label for="receipt-file" id="drop-zone" class="block rounded-2xl border-2 border-dashed border-[#1B3B36]/25 bg-[#F9F7F2]/70 hover:bg-[#F9F7F2] p-6 text-center cursor-pointer transition">
                    <input id="receipt-file" name="proof" type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="handleFileSelect(this)" />
                    <div class="w-10 h-10 rounded-full bg-white border border-[#1B3B36]/10 flex items-center justify-center mx-auto mb-2.5 text-[#C86D44]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-[#1B3B36]" id="file-label">Upload Transfer Receipt</p>
                    <p class="text-xs text-[#1B3B36]/60 mt-1">JPG, PNG, or PDF, max 2 MB</p>
                </label>

                <button type="submit" class="w-full py-3.5 rounded-full bg-[#C86D44] hover:bg-[#b55e37] text-white text-sm font-semibold transition shadow-sm">
                    Submit Payment Proof
                </button>
            </form>
        </section>

        <!-- Past Invoices History Section -->
        <section class="bg-white rounded-3xl p-5 sm:p-7 border border-[#1B3B36]/10 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-[#1B3B36]">Past Invoices History</h2>

            <div class="space-y-3">
                <div class="rounded-2xl bg-[#F9F7F2] border border-[#1B3B36]/10 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="font-semibold text-sm text-[#1B3B36]">November 2026</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Paid</span>
                        </div>
                        <p class="text-xs text-[#1B3B36]/65 mt-1 font-mono">
                            INV-202611-0001 &bull; Paid 09 Nov 2026 &bull; Rp 1.850.000
                        </p>
                    </div>
                    <button type="button" onclick="showToast('Downloading Receipt (PDF) for INV-202611-0001')" class="px-4 py-2 rounded-full border border-[#1B3B36]/20 bg-white text-xs font-semibold text-[#1B3B36] hover:bg-[#1B3B36]/5 transition shrink-0">
                        Download Receipt (PDF)
                    </button>
                </div>

                <div class="rounded-2xl bg-[#F9F7F2] border border-[#1B3B36]/10 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="font-semibold text-sm text-[#1B3B36]">October 2026</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Paid</span>
                        </div>
                        <p class="text-xs text-[#1B3B36]/65 mt-1 font-mono">
                            INV-202610-0001 &bull; Paid 08 Oct 2026 &bull; Rp 1.850.000
                        </p>
                    </div>
                    <button type="button" onclick="showToast('Downloading Receipt (PDF) for INV-202610-0001')" class="px-4 py-2 rounded-full border border-[#1B3B36]/20 bg-white text-xs font-semibold text-[#1B3B36] hover:bg-[#1B3B36]/5 transition shrink-0">
                        Download Receipt (PDF)
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Toast -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-[#1B3B36] text-white text-xs font-semibold px-4 py-3 rounded-full shadow-lg"></div>

    <script>
        function copyBankAccount() {
            navigator.clipboard?.writeText('1234567890');
            const label = document.getElementById('copy-label');
            label.textContent = 'Copied!';
            showToast('BCA 1234567890 copied to clipboard');
            setTimeout(() => { label.textContent = 'Copy'; }, 2000);
        }

        function handleFileSelect(input) {
            const file = input.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                showToast('File exceeds 2 MB limit');
                input.value = '';
                return;
            }
            document.getElementById('file-label').textContent = file.name;
        }

        function submitProof(e) {
            e.preventDefault();
            showToast('Payment proof submitted for verification');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            toast.textContent = msg;
            toast.classList.remove('hidden');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
        }
    </script>
</body>
</html>

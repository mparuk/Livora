<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Livora Admin &mdash; Invoices &amp; Payments</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        .receipt-zigzag {
            background-image:
                linear-gradient(135deg, #ffffff 50%, transparent 50%),
                linear-gradient(225deg, #ffffff 50%, transparent 50%);
            background-position: bottom left;
            background-size: 12px 12px;
            background-repeat: repeat-x;
        }
    </style>
</head>
<body class="bg-[#F9F7F2] text-[#1B3B36] antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Deep Forest Green Left Sidebar (#1B3B36) -->
        <aside class="w-full lg:w-64 bg-[#1B3B36] text-white flex flex-col justify-between p-5 shrink-0">
            <div>
                <div class="flex items-center gap-3 px-2 py-3 mb-6">
                    <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center border border-white/15">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                        </svg>
                    </div>
                    <span class="font-bold tracking-wider text-sm">LIVORA ADMIN</span>
                </div>

                <nav class="space-y-1 text-sm">
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Rooms &amp; Facilities</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Tenants</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Leases (Check-in/Out)</span>
                    </a>
                    <a href="{{ route('admin.invoices') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/15 text-white font-semibold border border-white/10">
                        <span>Invoices &amp; Payments</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Complaints</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Announcements</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/75 hover:bg-white/10 hover:text-white transition">
                        <span>Expenses</span>
                    </a>
                </nav>
            </div>

            <div class="mt-8 rounded-2xl bg-white/10 border border-white/15 p-4">
                <p class="text-[11px] uppercase tracking-wider text-white/60 font-semibold">Active Property</p>
                <p class="text-sm font-semibold text-white mt-1">Livora Residence Kemang</p>
                <p class="text-xs text-white/70 mt-0.5">12 Units &bull; 3 Floors</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-5 lg:p-8 space-y-6">
            <!-- Top Header -->
            <header class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#1B3B36]/10">
                <h1 class="text-2xl font-bold tracking-tight text-[#1B3B36]">Invoices &amp; Payments</h1>
                <div class="flex items-center gap-3">
                    <div class="inline-flex items-center bg-white rounded-full p-1 border border-[#1B3B36]/10 text-xs font-semibold">
                        <span class="px-2.5 py-1 rounded-full text-[#1B3B36]/60">ID</span>
                        <span class="px-2.5 py-1 rounded-full bg-[#1B3B36] text-white">EN</span>
                    </div>
                    <div class="inline-flex items-center gap-2 bg-white rounded-full pl-1.5 pr-3.5 py-1.5 border border-[#1B3B36]/10 text-xs font-semibold">
                        <span class="w-6 h-6 rounded-full bg-[#1B3B36] text-white flex items-center justify-center text-[11px]">RP</span>
                        <span>Raka Pratama</span>
                    </div>
                </div>
            </header>

            <!-- Billing Month + Primary Actions -->
            <section class="bg-white rounded-3xl p-4 sm:p-5 border border-[#1B3B36]/10 flex flex-wrap items-center justify-between gap-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#1B3B36]/55">Billing Month</span>
                    <select class="bg-[#F9F7F2] border border-[#1B3B36]/15 rounded-full px-4 py-2 text-sm font-medium text-[#1B3B36] focus:outline-none">
                        <option selected>December 2026</option>
                        <option>November 2026</option>
                        <option>October 2026</option>
                    </select>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" onclick="showToast('Record Cash Payment form opened')" class="px-5 py-2.5 rounded-full border border-[#1B3B36] text-[#1B3B36] text-sm font-semibold hover:bg-[#1B3B36]/5 transition">
                        + Record Cash Payment
                    </button>
                    <button type="button" onclick="showToast('Generated 12 monthly invoices for December 2026')" class="px-5 py-2.5 rounded-full bg-[#1B3B36] text-white text-sm font-semibold hover:bg-[#152f2b] transition">
                        Generate Monthly Invoices
                    </button>
                </div>
            </section>

            <!-- Status Filter Tabs with Counters -->
            <section class="flex flex-wrap items-center gap-2" id="filter-tabs">
                <button data-filter="all" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-[#1B3B36] text-white transition">
                    All (12)
                </button>
                <button data-filter="Unpaid" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-[#1B3B36]/80 border border-[#1B3B36]/10 hover:bg-white/80 transition">
                    Unpaid (2)
                </button>
                <button data-filter="Pending" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-[#1B3B36]/80 border border-[#1B3B36]/10 hover:bg-white/80 transition inline-flex items-center gap-2">
                    <span>Pending Verification</span>
                    <span class="px-2 py-0.5 rounded-full bg-[#C86D44] text-white text-[11px]">2</span>
                </button>
                <button data-filter="Paid" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-[#1B3B36]/80 border border-[#1B3B36]/10 hover:bg-white/80 transition">
                    Paid (7)
                </button>
                <button data-filter="Overdue" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-[#1B3B36]/80 border border-[#1B3B36]/10 hover:bg-white/80 transition inline-flex items-center gap-2">
                    <span>Overdue</span>
                    <span class="px-2 py-0.5 rounded-full bg-red-600 text-white text-[11px]">1</span>
                </button>
            </section>

            <!-- Invoices Data Table (White rounded-3xl container, mobile-scrollable) -->
            <section class="bg-white rounded-3xl border border-[#1B3B36]/10 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[780px]">
                        <thead>
                            <tr class="border-b border-[#1B3B36]/10 text-[11px] uppercase tracking-wider text-[#1B3B36]/55">
                                <th class="py-4 px-5 font-semibold">Invoice #</th>
                                <th class="py-4 px-5 font-semibold">Tenant &amp; Room</th>
                                <th class="py-4 px-5 font-semibold">Period &amp; Due Date</th>
                                <th class="py-4 px-5 font-semibold">Amount</th>
                                <th class="py-4 px-5 font-semibold">Method</th>
                                <th class="py-4 px-5 font-semibold">Status</th>
                                <th class="py-4 px-5 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="invoice-rows" class="divide-y divide-[#1B3B36]/10 text-sm">
                            <tr data-status="Pending" class="hover:bg-[#F9F7F2]/60 transition">
                                <td class="py-4 px-5 font-mono text-xs font-semibold">LIV-202612-0001</td>
                                <td class="py-4 px-5 font-medium">Siti Aminah &bull; B-201</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Dec 2026 &bull; Due 10 Dec</td>
                                <td class="py-4 px-5 font-semibold">Rp 1.500.000</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Transfer</td>
                                <td class="py-4 px-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button type="button" onclick="openProofModal('LIV-202612-0001','Siti Aminah • B-201','Rp 1.500.000','09 Dec 2026','BCA Mobile Transfer','TRF-20261209-994128')" class="px-4 py-1.5 rounded-full bg-[#C86D44] text-white text-xs font-semibold hover:bg-[#b55e37] transition">
                                        Verify Proof
                                    </button>
                                </td>
                            </tr>
                            <tr data-status="Pending" class="hover:bg-[#F9F7F2]/60 transition">
                                <td class="py-4 px-5 font-mono text-xs font-semibold">LIV-202612-0002</td>
                                <td class="py-4 px-5 font-medium">Dimas Wijaya &bull; C-302</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Dec 2026 &bull; Due 10 Dec</td>
                                <td class="py-4 px-5 font-semibold">Rp 2.400.000</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Transfer</td>
                                <td class="py-4 px-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button type="button" onclick="openProofModal('LIV-202612-0002','Dimas Wijaya • C-302','Rp 2.400.000','10 Dec 2026','Mandiri Livin Transfer','TRF-20261210-331042')" class="px-4 py-1.5 rounded-full bg-[#C86D44] text-white text-xs font-semibold hover:bg-[#b55e37] transition">
                                        Verify Proof
                                    </button>
                                </td>
                            </tr>
                            <tr data-status="Paid" class="hover:bg-[#F9F7F2]/60 transition">
                                <td class="py-4 px-5 font-mono text-xs font-semibold">LIV-202612-0003</td>
                                <td class="py-4 px-5 font-medium">Budi Santoso &bull; A-101</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Dec 2026 &bull; Due 10 Dec</td>
                                <td class="py-4 px-5 font-semibold">Rp 1.850.000</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Cash</td>
                                <td class="py-4 px-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Paid</span>
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button type="button" onclick="showToast('Downloading Receipt PDF for LIV-202612-0003')" class="px-4 py-1.5 rounded-full border border-[#1B3B36]/20 text-[#1B3B36] text-xs font-semibold hover:bg-[#F9F7F2] transition">
                                        Download Receipt PDF
                                    </button>
                                </td>
                            </tr>
                            <tr data-status="Overdue" class="hover:bg-[#F9F7F2]/60 transition">
                                <td class="py-4 px-5 font-mono text-xs font-semibold">LIV-202612-0004</td>
                                <td class="py-4 px-5 font-medium">Raka Mahendra &bull; A-102</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Dec 2026 &bull; Due 05 Dec</td>
                                <td class="py-4 px-5 font-semibold">Rp 1.850.000</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Transfer</td>
                                <td class="py-4 px-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Overdue</span>
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button type="button" onclick="showToast('Payment reminder sent to Raka Mahendra')" class="px-4 py-1.5 rounded-full border border-[#1B3B36]/20 text-[#1B3B36] text-xs font-semibold hover:bg-[#F9F7F2] transition">
                                        Send Reminder
                                    </button>
                                </td>
                            </tr>
                            <tr data-status="Unpaid" class="hover:bg-[#F9F7F2]/60 transition">
                                <td class="py-4 px-5 font-mono text-xs font-semibold">LIV-202612-0005</td>
                                <td class="py-4 px-5 font-medium">Putri Lestari &bull; B-204</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Dec 2026 &bull; Due 10 Dec</td>
                                <td class="py-4 px-5 font-semibold">Rp 1.750.000</td>
                                <td class="py-4 px-5 text-[#1B3B36]/75">Transfer</td>
                                <td class="py-4 px-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">Unpaid</span>
                                </td>
                                <td class="py-4 px-5 text-right">
                                    <button type="button" onclick="showToast('Invoice reminder sent to Putri Lestari')" class="px-4 py-1.5 rounded-full border border-[#1B3B36]/20 text-[#1B3B36] text-xs font-semibold hover:bg-[#F9F7F2] transition">
                                        Send Reminder
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Overlay Modal: Verify Payment Proof -->
    <div id="proof-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl border border-[#1B3B36]/10 max-h-[92vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Proof Inspection</p>
                    <h2 class="text-xl font-bold text-[#1B3B36] mt-0.5" id="modal-title">Verify Payment Proof &mdash; LIV-202612-0001</h2>
                </div>
                <button type="button" onclick="closeProofModal()" class="w-9 h-9 rounded-full bg-[#F9F7F2] hover:bg-[#1B3B36]/10 flex items-center justify-center text-[#1B3B36] font-bold transition" aria-label="Close modal">
                    &times;
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left: Digital Transfer Receipt / Struk Bukti Transfer -->
                <div class="lg:col-span-5 bg-[#F2EFE9] rounded-2xl p-5 flex items-center justify-center border border-[#1B3B36]/10">
                    <div class="w-full max-w-[300px] bg-white rounded-2xl shadow-md overflow-hidden border border-gray-200">
                        <div class="bg-[#005E9C] text-white px-4 py-3 flex items-center justify-between">
                            <span class="text-xs font-bold tracking-wide">m-Transfer &bull; BUKTI TRANSFER</span>
                            <span class="text-[11px] bg-white/20 px-2 py-0.5 rounded-full">BERHASIL</span>
                        </div>
                        <div class="p-4 text-center border-b border-dashed border-gray-300">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="text-xs font-semibold text-emerald-700">Transaksi Berhasil</p>
                            <p class="text-xl font-bold text-gray-900 mt-1" id="receipt-amount">Rp 1.500.000</p>
                            <p class="text-[11px] text-gray-500 mt-0.5" id="receipt-date">09 Des 2026 &bull; 14:32:18 WIB</p>
                        </div>
                        <div class="p-4 space-y-2.5 text-xs text-gray-700">
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-500">Dari Rekening</span>
                                <span class="font-semibold text-right" id="receipt-sender">SITI AMINAH (****4821)</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-500">Tujuan</span>
                                <span class="font-semibold text-right">LIVORA RESIDENCE</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-500">No. VA / Rek</span>
                                <span class="font-mono font-semibold text-right">88012-0001-992</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-500">Berita</span>
                                <span class="font-medium text-right" id="receipt-note">Sewa B-201 Des 2026</span>
                            </div>
                            <div class="flex justify-between gap-2 pt-2 border-t border-dashed border-gray-200">
                                <span class="text-gray-500">No. Referensi</span>
                                <span class="font-mono text-[11px] font-semibold text-gray-800" id="receipt-ref">TRF-20261209-994128</span>
                            </div>
                        </div>
                        <div class="h-3 bg-[#F2EFE9] receipt-zigzag"></div>
                    </div>
                </div>

                <!-- Right: Payment Details + Rejection Reason + Actions -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#F9F7F2] rounded-2xl p-4 border border-[#1B3B36]/10">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Invoice #</p>
                            <p class="text-sm font-bold font-mono mt-1" id="detail-invoice">LIV-202612-0001</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Tenant &amp; Room</p>
                            <p class="text-sm font-semibold mt-1" id="detail-tenant">Siti Aminah &bull; B-201</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Amount</p>
                            <p class="text-lg font-bold text-[#1B3B36] mt-0.5" id="detail-amount">Rp 1.500.000</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Paid Date &amp; Method</p>
                            <p class="text-sm font-semibold mt-1" id="detail-paid">09 Dec 2026 &bull; BCA Mobile Transfer</p>
                        </div>
                    </div>

                    <div>
                        <label for="rejection-reason" class="block text-xs font-semibold uppercase tracking-wider text-[#1B3B36]/70 mb-2">
                            Rejection Reason (min. 5 characters)
                        </label>
                        <textarea id="rejection-reason" rows="3" placeholder="e.g., Transfer amount does not match invoice total or blurred receipt..." class="w-full rounded-2xl border border-[#1B3B36]/15 bg-[#F9F7F2] px-4 py-3 text-sm text-[#1B3B36] placeholder:text-[#1B3B36]/40 focus:outline-none focus:border-[#C86D44]"></textarea>
                        <p id="rejection-error" class="hidden text-xs text-red-600 font-medium mt-1.5">Please enter at least 5 characters before rejecting.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" onclick="approvePayment()" class="px-6 py-3 rounded-full bg-[#1B3B36] text-white text-sm font-semibold hover:bg-[#152f2b] transition">
                            Approve Payment
                        </button>
                        <button type="button" onclick="rejectPayment()" class="px-6 py-3 rounded-full border-2 border-red-600 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                            Reject Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-[#1B3B36] text-white text-xs font-semibold px-4 py-3 rounded-full shadow-lg"></div>

    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const rows = document.querySelectorAll('#invoice-rows tr');
        const modal = document.getElementById('proof-modal');

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;
                filterButtons.forEach((b) => {
                    b.classList.remove('bg-[#1B3B36]', 'text-white');
                    b.classList.add('bg-white', 'text-[#1B3B36]/80', 'border', 'border-[#1B3B36]/10');
                });
                btn.classList.remove('bg-white', 'text-[#1B3B36]/80', 'border', 'border-[#1B3B36]/10');
                btn.classList.add('bg-[#1B3B36]', 'text-white');

                rows.forEach((row) => {
                    row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
                });
            });
        });

        function openProofModal(inv, tenant, amount, date, method, ref) {
            document.getElementById('modal-title').textContent = `Verify Payment Proof — ${inv}`;
            document.getElementById('detail-invoice').textContent = inv;
            document.getElementById('detail-tenant').textContent = tenant;
            document.getElementById('detail-amount').textContent = amount;
            document.getElementById('detail-paid').textContent = `${date} • ${method}`;
            document.getElementById('receipt-amount').textContent = amount;
            document.getElementById('receipt-date').textContent = `${date} • 14:32:18 WIB`;
            document.getElementById('receipt-sender').textContent = tenant.split('•')[0].trim().toUpperCase() + ' (****4821)';
            document.getElementById('receipt-note').textContent = `Sewa ${tenant.split('•')[1]?.trim() || 'Unit'} Des 2026`;
            document.getElementById('receipt-ref').textContent = ref;
            document.getElementById('rejection-reason').value = '';
            document.getElementById('rejection-error').classList.add('hidden');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeProofModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeProofModal();
        });

        function approvePayment() {
            const inv = document.getElementById('detail-invoice').textContent;
            document.getElementById('rejection-error').classList.add('hidden');
            closeProofModal();
            showToast(`Payment approved for ${inv}`);
        }

        function rejectPayment() {
            const reason = document.getElementById('rejection-reason').value.trim();
            const err = document.getElementById('rejection-error');
            if (reason.length < 5) {
                err.classList.remove('hidden');
                return;
            }
            err.classList.add('hidden');
            const inv = document.getElementById('detail-invoice').textContent;
            closeProofModal();
            showToast(`Payment rejected for ${inv}`);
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

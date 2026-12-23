<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Official Payment Receipt &mdash; LIV-202612-0001</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        @page {
            size: A4 portrait;
            margin: 16mm;
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .a4-sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-[#F9F7F2] text-[#1B3B36] antialiased py-8 px-4">
    <!-- Print Action Bar (Hidden on Print) -->
    <div class="no-print max-w-[210mm] mx-auto mb-4 flex items-center justify-between gap-3">
        <span class="text-xs font-semibold text-[#1B3B36]/70">A4 Printable Official Payment Receipt</span>
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#1B3B36] text-white text-xs font-semibold hover:bg-[#152f2b] transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-2 0H8v4h8v-4z" />
            </svg>
            <span>Print / Save as PDF</span>
        </button>
    </div>

    <!-- A4 Document Card -->
    <main class="a4-sheet max-w-[210mm] min-h-[265mm] mx-auto bg-white rounded-3xl shadow-lg border border-[#1B3B36]/10 overflow-hidden flex flex-col justify-between">
        <div>
            <!-- Deep Forest Green Top Accent Bar -->
            <div class="h-3 bg-[#1B3B36] w-full"></div>

            <div class="p-8 sm:p-12 space-y-8">
                <!-- Header -->
                <header class="flex flex-wrap items-start justify-between gap-6 pb-8 border-b border-[#1B3B36]/10">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-[#1B3B36] text-white flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold tracking-wider text-[#1B3B36]">LIVORA KOST</h1>
                            <p class="text-xs text-[#1B3B36]/65">Livora Residence Kemang &bull; Boarding House Management</p>
                        </div>
                    </div>

                    <div class="text-left sm:text-right">
                        <p class="text-2xl font-extrabold tracking-tight text-[#1B3B36]">PAYMENT RECEIPT</p>
                        <p class="font-mono text-xs font-semibold text-[#1B3B36]/70 mt-1">Receipt # LIV-202612-0001</p>
                        <div class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border-2 border-emerald-600 bg-emerald-50 text-emerald-700 text-xs font-extrabold tracking-wider">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>PAID / LUNAS</span>
                        </div>
                    </div>
                </header>

                <!-- Metadata Grid -->
                <section class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-[#F9F7F2] rounded-2xl p-6 border border-[#1B3B36]/10">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Tenant Name</p>
                        <p class="text-sm font-bold text-[#1B3B36] mt-1">Budi Santoso</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Room</p>
                        <p class="text-sm font-semibold text-[#1B3B36] mt-1">A-101 &bull; Deluxe &bull; Floor 1</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Rental Period</p>
                        <p class="text-sm font-semibold text-[#1B3B36] mt-1">December 2026</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Payment Method</p>
                        <p class="text-sm font-semibold text-[#1B3B36] mt-1">Bank Transfer</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Paid Date</p>
                        <p class="text-sm font-semibold text-[#1B3B36] mt-1">08 Dec 2026</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-[#1B3B36]/55">Verified By</p>
                        <p class="text-sm font-semibold text-[#1B3B36] mt-1">Admin Livora &bull; 08 Dec 2026</p>
                    </div>
                </section>

                <!-- Payment Summary Table -->
                <section class="rounded-2xl border border-[#1B3B36]/15 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#1B3B36]/10 text-[11px] uppercase tracking-wider text-[#1B3B36]/60 bg-white">
                                <th class="py-3.5 px-5 font-semibold">Description</th>
                                <th class="py-3.5 px-5 font-semibold text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <tr class="border-b border-[#1B3B36]/10">
                                <td class="py-4 px-5 font-medium text-[#1B3B36]">Monthly Room Rent &mdash; December 2026</td>
                                <td class="py-4 px-5 font-semibold text-right text-[#1B3B36]">Rp 1.850.000</td>
                            </tr>
                            <tr class="bg-[#F9F7F2]">
                                <td class="py-4 px-5 font-bold text-[#1B3B36]">Total Paid</td>
                                <td class="py-4 px-5 text-lg font-extrabold text-right text-[#1B3B36]">Rp 1.850.000</td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            </div>
        </div>

        <!-- Minimalist Footer -->
        <footer class="px-8 sm:px-12 py-6 border-t border-[#1B3B36]/10 flex flex-wrap items-center justify-between gap-3 text-xs text-[#1B3B36]/60">
            <p>This is an electronically generated receipt from Livora Kost Management System.</p>
            <span class="font-mono text-[11px] text-[#C86D44] font-semibold">LIV-202612-0001</span>
        </footer>
    </main>
</body>
</html>

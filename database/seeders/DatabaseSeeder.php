<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\Expense;
use App\Models\Facility;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Carbon\CarbonInterface;

class DatabaseSeeder extends Seeder
{
    

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Livora',
            'email' => 'admin@livora.test',
            'phone' => '081234567890',
        ]);

        $facilities = $this->seedFacilities();
        $rooms = $this->seedRooms($facilities);
        $leases = $this->seedTenantsAndLeases($rooms);
        $this->seedInvoicesAndPayments($leases, $admin);
        $this->seedComplaints($leases, $admin);
        $this->seedAnnouncements($admin);
        $this->seedExpenses($admin);
    }

    private function seedFacilities()
    {
        $data = [
            ['AC', 'snowflake', 'Pendingin ruangan'],
            ['WiFi', 'wifi', 'Internet nirkabel di semua kamar'],
            ['Kamar mandi dalam', 'bath', 'Kamar mandi pribadi di dalam kamar'],
            ['Kasur', 'bed', 'Kasur dan bantal'],
            ['Lemari', 'archive', 'Lemari pakaian'],
            ['Meja belajar', 'book-open', 'Meja dan kursi belajar'],
            ['Dapur bersama', 'utensils', 'Dapur yang dipakai bersama'],
            ['Parkir motor', 'bike', 'Area parkir motor'],
        ];

        return collect($data)->mapWithKeys(fn ($f) => [
            $f[0] => Facility::factory()->create([
                'name' => $f[0], 'icon' => $f[1], 'description' => $f[2],
            ]),
        ]);
    }

    private function seedRooms($facilities)
    {
        $base = ['WiFi', 'Kasur', 'Lemari', 'Parkir motor', 'Dapur bersama'];
        $plan = [
            1 => ['type' => 'Standar', 'price' => 1200000, 'size' => '3x3 m', 'extra' => ['Meja belajar']],
            2 => ['type' => 'Standar Plus', 'price' => 1400000, 'size' => '3x4 m', 'extra' => ['Meja belajar', 'AC']],
            3 => ['type' => 'Deluxe', 'price' => 1800000, 'size' => '4x4 m', 'extra' => ['Meja belajar', 'AC', 'Kamar mandi dalam']],
        ];
        $occupied = ['A-101', 'A-102', 'A-103', 'A-201', 'A-202', 'A-301', 'A-302'];
        $maintenance = ['A-204'];

        $rooms = collect();
        foreach ($plan as $floor => $p) {
            for ($i = 1; $i <= 4; $i++) {
                $number = sprintf('A-%d0%d', $floor, $i);
                $status = in_array($number, $occupied) ? 'occupied'
                    : (in_array($number, $maintenance) ? 'maintenance' : 'available');

                $room = Room::factory()->create([
                    'number' => $number,
                    'floor' => $floor,
                    'type' => $p['type'],
                    'price' => $p['price'],
                    'size' => $p['size'],
                    'status' => $status,
                ]);
                $room->facilities()->attach(
                    $facilities->only(array_merge($base, $p['extra']))->pluck('id')->all()
                );
                $rooms->put($number, $room);
            }
        }

        return $rooms;
    }

    private function seedTenantsAndLeases($rooms)
    {
        $tenants = [
            ['Rina Wulandari', 'rina@livora.test', 'female', 'Mahasiswa', 'A-101', 5],
            ['Budi Santoso', 'budi@livora.test', 'male', 'Mahasiswa', 'A-102', 10],
            ['Siti Aisyah', 'siti@livora.test', 'female', 'Karyawan Swasta', 'A-103', 5],
            ['Andi Pratama', 'andi@livora.test', 'male', 'Mahasiswa', 'A-201', 10],
            ['Dewi Lestari', 'dewi@livora.test', 'female', 'Freelancer', 'A-202', 15],
            ['Fajar Nugroho', 'fajar@livora.test', 'male', 'Karyawan Swasta', 'A-301', 10],
            ['Maya Putri', 'maya@livora.test', 'female', 'Mahasiswa', 'A-302', 5],
        ];

        $leases = collect();
        foreach ($tenants as [$name, $email, $gender, $job, $number, $dueDay]) {
            $user = User::factory()->create(['name' => $name, 'email' => $email]);
            $tenant = Tenant::factory()->create([
                'user_id' => $user->id, 'gender' => $gender, 'occupation' => $job,
            ]);
            $room = $rooms[$number];

            $leases->push(Lease::factory()->create([
                'tenant_id' => $tenant->id,
                'room_id' => $room->id,
                'start_date' => now()->subMonths(5)->startOfMonth(),
                'monthly_price' => $room->price,
                'deposit' => $room->price,
                'due_day' => $dueDay,
                'status' => 'active',
            ]));
        }

        $user = User::factory()->create(['name' => 'Rizky Ramadhan', 'email' => 'rizky@livora.test']);
        $tenant = Tenant::factory()->create([
            'user_id' => $user->id, 'gender' => 'male', 'occupation' => 'Mahasiswa',
        ]);
        Lease::factory()->create([
            'tenant_id' => $tenant->id,
            'room_id' => $rooms['A-104']->id,
            'start_date' => now()->subMonths(10)->startOfMonth(),
            'end_date' => now()->subMonths(4)->endOfMonth(),
            'monthly_price' => $rooms['A-104']->price,
            'status' => 'ended',
            'notes' => 'Check-out karena lulus kuliah',
        ]);

        return $leases;
    }

    private function seedInvoicesAndPayments($leases, User $admin): void
    {
        $counters = [];

        foreach ($leases as $idx => $lease) {
            foreach ([2, 1, 0] as $offset) {
                $period = now()->startOfMonth()->subMonths($offset);
                $due = $period->copy()->day($lease->due_day);
                $key = $period->format('Ym');
                $counters[$key] = ($counters[$key] ?? 0) + 1;

                $status = $this->invoiceStatus($idx, $offset);
                $paidAt = $status === 'paid'
                    ? ($offset === 0 ? now()->subDay() : $due->copy()->subDay()->setTime(10, 0))
                    : null;

                $invoice = Invoice::factory()->create([
                    'lease_id' => $lease->id,
                    'invoice_number' => sprintf('LIV-%s-%04d', $key, $counters[$key]),
                    'period' => $period,
                    'amount' => $lease->monthly_price,
                    'due_date' => $due,
                    'status' => $status,
                    'paid_at' => $paidAt,
                ]);

                $this->seedPayment($invoice, $idx, $offset, $paidAt, $admin);
            }
        }
    }

    private function invoiceStatus(int $idx, int $offset): string
    {
        return match (true) {
            $idx === 5 && $offset === 1 => 'overdue',
            $idx === 3 && $offset === 0 => 'pending',
            $offset === 0 && in_array($idx, [4, 5, 6]) => 'unpaid',
            default => 'paid',
        };
    }

    private function seedPayment(Invoice $invoice, int $idx, int $offset, ?CarbonInterface $paidAt, User $admin): void
    {
        $base = ['invoice_id' => $invoice->id, 'amount' => $invoice->amount];

        if ($invoice->status === 'paid') {
            $cash = $idx === 2 && $offset === 0;
            Payment::factory()->create($base + [
                'method' => $cash ? 'cash' : 'transfer',
                'paid_date' => $paidAt->toDateString(),
                'proof_path' => $cash ? null : 'payments/demo-proof.jpg',
                'status' => 'approved',
                'verified_by' => $admin->id,
                'verified_at' => $paidAt->copy()->addHours(3),
            ]);
        } elseif ($invoice->status === 'pending') {
            Payment::factory()->create($base + [
                'paid_date' => now()->toDateString(),
                'proof_path' => 'payments/demo-proof.jpg',
                'status' => 'pending',
            ]);
        } elseif ($idx === 4 && $offset === 0) {
            Payment::factory()->create($base + [
                'paid_date' => now()->subDays(2)->toDateString(),
                'proof_path' => 'payments/demo-proof.jpg',
                'status' => 'rejected',
                'verified_by' => $admin->id,
                'verified_at' => now()->subDay(),
                'reject_reason' => 'Nominal pada bukti transfer tidak sesuai dengan tagihan.',
            ]);
        }
    }

    private function seedComplaints($leases, User $admin): void
    {
        $rows = [
            [0, 'facility', 'AC tidak dingin', 'AC di kamar mulai tidak dingin sejak dua hari lalu.', 'open', null, false],
            [1, 'facility', 'Air kamar mandi mati', 'Air di kamar mandi sering mati pada pagi hari.', 'in_progress', 'Sedang dicek teknisi, mohon menunggu.', false],
            [2, 'cleanliness', 'Tempat sampah penuh', 'Tempat sampah di depan kamar belum diangkut beberapa hari.', 'resolved', 'Sudah dibersihkan dan jadwal angkut diperbarui.', true],
            [3, 'noise', 'Suara berisik malam hari', 'Ada suara musik keras di lantai atas setelah jam 11 malam.', 'rejected', 'Setelah dicek tidak ditemukan pelanggaran, akan kami pantau.', false],
            [4, 'security', 'Lampu lorong mati', 'Lampu lorong lantai 2 mati sehingga gelap saat malam.', 'open', null, false],
        ];

        foreach ($rows as [$i, $category, $title, $desc, $status, $response, $resolved]) {
            Complaint::factory()->create([
                'tenant_id' => $leases[$i]->tenant_id,
                'room_id' => $leases[$i]->room_id,
                'category' => $category,
                'title' => $title,
                'description' => $desc,
                'status' => $status,
                'admin_response' => $response,
                'responded_by' => $response ? $admin->id : null,
                'resolved_at' => $resolved ? now()->subDay() : null,
            ]);
        }
    }

    private function seedAnnouncements(User $admin): void
    {
        Announcement::factory()->create([
            'created_by' => $admin->id,
            'title' => 'Jadwal pembayaran sewa',
            'content' => 'Pembayaran sewa paling lambat pada tanggal jatuh tempo masing-masing. Mohon unggah bukti transfer lewat aplikasi.',
            'is_pinned' => true,
            'published_at' => now()->subDays(7),
        ]);
        Announcement::factory()->create([
            'created_by' => $admin->id,
            'title' => 'Pemadaman listrik terjadwal',
            'content' => 'Akan ada pemadaman listrik sementara untuk perawatan panel. Mohon siapkan penerangan cadangan.',
            'published_at' => now()->subDay(),
            'expired_at' => now()->addDays(2),
        ]);
        Announcement::factory()->create([
            'created_by' => $admin->id,
            'title' => 'Kerja bakti bulanan',
            'content' => 'Kerja bakti membersihkan area kos dilaksanakan hari Minggu pagi.',
            'published_at' => now()->subDays(20),
            'expired_at' => now()->subDays(10),
        ]);
    }

    private function seedExpenses(User $admin): void
    {
        $rows = [
            ['electricity', 'Tagihan listrik bulan ini', 1850000, 3],
            ['water', 'Tagihan air PDAM', 420000, 8],
            ['internet', 'Langganan internet', 450000, 15],
            ['cleaning', 'Jasa kebersihan mingguan', 300000, 22],
            ['maintenance', 'Perbaikan pompa air', 650000, 30],
            ['electricity', 'Tagihan listrik bulan lalu', 1720000, 38],
            ['water', 'Tagihan air PDAM bulan lalu', 400000, 45],
            ['maintenance', 'Ganti lampu lorong', 180000, 52],
            ['other', 'Pembelian alat kebersihan', 250000, 60],
            ['internet', 'Langganan internet bulan lalu', 450000, 75],
        ];

        foreach ($rows as [$category, $desc, $amount, $daysAgo]) {
            Expense::factory()->create([
                'created_by' => $admin->id,
                'category' => $category,
                'description' => $desc,
                'amount' => $amount,
                'expense_date' => now()->subDays($daysAgo)->toDateString(),
            ]);
        }
    }
}

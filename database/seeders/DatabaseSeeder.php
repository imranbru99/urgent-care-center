<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(602) 555-0413',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulsehaven.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0413',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'triage@pulsehaven.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0413',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pulsehaven Urgent Care',
            'company_phone' => '(602) 555-0413',
            'company_email' => 'hello@pulsehaven.example',
            'whatsapp' => '16025550413',
            'service_area' => 'Phoenix, Scottsdale, Tempe & Maricopa County',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Illness Visit Fee', 'sku' => 'UC-ILL-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Minor Injury Visit', 'sku' => 'UC-INJ-1', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Rapid Flu/COVID Combo Test', 'sku' => 'TEST-FC-1', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 49, 'stock_qty' => 180],
            ['name' => 'Suture Tray', 'sku' => 'SUP-SUT-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Splint Kit (wrist)', 'sku' => 'SUP-SPL-W', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Occupational Visit Fee', 'sku' => 'UC-OCC-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Wound Check Follow-up', 'sku' => 'UC-FU-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Pulse Ox Probe Covers (box)', 'sku' => 'SUP-POX-1', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Ruiz', 'email' => 'dana@example.com', 'phone' => '(602) 555-3301', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85018', 'address' => '4800 E Indian School'],
            ['name' => 'Eric Cho', 'email' => 'eric@scottsdalehr.example', 'phone' => '(480) 555-3310', 'company' => 'Scottsdale HR Desk', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '4200 N Scottsdale'],
            ['name' => 'Maya Singh', 'email' => 'maya@tempeuni.example', 'phone' => '(480) 555-3399', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 S Mill'],
            ['name' => 'Luis Ortega', 'email' => 'luis.ortega@example.com', 'phone' => '(602) 555-3188', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '200 W Washington'],
            ['name' => 'Hannah Kim', 'email' => 'hannah@desertfleet.example', 'phone' => '(602) 555-3177', 'company' => 'Desert Fleet Logistics', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85034', 'address' => '3800 E Washington'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Illness visit — Ruiz', 'service_type' => 'illness', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Occupational — Scottsdale HR', 'service_type' => 'occ', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 140],
            ['customer' => 2, 'title' => 'Rapid testing — Singh', 'service_type' => 'testing', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 49],
            ['customer' => 3, 'title' => 'Suture procedure — Ortega', 'service_type' => 'proc', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 245, 'final_amount' => 245],
            ['customer' => 4, 'title' => 'Wound check — Desert Fleet', 'service_type' => 'followup', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 55, 'final_amount' => 55],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Pulsehaven ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Check-in — Ruiz illness'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'triage',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Occ visit — Cho'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'visit',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Urgent Care vs ER: Choosing the Right Door',
                'excerpt' => 'Chest pain and severe trauma belong in the ER.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pulsehaven is built for illness and minor injury when you need same-day care without an ambulance.",
            ],
            [
                'title' => 'How Online Check-In Shortens the Lobby',
                'excerpt' => 'Triage starts before you sit.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1200&q=80',
                'body' => "Demographics and chief complaint land in the queue so clinicians see you sooner.",
            ],
            [
                'title' => 'Discharge Instructions Worth Keeping',
                'excerpt' => 'Paper that matches the chart.',
                'cover' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach aftercare and follow-up slots to the encounter so nothing is oral-only.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Wait time spike at lunch', 'body' => "Open an extra triage lane, update lobby ETA board, and pull a float tech if available."],
            ['category' => 'issues', 'title' => 'Rapid test kit low mid-shift', 'body' => "Move backup stock, adjust inventory, and note substitution if assay changes."],
            ['category' => 'guides', 'title' => 'Patient checklist before walk-in', 'body' => "Photo ID. Insurance card. Medication list. Online check-in if possible."],
            ['category' => 'guides', 'title' => 'From triage to discharge', 'body' => "Check-in.
Triage.
Provider visit.
Orders.
Discharge + follow-up."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create an encounter.
3. Schedule or walk-in queue.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: encounters, inventory, invoices, queues.
Staff: triage notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Queue shows empty but lobby full', 'body' => "Refresh walk-in status filters; check patients stuck in 'arrived' without triage."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}

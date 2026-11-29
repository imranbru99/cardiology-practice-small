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
                'phone' => '(843) 555-0152',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulsehavencardio.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0152',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@pulsehavencardio.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0152',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pulsehaven Cardiology',
            'company_phone' => '(843) 555-0152',
            'company_email' => 'hello@pulsehavencardio.example',
            'whatsapp' => '18435550152',
            'service_area' => 'Charleston, Mount Pleasant, Summerville & Lowcountry',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'New Patient Consult', 'sku' => 'CARD-NEW', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Echocardiogram', 'sku' => 'CARD-ECHO', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Stress Test', 'sku' => 'CARD-STR', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 620, 'stock_qty' => 999],
            ['name' => 'Holter Monitor Period', 'sku' => 'CARD-HOL', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Device Clinic Visit', 'sku' => 'CARD-DEV', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Holter Kit', 'sku' => 'EQ-HOL', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 16],
            ['name' => 'ECG Electrode Pack', 'sku' => 'SUP-ECG', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 140],
            ['name' => 'Lipid Pathway Visit', 'sku' => 'CARD-LIP', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 210, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'James Whitaker', 'email' => 'james@example.com', 'phone' => '(843) 555-3301', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '40 Broad St'],
            ['name' => 'Rosa Delgado', 'email' => 'rosa@mtppleasantpc.com', 'phone' => '(843) 555-3310', 'company' => 'Mount Pleasant Primary', 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '900 Houston Northcutt Blvd'],
            ['name' => 'Henry Cole', 'email' => 'ops@summervillecard.org', 'phone' => '(843) 555-3399', 'company' => 'Summerville Referral Desk', 'city' => 'Summerville', 'state' => 'SC', 'zip' => '29483', 'address' => '100 N Main St'],
            ['name' => 'Lila Park', 'email' => 'lila.park@example.com', 'phone' => '(843) 555-3188', 'company' => null, 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29403', 'address' => '200 King St'],
            ['name' => 'Owen Grant', 'email' => 'owen@lowcountrywell.com', 'phone' => '(843) 555-3177', 'company' => 'Lowcountry Wellness', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29407', 'address' => '1600 Sam Rittenberg Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Consult — James Whitaker', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 320],
            ['customer' => 1, 'title' => 'Stress test — Delgado', 'service_type' => 'stress', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 620],
            ['customer' => 2, 'title' => 'Echo — Summerville ref', 'service_type' => 'echo', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 540],
            ['customer' => 3, 'title' => 'Device clinic — Lila Park', 'service_type' => 'device', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 260, 'final_amount' => 260],
            ['customer' => 4, 'title' => 'Lipid pathway — Lowcountry', 'service_type' => 'lipid', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Consult — James Whitaker'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Stress — Rosa Delgado'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'stress',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Stress Test Day Actually Looks Like',
                'excerpt' => 'Prep and recovery should not be a mystery.',
                'cover' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pulsehaven walks patients through med holds, arrival timing, and what results mean for next steps.",
            ],
            [
                'title' => 'Reading Your Echo Report Without Panic',
                'excerpt' => 'Ejection fraction is not the whole story.',
                'cover' => 'https://images.unsplash.com/photo-1628348068343-c6a848dcebbc?auto=format&fit=crop&w=1200&q=80',
                'body' => "We explain structural findings in plain language and attach them to your care plan.",
            ],
            [
                'title' => 'Device Clinic Rhythm: Why Check Dates Matter',
                'excerpt' => 'Battery and lead notes belong on a schedule.',
                'cover' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Device clinics keep next interrogation dates visible so nothing slips a year.",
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
            ['category' => 'issues', 'title' => 'Unable to complete stress test due to symptoms', 'body' => "1. Stop and notify staff immediately.
2. Document symptoms on the visit.
3. Discuss alternate testing with the clinician.
4. Update the care job."],
            ['category' => 'issues', 'title' => 'Holter device not returned on time', 'body' => "Call Pulsehaven, confirm return window on the case, and note device serial in inventory."],
            ['category' => 'guides', 'title' => 'Prep for a new cardiology consult', 'body' => "1. Bring med list.
2. Note symptom timeline.
3. Bring prior ECGs if any.
4. Arrive early for vitals."],
            ['category' => 'guides', 'title' => 'From consult to testing complete', 'body' => "Consult.
Orders.
Test scheduled.
Results reviewed.
Plan updated.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/clients.
2. Create a cardiology case.
3. Schedule tests.
4. Track Holter kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Stress lab double-booked', 'body' => "Check overlapping appointments, move the later case, and confirm tech assignment."],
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

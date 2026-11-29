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
                'phone' => '(602) 555-0143',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@copperflowplumbing.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0143',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@copperflowplumbing.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0143',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperflow Plumbing',
            'company_phone' => '(602) 555-0143',
            'company_email' => 'hello@copperflowplumbing.example',
            'whatsapp' => '16025550143',
            'service_area' => 'Phoenix, Scottsdale, Tempe & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Service Call Diagnostic', 'sku' => 'PL-DIAG', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => 'Water Heater Install Labor', 'sku' => 'PL-WH-LAB', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Drain Camera Visit', 'sku' => 'PL-CAM', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => '1/2 in Ball Valve', 'sku' => 'PART-BV-12', 'category' => 'parts', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 120],
            ['name' => 'Toilet Supply Kit', 'sku' => 'PART-TSK', 'category' => 'parts', 'unit_cost' => 6, 'unit_price' => 22, 'stock_qty' => 90],
            ['name' => 'P-Trap Assembly', 'sku' => 'PART-PTRAP', 'category' => 'parts', 'unit_cost' => 5, 'unit_price' => 18, 'stock_qty' => 100],
            ['name' => 'Water Heater Expansion Tank', 'sku' => 'PART-EXP', 'category' => 'parts', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 25],
            ['name' => 'Pipe Repair Clamp', 'sku' => 'PART-CLAMP', 'category' => 'parts', 'unit_cost' => 4, 'unit_price' => 16, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rosa Mendoza', 'email' => 'rosa@example.com', 'phone' => '(602) 555-4401', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4000 E Camelback Rd'],
            ['name' => 'Tyler Brooks', 'email' => 'tyler@scottsdalevillas.example', 'phone' => '(602) 555-4410', 'company' => 'Scottsdale Villas PM', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Indian School Rd'],
            ['name' => 'Mei Lin', 'email' => 'ops@tempestudent.example', 'phone' => '(602) 555-4499', 'company' => 'Tempe Student Housing', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1000 E University Dr'],
            ['name' => 'Carl Nguyen', 'email' => 'carl.nguyen@example.com', 'phone' => '(602) 555-4488', 'company' => null, 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 W Main St'],
            ['name' => 'Hannah Ortiz', 'email' => 'hannah@eastvalleycafe.example', 'phone' => '(602) 555-4477', 'company' => 'East Valley Cafe Group', 'city' => 'Chandler', 'state' => 'AZ', 'zip' => '85224', 'address' => '1000 N Arizona Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Camelback slab leak isolate + repair', 'service_type' => 'leak', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 1850],
            ['customer' => 1, 'title' => 'Scottsdale Villas water heater x4', 'service_type' => 'water_heater', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'Tempe re-pipe — building B', 'service_type' => 'repipe', 'status' => 'quoted', 'sq_ft' => 24, 'quoted_amount' => 48000],
            ['customer' => 3, 'title' => 'Mesa main drain camera + clear', 'service_type' => 'drain', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Chandler cafe fixture install pack', 'service_type' => 'fixture', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 2100, 'final_amount' => 2050],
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
                    'notes' => 'Seeded demo job for Copperflow ERP.',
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
            ['title' => 'Leak diagnose — Mendoza'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Heater swap — Scottsdale Villas'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What To Do in the First Five Minutes of a Leak',
                'excerpt' => 'Shutoff beats towels.',
                'cover' => 'https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?auto=format&fit=crop&w=1200&q=80',
                'body' => "Know your main shutoff. Copperflow techs isolate, photograph, and repair — but stopping the water first saves floors.",
            ],
            [
                'title' => 'When a Water Heater Should Be Replaced vs Repaired',
                'excerpt' => 'Age, rust, and recovery matter.',
                'cover' => 'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We quote repairs when they make sense and replacements when tanks are past honest life.",
            ],
            [
                'title' => 'Why Re-Pipes Are Phased by Zone in Phoenix Homes',
                'excerpt' => 'Partial water beats total outage.',
                'cover' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Copperflow phases re-pipes so households keep bathrooms online during the project.",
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
            ['category' => 'issues', 'title' => 'No hot water after heater swap', 'body' => "1. Verify gas/electric supply.
2. Check T&P and mixing valve.
3. Bleed air.
4. Update ticket notes."],
            ['category' => 'issues', 'title' => 'Recurring kitchen drain clog', 'body' => "Camera the line, note belly or roots, quote permanent fix, avoid blind snaking loops."],
            ['category' => 'guides', 'title' => 'Homeowner prep for plumber visit', 'body' => "1. Clear under sinks.
2. Note shutoff locations.
3. Secure pets.
4. Share prior repair history."],
            ['category' => 'guides', 'title' => 'From emergency shutoff to permanent repair', 'body' => "Isolate.
Stabilize.
Photo log.
Parts.
Permanent repair.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a plumbing ticket.
3. Schedule techs.
4. Track van parts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Van inventory shows zero ball valves', 'body' => "Restock from warehouse, adjust stock after count, sync truck kits."],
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

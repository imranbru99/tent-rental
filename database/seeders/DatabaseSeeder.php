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
                'phone' => '(615) 555-0220',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@canopyridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0220',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crews@canopyridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0220',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Canopyridge Tent Co',
            'company_phone' => '(615) 555-0220',
            'company_email' => 'hello@canopyridge.example',
            'whatsapp' => '16155550220',
            'service_area' => 'Nashville, Franklin, Murfreesboro, Hendersonville & Mid-TN',
            'tax_rate' => '9.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '20x40 Frame Tent (day)', 'sku' => 'TN-FR-2040', 'category' => 'equipment', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 12],
            ['name' => '40x60 Clearspan (day)', 'sku' => 'TN-CS-4060', 'category' => 'equipment', 'unit_cost' => 450, 'unit_price' => 1100, 'stock_qty' => 6],
            ['name' => 'Sidewall Panel (day)', 'sku' => 'TN-SW', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 200],
            ['name' => 'Dance Floor Section', 'sku' => 'TN-FL', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 80],
            ['name' => 'Install Crew Day', 'sku' => 'TN-INS', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Strike Crew Day', 'sku' => 'TN-STR', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 580, 'stock_qty' => 999],
            ['name' => 'Site Survey', 'sku' => 'TN-SRV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Weather Hold Deposit', 'sku' => 'TN-DEP', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 300, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Benton', 'email' => 'ava@musiccityweddings.example', 'phone' => '(615) 555-3301', 'company' => 'Music City Weddings', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '1200 Broadway'],
            ['name' => 'Cole Harper', 'email' => 'cole@franklinfields.example', 'phone' => '(615) 555-3310', 'company' => 'Franklin Fields Venue', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '400 Main St'],
            ['name' => 'Mia Soto', 'email' => 'ops@boroevents.example', 'phone' => '(615) 555-3399', 'company' => 'Boro Events Co', 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '200 E Main'],
            ['name' => 'Noah Greer', 'email' => 'noah.greer@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Hendersonville', 'state' => 'TN', 'zip' => '37075', 'address' => '100 W Main'],
            ['name' => 'Elle Parks', 'email' => 'elle@midtnfestivals.example', 'phone' => '(615) 555-3177', 'company' => 'Mid-TN Festivals', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37210', 'address' => '900 4th Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding frame tent — 20x40', 'service_type' => 'frame', 'status' => 'scheduled', 'sq_ft' => 800, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Festival clearspan — 40x60', 'service_type' => 'clearspan', 'status' => 'in_progress', 'sq_ft' => 2400, 'quoted_amount' => 1100],
            ['customer' => 2, 'title' => 'Sidewalls — rain forecast', 'service_type' => 'sidewall', 'status' => 'quoted', 'sq_ft' => 400, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Install — Franklin Fields', 'service_type' => 'install', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 650, 'final_amount' => 650],
            ['customer' => 4, 'title' => 'Flooring package — lawn grade', 'service_type' => 'flooring', 'status' => 'invoiced', 'sq_ft' => 600, 'quoted_amount' => 420, 'final_amount' => 400],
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
                    'notes' => 'Seeded demo job for Canopyridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.75/100), 2) : 0,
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
            ['title' => 'Site survey — Music City wedding'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'survey',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install — Franklin clearspan'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Site Surveys Beat Guessing Stake Depth',
                'excerpt' => 'Lawn photos hide irrigation and rock.',
                'cover' => 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1200&q=80',
                'body' => "Canopyridge documents power, stakes, and access before install day.",
            ],
            [
                'title' => 'Sidewalls as a Weather Decision, Not an Upsell',
                'excerpt' => 'Forecasts change — the job record should too.',
                'cover' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1200&q=80',
                'body' => "We update sidewall decisions on the booking when wind and rain shift.",
            ],
            [
                'title' => 'Strike Windows That Respect Neighbor Quiet Hours',
                'excerpt' => 'Teardown needs a plan, not a 2am surprise.',
                'cover' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Strike crews schedule noise-aware windows with venue contacts.",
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
            ['category' => 'issues', 'title' => 'Wind hold on install morning', 'body' => "1. Check forecast threshold.
2. Notify planner and venue.
3. Update ERP window.
4. Confirm ballast or delay plan."],
            ['category' => 'issues', 'title' => 'Missing sidewall panels after strike', 'body' => "Pause deposit, recount inventory, photo damage, and invoice shortages."],
            ['category' => 'guides', 'title' => 'Planner checklist before install', 'body' => "1. Share site photos.
2. Confirm power and access.
3. Lock guest count.
4. Review weather hold policy."],
            ['category' => 'guides', 'title' => 'From survey to strike', 'body' => "Survey.
Quote.
Deposit.
Install.
Event.
Strike.
Close invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create tent jobs.
3. Schedule survey/install/strike.
4. Track tent inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tent jobs, inventory, invoices, scheduling.
Staff: crew and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Tent SKU free but panels on truck', 'body' => "Return units from closed jobs. Adjust stock after count. Check open installs holding inventory."],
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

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
                'phone' => '(617) 555-0164',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shelloramacarons.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0164',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'boutique@shelloramacarons.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0164',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Shellora Macarons',
            'company_phone' => '(617) 555-0164',
            'company_email' => 'hello@shelloramacarons.example',
            'whatsapp' => '16175550164',
            'service_area' => 'Boston, Cambridge, Brookline, Somerville & Greater Boston',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Boutique Assortment (12)', 'sku' => 'MAC-12', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 120],
            ['name' => 'Seasonal Box (18)', 'sku' => 'MAC-SEA', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 42, 'stock_qty' => 999],
            ['name' => 'Gift Tin (24)', 'sku' => 'MAC-TIN', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Wedding Favor Pack', 'sku' => 'MAC-FAV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Wholesale Tray (48)', 'sku' => 'MAC-WH', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 96, 'stock_qty' => 30],
            ['name' => 'Shell Color Kit', 'sku' => 'SUP-SHELL', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Tin & Ribbon Pack', 'sku' => 'SUP-TIN', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 70],
            ['name' => 'Pickup Hold Slot', 'sku' => 'MAC-HOLD', 'category' => 'service', 'unit_cost' => 3, 'unit_price' => 8, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Claire Dunn', 'email' => 'claire@example.com', 'phone' => '(617) 555-3301', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '300 Newbury St'],
            ['name' => 'Henry Cole', 'email' => 'henry@backbaycafe.com', 'phone' => '(617) 555-3310', 'company' => 'Back Bay Cafe', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '100 Commonwealth Ave'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@cambridgeevents.org', 'phone' => '(617) 555-3399', 'company' => 'Cambridge Events Desk', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '1 Broadway'],
            ['name' => 'James Whitaker', 'email' => 'james.w@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Brookline', 'state' => 'MA', 'zip' => '02445', 'address' => '200 Washington St'],
            ['name' => 'Ava Nguyen', 'email' => 'ava@somervillewell.com', 'phone' => '(617) 555-3177', 'company' => 'Somerville Wellness', 'city' => 'Somerville', 'state' => 'MA', 'zip' => '02143', 'address' => '50 Bow St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Gift tin — Dunn', 'service_type' => 'tin', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 55],
            ['customer' => 1, 'title' => 'Wholesale trays — Back Bay Cafe', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 96, 'quoted_amount' => 192],
            ['customer' => 2, 'title' => 'Wedding favors — Cambridge desk', 'service_type' => 'favor', 'status' => 'quoted', 'sq_ft' => 100, 'quoted_amount' => 120],
            ['customer' => 3, 'title' => 'Seasonal box — Whitaker', 'service_type' => 'seasonal', 'status' => 'completed', 'sq_ft' => 18, 'quoted_amount' => 42, 'final_amount' => 42],
            ['customer' => 4, 'title' => 'Pickup hold — Somerville', 'service_type' => 'hold', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 8, 'final_amount' => 8],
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
                    'notes' => 'Seeded demo job for Shellora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Tin pickup — Dunn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(12, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale drop — Back Bay Cafe'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'wholesale',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Macaron Feet Matter on a Humid Day',
                'excerpt' => 'Shell texture is a process note, not luck.',
                'cover' => 'https://images.unsplash.com/photo-1558326567-98ae2405596b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Shellora logs humidity on batch jobs so feet stay consistent week to week.",
            ],
            [
                'title' => 'Seasonal Fillings With a Real End Date',
                'excerpt' => 'Limited means limited.',
                'cover' => 'https://images.unsplash.com/photo-1569864355282-5f072bf6c2bf?auto=format&fit=crop&w=1200&q=80',
                'body' => "We close seasonal runs when the filling lot ends — no phantom flavors on the board.",
            ],
            [
                'title' => 'Wholesale Trays for Boston Cafes',
                'excerpt' => 'Lot labels beat mystery deliveries.',
                'cover' => 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Partners see shelf guidance and reorder cadence on every tray invoice.",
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
            ['category' => 'issues', 'title' => 'Shells hollow after bake', 'body' => "1. Review humidity notes on the batch.
2. Adjust resting time.
3. Hold retail until QC passes.
4. Update the production job."],
            ['category' => 'issues', 'title' => 'Gift tin short on piece count', 'body' => "Recount against the order, remake missing shells, and never ship under count."],
            ['category' => 'guides', 'title' => 'Ordering wedding favor macarons', 'body' => "1. Confirm guest count.
2. Pick flavors and tags.
3. Lock packaging.
4. Schedule pickup or courier."],
            ['category' => 'guides', 'title' => 'From pipe to tin', 'body' => "Shell bake.
Fill.
Mature.
Pack.
Stage.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an order/batch job.
3. Schedule pickups.
4. Track shells and tins.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: boutique and kitchen updates."],
            ['category' => 'troubleshoot', 'title' => 'Tin packs show zero before weekend', 'body' => "Return unused packs on completed gifts. Adjust stock after delivery. Check open jobs holding supplies."],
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

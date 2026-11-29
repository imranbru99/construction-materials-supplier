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
                'phone' => '(602) 555-0714',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgeform.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0714',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'yard@ridgeform.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0714',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgeform Materials',
            'company_phone' => '(602) 555-0714',
            'company_email' => 'hello@ridgeform.example',
            'whatsapp' => '16025550714',
            'service_area' => 'Phoenix, Tempe, Mesa, Glendale, Scottsdale & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '2x4 Stud Bundle', 'sku' => 'CM-LUM', 'category' => 'product', 'unit_cost' => 8.2, 'unit_price' => 12.5, 'stock_qty' => 400],
            ['name' => '3/4 Crushed Base Ton', 'sku' => 'CM-AGG', 'category' => 'product', 'unit_cost' => 28, 'unit_price' => 42, 'stock_qty' => 200],
            ['name' => 'Drywall 1/2 Sheet', 'sku' => 'CM-DW', 'category' => 'product', 'unit_cost' => 9.5, 'unit_price' => 14.8, 'stock_qty' => 600],
            ['name' => 'Staged Delivery Slot', 'sku' => 'CM-DEL', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Metal Stud Bundle', 'sku' => 'SUP-MST', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Fastener Bucket Credit', 'sku' => 'SUP-FAS', 'category' => 'supplies', 'unit_cost' => 32, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Yard Forklift (hour)', 'sku' => 'EQ-FORK', 'category' => 'equipment', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 5],
            ['name' => 'Will-Call Rush Fee', 'sku' => 'CM-WC', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Diego Alvarez', 'email' => 'diego@example.com', 'phone' => '(602) 555-8401', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85009', 'address' => '2200 W Buckeye'],
            ['name' => 'Kara Nguyen', 'email' => 'kara@desertgc.example', 'phone' => '(480) 555-8410', 'company' => 'Desert GC Partners', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '900 S Mill Ave'],
            ['name' => 'Omar Hassan', 'email' => 'ops@eastvalleybuild.org', 'phone' => '(480) 555-8499', 'company' => 'East Valley Build', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '100 N Center'],
            ['name' => 'Priya Das', 'email' => 'priya.das@example.com', 'phone' => '(623) 555-8488', 'company' => null, 'city' => 'Glendale', 'state' => 'AZ', 'zip' => '85301', 'address' => '5800 W Glendale'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan@scottsdaleframes.example', 'phone' => '(480) 555-8477', 'company' => 'Scottsdale Frames', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '4200 N Drinkwater'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Lumber package — Alvarez duplex', 'service_type' => 'lumber', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 8400],
            ['customer' => 1, 'title' => 'Staged delivery — Desert GC', 'service_type' => 'delivery', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 990],
            ['customer' => 2, 'title' => 'Aggregates — East Valley pour', 'service_type' => 'aggregate', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 504],
            ['customer' => 3, 'title' => 'Drywall — Das remodel', 'service_type' => 'drywall', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 2664, 'final_amount' => 2664],
            ['customer' => 4, 'title' => 'Will-call — Scottsdale Frames', 'service_type' => 'willcall', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 45, 'final_amount' => 45],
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
                    'notes' => 'Seeded demo job for Ridgeform ERP.',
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
            ['title' => 'Yard intake — Diego Alvarez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(6, 0),
                'ends_at' => now()->addDays(1)->setTime(7, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery window — Desert GC'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Staged Loads Beat Dawn Yard Chaos',
                'excerpt' => 'Match trucks to pour days.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgeform sequences lumber and aggregates so crews stop hunting bins.",
            ],
            [
                'title' => 'Returns Need Photos Before Credits',
                'excerpt' => 'Condition decides restock.',
                'cover' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We photograph unused materials before credits hit the invoice.",
            ],
            [
                'title' => 'Will-Call Tickets Should Skip the Radio Loop',
                'excerpt' => 'Gate QR beats shouting.',
                'cover' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Same-day picks print gate tickets tied to the project file.",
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
            ['category' => 'issues', 'title' => 'Short lumber count on delivery', 'body' => "1. Photograph dunnage.
2. Compare ticket pick list.
3. Issue short-ship credit.
4. Schedule makeup load."],
            ['category' => 'issues', 'title' => 'Aggregate weight mismatch', 'body' => "Hold the ticket, verify scale printout, and adjust invoice before next pour."],
            ['category' => 'guides', 'title' => 'Prep a takeoff for yard quoting', 'body' => "1. Share elevations.
2. Note delivery gates.
3. Flag crane needs.
4. Lock pour dates."],
            ['category' => 'guides', 'title' => 'From quote to staged delivery', 'body' => "Quote.
Reserve.
Pick.
Load.
Deliver.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create tickets.
3. Schedule deliveries.
4. Track lumber and aggregates.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: yard updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Stud bundles show zero mid-pick', 'body' => "Check open tickets holding stock. Release unused packs. Reorder under min."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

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
                'phone' => '(206) 555-0226',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sleightgrove.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0226',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shows@sleightgrove.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0226',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sleightgrove Magicians',
            'company_phone' => '(206) 555-0226',
            'company_email' => 'hello@sleightgrove.example',
            'whatsapp' => '12065550226',
            'service_area' => 'Seattle, Bellevue, Tacoma & Puget Sound',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Close-Up Prop Kit', 'sku' => 'MG-CU-KIT', 'category' => 'props', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Parlor Table Package', 'sku' => 'MG-PRL-TBL', 'category' => 'props', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 6],
            ['name' => 'Stage Illusion Crate', 'sku' => 'MG-STG-1', 'category' => 'props', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 4],
            ['name' => 'Wireless Mic Rental (night)', 'sku' => 'MG-MIC-1', 'category' => 'av', 'unit_cost' => 15, 'unit_price' => 65, 'stock_qty' => 10],
            ['name' => 'Spare Card Deck Pack', 'sku' => 'MG-CARD-1', 'category' => 'consumable', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Travel Case Soft', 'sku' => 'MG-CASE-1', 'category' => 'gear', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 15],
            ['name' => 'Show Hour', 'sku' => 'SVC-SHOW-HR', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Tech Check Virtual', 'sku' => 'SVC-TECH-V', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@seattlecorp.example', 'phone' => '(206) 555-3701', 'company' => 'Seattle Corp Events', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1201 3rd Ave'],
            ['name' => 'James Park', 'email' => 'james@bellevuetech.example', 'phone' => '(425) 555-3710', 'company' => 'Bellevue Tech Hub', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Aisha Rahman', 'email' => 'aisha@tacomagala.example', 'phone' => '(253) 555-3799', 'company' => 'Tacoma Gala Society', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '902 Commerce St'],
            ['name' => 'Ben Foster', 'email' => 'ben@pugetsoundweddings.example', 'phone' => '(206) 555-3788', 'company' => 'Puget Sound Weddings', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98122', 'address' => '1400 E Union St'],
            ['name' => 'Clara Nguyen', 'email' => 'clara@kidsseattle.example', 'phone' => '(206) 555-3777', 'company' => 'Kids Seattle Parties', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98115', 'address' => '6500 25th Ave NE'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Cocktail walkaround — Seattle Corp', 'service_type' => 'closeup', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 980],
            ['customer' => 1, 'title' => 'Parlor show — Bellevue Tech', 'service_type' => 'parlor', 'status' => 'in_progress', 'sq_ft' => 60, 'quoted_amount' => 1450],
            ['customer' => 2, 'title' => 'Gala stage — Tacoma Gala', 'service_type' => 'stage', 'status' => 'quoted', 'sq_ft' => 400, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Wedding close-up — Puget Sound', 'service_type' => 'closeup', 'status' => 'completed', 'sq_ft' => 90, 'quoted_amount' => 1100, 'final_amount' => 1080],
            ['customer' => 4, 'title' => 'Kids birthday — Kids Seattle', 'service_type' => 'kids', 'status' => 'invoiced', 'sq_ft' => 25, 'quoted_amount' => 520, 'final_amount' => 520],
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
                    'notes' => 'Seeded demo job for Sleightgrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Show call — Seattle Corp cocktails'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'show',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(20, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tech check — Bellevue parlor'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'tech',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Close-Up vs Parlor vs Stage',
                'excerpt' => 'Match format to the room.',
                'cover' => 'https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sleightgrove maps sightlines and guest count before locking a show.",
            ],
            [
                'title' => 'Runtime Maps Planners Love',
                'excerpt' => 'Minutes beat vague hours.',
                'cover' => 'https://images.unsplash.com/photo-1507676184812-d8277238a8f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every booking includes a show arc hosts can put on a timeline.",
            ],
            [
                'title' => 'Corporate Mentalism Without Awkward Bits',
                'excerpt' => 'Brand-safe scripts.',
                'cover' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1200&q=80',
                'body' => "We capture talking points without revealing methods.",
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
            ['category' => 'issues', 'title' => 'Walkaround blocked by loud DJ', 'body' => "1. Move to quieter zones.
2. Shorten card pieces.
3. Coordinate with AV.
4. Log room note for next time."],
            ['category' => 'issues', 'title' => 'Stage wing space too tight', 'body' => "Swap to parlor set, confirm load-in photos, adjust illusion selection."],
            ['category' => 'guides', 'title' => 'Prep checklist before show call', 'body' => "1. Confirm runtime map.
2. Pack prop kit.
3. Verify mic and table.
4. Print travel window."],
            ['category' => 'guides', 'title' => 'From booking to curtain', 'body' => "Deposit.
Brief.
Travel.
Show.
Wrap.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add event clients.
2. Create a show booking.
3. Schedule show calls.
4. Track props and mics.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: shows, inventory, invoices, scheduling.
Staff: show notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Prop kit inventory shows missing decks', 'body' => "Return kits from completed shows. Adjust after studio count. Check open walkarounds."],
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

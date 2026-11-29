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
                'phone' => '(512) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightfendental.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@brightfendental.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightfen Dental',
            'company_phone' => '(512) 555-0148',
            'company_email' => 'hello@brightfendental.example',
            'whatsapp' => '15125550148',
            'service_area' => 'Austin, Round Rock, Cedar Park, Pflugerville & South Austin',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'New Patient Exam', 'sku' => 'DN-EXAM', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Hygiene Visit', 'sku' => 'DN-HYG', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Composite Filling', 'sku' => 'DN-FILL', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Crown Seat Visit', 'sku' => 'DN-CRN', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Whitening Kit', 'sku' => 'SUP-WHT', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 249, 'stock_qty' => 40],
            ['name' => 'Prophy Paste Pack', 'sku' => 'SUP-PRO', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Gloves Box (nitrile)', 'sku' => 'SUP-GLV', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Intraoral Camera (day)', 'sku' => 'EQ-CAM', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2100 S Lamar Blvd'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@southside.co', 'phone' => '(512) 555-3310', 'company' => 'Southside Media', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4400 Manchaca Rd'],
            ['name' => 'Priya Shah', 'email' => 'priya@roundrockpm.com', 'phone' => '(512) 555-3399', 'company' => 'Round Rock PM', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '100 E Main St'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus.quinn@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 Cypress Creek Rd'],
            ['name' => 'Elena Ruiz', 'email' => 'elena@oakandpine.org', 'phone' => '(512) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '301 Congress Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'New patient exam + hygiene', 'service_type' => 'exam', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 330],
            ['customer' => 1, 'title' => 'Upper molar crown', 'service_type' => 'restorative', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 1200],
            ['customer' => 2, 'title' => 'In-office whitening', 'service_type' => 'cosmetic', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 399],
            ['customer' => 3, 'title' => 'Emergency cracked cusp', 'service_type' => 'emergency', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 280, 'final_amount' => 265],
            ['customer' => 4, 'title' => 'Aligner consult — Shah', 'service_type' => 'ortho_consult', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Brightfen ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Hygiene — Morales'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'hygiene',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Crown seat — Southside Media'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'restorative',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a New Patient Exam Should Include',
                'excerpt' => 'Photos and a plan beat a rushed glance.',
                'cover' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightfen stores imaging on your visit record so you leave knowing findings — not guessing from the car.",
            ],
            [
                'title' => 'Whitening Without the Guesswork',
                'excerpt' => 'Shade photos keep results honest.',
                'cover' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We capture baseline shades and sensitivity notes before bleaching so touch-ups stay predictable.",
            ],
            [
                'title' => 'How We Track Crowns From Prep to Seat',
                'excerpt' => 'Lab due dates belong on the case.',
                'cover' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "Temps, shade, and seat dates live in ERP so the front desk is not hunting sticky notes.",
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
            ['category' => 'issues', 'title' => 'Tooth sensitivity after whitening', 'body' => "1. Pause trays if advised.
2. Use desensitizing paste.
3. Shorten wear time.
4. Message the chair if pain persists."],
            ['category' => 'issues', 'title' => 'Lost temporary crown', 'body' => "Call same day. Avoid sticky foods on that side. We reseat or remake temps from the case record."],
            ['category' => 'guides', 'title' => 'Prep for your first Brightfen visit', 'body' => "1. Bring ID and insurance cards.
2. List medications.
3. Note pain triggers.
4. Arrive 10 minutes early for forms."],
            ['category' => 'guides', 'title' => 'From exam to completed restorative plan', 'body' => "Exam.
Imaging.
Written plan.
Schedule.
Lab tracking.
Seat.
Recall."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/customers.
2. Create a dental case.
3. Schedule hygiene and seats.
4. Track kits and whitening stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: chair-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Prophy paste stock low mid-week', 'body' => "Check open hygiene visits holding kits. Reorder paste and gloves if under threshold."],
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

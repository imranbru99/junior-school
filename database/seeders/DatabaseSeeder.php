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
                'phone' => '(919) 555-4103',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@riverbendjuniorschool.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(919) 555-4103',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@riverbendjuniorschool.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(919) 555-4103',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverbend Junior School',
            'company_phone' => '(919) 555-4103',
            'company_email' => 'hello@riverbendjuniorschool.example',
            'whatsapp' => '19195554103',
            'service_area' => 'Raleigh, Cary, Durham, Wake Forest & Wake County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Grades 4-8 Semester Enrollment', 'sku' => 'RBJ-ENR', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 4200, 'stock_qty' => 999],
            ['name' => 'Weekly Advisory (semester)', 'sku' => 'RBJ-ADV', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Athletics Clearance', 'sku' => 'RBJ-ATH', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Semester Lab Fee', 'sku' => 'RBJ-LAB', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Overnight Trip Deposit', 'sku' => 'RBJ-TRIP', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'College-Prep Intro Seminar', 'sku' => 'RBJ-SEM', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Athletics Uniform Kit', 'sku' => 'RBJ-UNI', 'category' => 'supplies', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Science Lab Supply Pack', 'sku' => 'RBJ-SCI', 'category' => 'supplies', 'unit_cost' => 24, 'unit_price' => 0, 'stock_qty' => 110],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Brooks', 'email' => 'hannah.brooks@example.com', 'phone' => '(919) 555-7201', 'company' => null, 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27601', 'address' => '1500 Glenwood Ave'],
            ['name' => 'Cary Junior Boosters', 'email' => 'boosters@caryjunior.example', 'phone' => '(919) 555-7210', 'company' => 'Cary Junior Boosters', 'city' => 'Cary', 'state' => 'NC', 'zip' => '27511', 'address' => '800 Cary Towne Blvd'],
            ['name' => 'Omar Diallo', 'email' => 'omar.d@example.com', 'phone' => '(919) 555-7299', 'company' => null, 'city' => 'Durham', 'state' => 'NC', 'zip' => '27701', 'address' => '400 Main St'],
            ['name' => 'Lena Price', 'email' => 'lena.price@example.com', 'phone' => '(919) 555-7188', 'company' => null, 'city' => 'Wake Forest', 'state' => 'NC', 'zip' => '27587', 'address' => '100 Forestville Rd'],
            ['name' => 'Wake County Mentor Alliance', 'email' => 'mentors@wakecountyma.example', 'phone' => '(919) 555-7177', 'company' => 'Wake County Mentor Alliance', 'city' => 'Raleigh', 'state' => 'NC', 'zip' => '27603', 'address' => '3200 S Wilmington St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Spring enrollment — Brooks G5', 'service_type' => 'enrollment', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Advisory cohort — Mentor Alliance', 'service_type' => 'advisory', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 0],
            ['customer' => 2, 'title' => 'Athletics clearance — Diallo', 'service_type' => 'athletics', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 3, 'title' => 'Overnight trip — Price G7', 'service_type' => 'trip', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 350, 'final_amount' => 350],
            ['customer' => 4, 'title' => 'Lab fees — Cary Boosters', 'service_type' => 'labfee', 'status' => 'invoiced', 'sq_ft' => 32, 'quoted_amount' => 5920, 'final_amount' => 5920],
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
                    'notes' => 'Seeded demo job for Riverbend ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Advisor call — Hannah Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'advisory',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Athletics clearance — Omar Diallo'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'athletics',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Advisory Groups Need Notes, Not Vibes',
                'excerpt' => 'Middle years thrive on documented check-ins.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Riverbend advisors log goals weekly so parent conferences start with context.",
            ],
            [
                'title' => 'Athletics Clearance Before Tryout Day',
                'excerpt' => 'Missing forms bench students who are ready to play.',
                'cover' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearance checklists live on the athlete record with gear fees invoiced early.",
            ],
            [
                'title' => 'Semester Fees Parents Can Audit',
                'excerpt' => 'Transparent lab and trip lines reduce registrar calls.',
                'cover' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP statements separate tuition, labs, and deposits with due dates.",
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
            ['category' => 'issues', 'title' => 'Student missing advisory check-in', 'body' => "1. Notify advisor and homeroom.
2. Log absence on enrollment.
3. Schedule brief follow-up.
4. Share note with guardian."],
            ['category' => 'issues', 'title' => 'Trip deposit unpaid after deadline', 'body' => "Hold roster slot; send portal reminder; escalate to manager if medical forms are complete."],
            ['category' => 'guides', 'title' => 'Starting grade 6 at Riverbend', 'body' => "1. Meet advisor.
2. Complete athletics forms if applicable.
3. Pay semester lab fee.
4. Review block schedule."],
            ['category' => 'guides', 'title' => 'From application to first advisory', 'body' => "Apply.
Placement.
Advisor match.
Orientation.
First advisory.
Fall invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add pupils and guardians.
2. Assign advisors and rosters.
3. Track athletics clearance.
4. Invoice semester fees.
5. Record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rosters, athletics, invoices, trips.
Staff: advisory and classroom updates."],
            ['category' => 'troubleshoot', 'title' => 'Uniform kit size out of stock', 'body' => "Update size matrix; offer alternate SKU; notify athletics desk."],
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
    }
}

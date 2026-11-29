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
                'phone' => '(206) 555-0161',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bloomnestfertility.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0161',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@bloomnestfertility.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0161',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bloomnest Fertility',
            'company_phone' => '(206) 555-0161',
            'company_email' => 'hello@bloomnestfertility.example',
            'whatsapp' => '12065550161',
            'service_area' => 'Seattle, Bellevue, Tacoma & Puget Sound',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fertility Consult', 'sku' => 'FER-CON', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Diagnostic Panel Visit', 'sku' => 'FER-LAB', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Cycle Monitoring Visit', 'sku' => 'FER-MON', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'IUI Cycle Package', 'sku' => 'FER-IUI', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'IVF Planning Session', 'sku' => 'FER-IVF', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Monitoring Kit Pack', 'sku' => 'SUP-MON', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 90],
            ['name' => 'Specimen Cup Pack', 'sku' => 'SUP-SPC', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 200],
            ['name' => 'Male Workup Visit', 'sku' => 'FER-MALE', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 260, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '1201 3rd Ave'],
            ['name' => 'Jordan Ellis', 'email' => 'jordan@bellevuefamily.com', 'phone' => '(206) 555-3310', 'company' => 'Bellevue Family Health', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Sofia Rahman', 'email' => 'ops@tacomareferral.org', 'phone' => '(206) 555-3399', 'company' => 'Tacoma Referral Desk', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Pacific Ave'],
            ['name' => 'Chris Nolan', 'email' => 'chris.nolan@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '300 Mercer St'],
            ['name' => 'Aisha Patel', 'email' => 'aisha@pugetsoundob.com', 'phone' => '(206) 555-3177', 'company' => 'Puget Sound OB Network', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98104', 'address' => '1101 Madison St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Consult — Maya Chen', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 350],
            ['customer' => 1, 'title' => 'Monitoring — Ellis cycle', 'service_type' => 'monitor', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 780],
            ['customer' => 2, 'title' => 'IUI — Tacoma referral', 'service_type' => 'iui', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 980],
            ['customer' => 3, 'title' => 'Male workup — Chris Nolan', 'service_type' => 'male', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 260, 'final_amount' => 260],
            ['customer' => 4, 'title' => 'IVF planning — Puget Sound', 'service_type' => 'ivf_plan', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 480, 'final_amount' => 480],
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
                    'notes' => 'Seeded demo job for Bloomnest ERP.',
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
            ['title' => 'Consult — Maya Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Monitoring — Jordan Ellis'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'monitor',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Cycle Monitoring Mornings Require',
                'excerpt' => 'Timing windows beat guessing.',
                'cover' => 'https://images.unsplash.com/photo-1493894473891-10fc1e36dbf2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bloomnest maps ultrasound and lab slots to your cycle case so guidance is same-day and clear.",
            ],
            [
                'title' => 'IUI vs IVF Planning — Questions Worth Asking',
                'excerpt' => 'Readiness is more than a brochure.',
                'cover' => 'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "We walk through staging, monitoring load, and decision points before you commit.",
            ],
            [
                'title' => 'Bringing Prior Records to Your First Consult',
                'excerpt' => 'History shortens the diagnostic maze.',
                'cover' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3d045?auto=format&fit=crop&w=1200&q=80',
                'body' => "Prior labs and treatment notes help us stage testing without duplicate orders.",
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
            ['category' => 'issues', 'title' => 'Missed monitoring window', 'body' => "1. Call Bloomnest immediately.
2. Do not self-adjust meds.
3. Document timing on the cycle case.
4. Reschedule if advised."],
            ['category' => 'issues', 'title' => 'Lab results delayed on portal', 'body' => "Confirm the order on the cycle job and ask staff to attach results once released."],
            ['category' => 'guides', 'title' => 'Prep for a fertility consult', 'body' => "1. Bring prior labs.
2. List meds and cycles tried.
3. Note goals and timeline.
4. Arrive early for intake."],
            ['category' => 'guides', 'title' => 'From consult to first monitoring', 'body' => "Consult.
Diagnostics.
Plan review.
Monitoring scheduled.
Guidance logged.
Invoice updated."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a cycle/case job.
3. Schedule monitoring.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Monitoring slot overbooked', 'body' => "Check morning overlaps, move the later patient, and confirm ultrasound room."],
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

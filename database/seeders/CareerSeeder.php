<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CategoryCareer;
use App\Models\CareerPost;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Categories
        $categories = [
            'Management' => 'management',
            'Technology' => 'technology',
            'Marketing' => 'marketing',
            'Human Resources' => 'human-resources',
            'Operations' => 'operations',
        ];

        foreach ($categories as $name => $slug) {
            CategoryCareer::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'status' => 'Active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 2. Create Career Posts
        $posts = [
            [
                'category' => 'Technology',
                'name' => 'Senior Backend Developer',
                'decs' => [
                    'location' => 'Jakarta, Indonesia (Hybrid)',
                    'type' => 'Full-time',
                    'salary' => 'IDR 18.000.000 - 28.000.000',
                    'description' => 'We are seeking an experienced Backend Developer to join our tech team. You will be responsible for building scalable APIs and managing our server-side infrastructure.',
                    'responsibilities' => "Design and build advanced applications for the backend platform\nCollaborate with cross-functional teams to define, design, and ship new features\nUnit-test code for robustness, including edge cases, usability, and general reliability\nWork on bug fixing and improving application performance",
                    'requirements' => "Bachelor's degree in Computer Science or related field\n5+ years of experience with Laravel/PHP\nStrong knowledge of MySQL and Redis\nExperience with AWS is a plus\nGood communication skills",
                ],
            ],
            [
                'category' => 'Marketing',
                'name' => 'Digital Marketing Specialist',
                'decs' => [
                    'location' => 'Jakarta, Indonesia',
                    'type' => 'Full-time',
                    'salary' => 'IDR 10.000.000 - 15.000.000',
                    'description' => 'We are looking for a creative Digital Marketing Specialist to manage our online presence and digital campaigns.',
                    'responsibilities' => "Plan and execute all digital marketing, including SEO/SEM, marketing database, email, social media and display advertising campaigns\nDesign, build and maintain our social media presence\nMeasure and report performance of all digital marketing campaigns",
                    'requirements' => "Proven working experience in digital marketing\nDemonstrable experience leading and managing SEO/SEM, marketing database, email, social media and/or display advertising campaigns\nHighly creative with experience in identifying target audiences and devising digital campaigns that engage, inform and motivate",
                ],
            ],
            [
                'category' => 'Management',
                'name' => 'Project Manager',
                'decs' => [
                    'location' => 'Jakarta, Indonesia',
                    'type' => 'Contract',
                    'salary' => 'IDR 20.000.000 - 30.000.000',
                    'description' => 'We are looking for a Project Manager to oversee our key strategic initiatives.',
                    'responsibilities' => "Coordinate internal resources and third parties/vendors for the flawless execution of projects\nEnsure that all projects are delivered on-time, within scope and within budget\nAssist in the definition of project scope and objectives, involving all relevant stakeholders and ensuring technical feasibility",
                    'requirements' => "Great educational background, preferably in the fields of computer science or engineering for technical project managers\nProven working experience as a project administrator in the information technology sector\nSolid technical background, with understanding or hands-on experience in software development and web technologies",
                ],
            ],
            [
                'category' => 'Human Resources',
                'name' => 'HR Generalist',
                'decs' => [
                    'location' => 'Bandung, Indonesia',
                    'type' => 'Full-time',
                    'salary' => 'IDR 8.000.000 - 12.000.000',
                    'description' => 'The HR Generalist will run the daily functions of the Human Resource (HR) department including hiring and interviewing staff, administering pay, benefits, and leave, and enforcing company policies and practices.',
                    'responsibilities' => "Recruits, interviews, and facilitates the hiring of qualified job applicants for open positions\nConducts or acquires background checks and employee eligibility verifications\nImplements new hire orientation and employee recognition programs",
                    'requirements' => "Bachelor's degree in Human Resources, Business Administration, or related field required\nAt least one year of human resource management experience preferred\nExcellent verbal and written communication skills",
                ],
            ],
             [
                'category' => 'Operations',
                'name' => 'Operations Manager',
                'decs' => [
                    'location' => 'Surabaya, Indonesia',
                    'type' => 'Full-time',
                    'salary' => 'IDR 15.000.000 - 20.000.000',
                    'description' => 'We are looking for a professional Operations Manager to coordinate and oversee our organization’s operations.',
                    'responsibilities' => "Ensure all operations are carried on in an appropriate, cost-effective way\nImprove operational management systems, processes and best practices\nPurchase materials, plan inventory and oversee warehouse efficiency",
                    'requirements' => "Proven work experience as Operations Manager or similar role\nKnowledge of organizational effectiveness and operations management\nExperience budgeting and forecasting",
                ],
            ]
        ];

        foreach ($posts as $post) {
            $category = CategoryCareer::where('name', $post['category'])->first();

            if ($category) {
                // Check if post already exists to avoid duplicates if seeder runs multiple times
                $slug = Str::slug($post['name']);
                if (CareerPost::where('slug', $slug)->exists()) {
                    continue;
                }

                CareerPost::create([
                    'name' => $post['name'],
                    'id_category_career' => $category->id,
                    'slug' => $slug,
                    'banner_image' => null, // Or put a path if you have dummy images
                    'decs' => $post['decs'],
                    'contact' => [
                        'email' => 'careers@royalcrown.com',
                        'phone' => '+62 21 555 0199'
                    ],
                    'expired' => Carbon::now()->addDays(rand(15, 60)),
                    'status' => 'Active',
                    'created_at' => now()->subDays(rand(1, 10)),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

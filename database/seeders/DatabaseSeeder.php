<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\SiteSetting;
use App\Models\Stat;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $strategy = Service::create([
            'title' => 'Strategy',
            'slug' => 'strategy',
            'description' => 'We define roadmaps that align your digital presence with your business goals.',
            'icon' => '&#9670;',
            'sort_order' => 1,
        ]);
        ServiceItem::insert([
            ['service_id' => $strategy->id, 'name' => 'Brand Strategy', 'sort_order' => 1],
            ['service_id' => $strategy->id, 'name' => 'Digital Consulting', 'sort_order' => 2],
            ['service_id' => $strategy->id, 'name' => 'Market Research', 'sort_order' => 3],
            ['service_id' => $strategy->id, 'name' => 'Growth Planning', 'sort_order' => 4],
        ]);

        $design = Service::create([
            'title' => 'Design',
            'slug' => 'design',
            'description' => 'We craft beautiful, functional interfaces that delight users and convert visitors.',
            'icon' => '&#9632;',
            'sort_order' => 2,
        ]);
        ServiceItem::insert([
            ['service_id' => $design->id, 'name' => 'UI/UX Design', 'sort_order' => 1],
            ['service_id' => $design->id, 'name' => 'Brand Identity', 'sort_order' => 2],
            ['service_id' => $design->id, 'name' => 'Prototyping', 'sort_order' => 3],
            ['service_id' => $design->id, 'name' => 'Design Systems', 'sort_order' => 4],
        ]);

        $dev = Service::create([
            'title' => 'Development',
            'slug' => 'development',
            'description' => 'We build robust, scalable web applications using modern technology stacks.',
            'icon' => '&#9650;',
            'sort_order' => 3,
        ]);
        ServiceItem::insert([
            ['service_id' => $dev->id, 'name' => 'Web Development', 'sort_order' => 1],
            ['service_id' => $dev->id, 'name' => 'Mobile Apps', 'sort_order' => 2],
            ['service_id' => $dev->id, 'name' => 'E-Commerce', 'sort_order' => 3],
            ['service_id' => $dev->id, 'name' => 'API Development', 'sort_order' => 4],
        ]);

        $marketing = Service::create([
            'title' => 'Marketing',
            'slug' => 'marketing',
            'description' => 'We drive traffic, generate leads, and grow your revenue with data-driven marketing.',
            'icon' => '&#9679;',
            'sort_order' => 4,
        ]);
        ServiceItem::insert([
            ['service_id' => $marketing->id, 'name' => 'SEO Services', 'sort_order' => 1],
            ['service_id' => $marketing->id, 'name' => 'Paid Media', 'sort_order' => 2],
            ['service_id' => $marketing->id, 'name' => 'Content Marketing', 'sort_order' => 3],
            ['service_id' => $marketing->id, 'name' => 'Analytics', 'sort_order' => 4],
        ]);

        Portfolio::insert([
            [
                'title' => 'Fintech Dashboard Redesign',
                'slug' => 'fintech-dashboard-redesign',
                'category' => 'Web Development',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'HealthTech Rebrand',
                'slug' => 'healthtech-rebrand',
                'category' => 'Brand Identity',
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'title' => 'Luxury Fashion Platform',
                'slug' => 'luxury-fashion-platform',
                'category' => 'E-Commerce',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Fitness Tracking Suite',
                'slug' => 'fitness-tracking-suite',
                'category' => 'Mobile App',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'SaaS Growth Campaign',
                'slug' => 'saas-growth-campaign',
                'category' => 'SEO & Content',
                'is_featured' => false,
                'sort_order' => 5,
            ],
        ]);

        Testimonial::insert([
            [
                'client_name' => 'James Delaney',
                'client_title' => 'CEO',
                'client_company' => 'TechVista Inc.',
                'avatar_initials' => 'JD',
                'rating' => 5,
                'quote' => 'Smartnation transformed our digital presence completely. The team understood our vision and executed flawlessly.',
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Maria Reyes',
                'client_title' => 'Founder',
                'client_company' => 'Bloom Health',
                'avatar_initials' => 'MR',
                'rating' => 5,
                'quote' => 'Their design thinking approach elevated our product beyond what we thought possible. True professionals.',
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Alex Kim',
                'client_title' => 'CTO',
                'client_company' => 'Nova Finance',
                'avatar_initials' => 'AK',
                'rating' => 5,
                'quote' => 'Working with Smartnation felt like an extension of our own team. They delivered on time and on budget.',
                'sort_order' => 3,
            ],
        ]);

        Blog::insert([
            [
                'title' => 'The future of digital transformation in 2026',
                'slug' => 'future-digital-transformation-2026',
                'tag' => 'Strategy',
                'excerpt' => 'Exploring how AI and automation are reshaping the way businesses operate.',
                'published_at' => '2026-06-15 00:00:00',
                'sort_order' => 1,
            ],
            [
                'title' => 'Why design systems matter more than ever',
                'slug' => 'design-systems-matter',
                'tag' => 'Design',
                'excerpt' => 'Consistency, speed, and scalability through systematic design thinking.',
                'published_at' => '2026-06-08 00:00:00',
                'sort_order' => 2,
            ],
            [
                'title' => 'Building performant web apps at scale',
                'slug' => 'building-performant-web-apps',
                'tag' => 'Development',
                'excerpt' => 'Lessons learned from shipping high-traffic applications worldwide.',
                'published_at' => '2026-05-26 00:00:00',
                'sort_order' => 3,
            ],
        ]);

        Stat::insert([
            ['label' => 'Projects Delivered', 'value' => '150+', 'group' => 'about', 'sort_order' => 1],
            ['label' => 'Team Members', 'value' => '40+', 'group' => 'about', 'sort_order' => 2],
            ['label' => 'Client Satisfaction', 'value' => '98%', 'group' => 'about', 'sort_order' => 3],
            ['label' => 'Countries Reached', 'value' => '20+', 'group' => 'about', 'sort_order' => 4],
            ['label' => 'Years in Business', 'value' => '12+', 'group' => 'banner', 'sort_order' => 1],
            ['label' => 'Happy Clients', 'value' => '150+', 'group' => 'banner', 'sort_order' => 2],
            ['label' => 'Projects Done', 'value' => '200+', 'group' => 'banner', 'sort_order' => 3],
            ['label' => 'Team Members', 'value' => '40+', 'group' => 'banner', 'sort_order' => 4],
        ]);

        SiteSetting::insert([
            ['key' => 'company_name', 'value' => 'Web Smartnation Corp'],
            ['key' => 'tagline', 'value' => 'We build world-class digital solutions'],
            ['key' => 'hero_subtitle', 'value' => 'We help ambitious businesses evolve, scale, and reach the top through strategy, design, and technology.'],
            ['key' => 'email', 'value' => 'hello@smartnation.corp'],
            ['key' => 'phone', 'value' => '+1 800 123 4567'],
            ['key' => 'address', 'value' => '1234 Innovation Blvd., Suite 1500, San Francisco, CA 94107'],
            ['key' => 'about_text', 'value' => 'We are a team of creators, strategists, and technologists.'],
        ]);
    }
}

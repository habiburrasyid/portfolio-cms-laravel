<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(
            ['email' => 'habiburrasyid.assabily@gmail.com'],
            [
                'name' => 'Habiburrasyid Assabily',
                'short_name' => 'Rasyid',
                'role_headline' => 'Web Designer | UI/UX Designer | Frontend Developer',
                'hero_description' => 'Student at SMK Telkom Sidoarjo majoring in SIJA. Passionate about creating modern, simple, and interactive web experiences. Experienced in UI/UX Design, Frontend Development, and website design.',
                'about_paragraph_1' => 'I am Habiburrasyid Assabily, a student at SMK Telkom Sidoarjo majoring in Network Information Systems and Applications (SIJA). I have a strong interest in UI/UX Design, front-end development, and website design.',
                'about_paragraph_2' => 'Experienced in using Figma, HTML, CSS, Laravel, and JavaScript to create modern, simple, and interactive interfaces. I\'m passionate about learning new technologies and collaborating with others to build amazing digital solutions.',
                'avatar_path' => 'images/rased2.jpg',
                'cv_url' => 'https://drive.google.com/file/d/1gEKdUd6xns-bKwBJ8bQHXclnRBHSVLAD/view?usp=drive_link',
                'whatsapp' => '+62 8573 9439026',
                'whatsapp_url' => 'https://wa.me/6285739439026',
                'location' => 'Sidoarjo, Indonesia',
                'github_url' => 'https://github.com/habiburrasyid',
                'instagram_url' => 'https://www.instagram.com/rasyedd_/',
                'linkedin_url' => 'https://www.linkedin.com/in/habiburrasyid-assabily-059b672b8/',
            ]
        );

        $projects = [
            [
                'title' => 'VIADUX',
                'description' => 'Membangun website Viadux Parfum dari nol dengan desain UI/UX modern dan user-friendly. Website e-commerce yang elegan untuk produk parfum premium.',
                'image_path' => 'images/project-1.jpg',
                'project_url' => 'https://www.viadux.my.id/',
                'tags' => ['Figma', 'UI/UX Design', 'Responsive'],
                'sort_order' => 1,
            ],
            [
                'title' => 'COBLOAS',
                'description' => 'Cobloas adalah website UMKM untuk pemilihan digital yang mempermudah proses mencoblos online dengan interface yang intuitif.',
                'image_path' => 'images/project-2.jpg',
                'project_url' => 'https://www.figma.com/design/KDgEBH2dfubcaHpQi4acrh/projek',
                'tags' => ['Figma', 'UI/UX', 'React'],
                'sort_order' => 2,
            ],
            [
                'title' => 'SENANDIKA',
                'description' => 'Senandika adalah platform kesehatan mental dengan AI Chatbot pendukung emosi untuk membantu pengguna mengelola kesehatan mental mereka.',
                'image_path' => 'images/project-3.jpg',
                'project_url' => '#',
                'tags' => ['React', 'AI Chatbot', 'HTML/CSS'],
                'sort_order' => 3,
            ],
            [
                'title' => 'CV.SABIL RIZKY',
                'description' => 'Website company profile CV Sabil Rizky dengan informasi perusahaan, layanan, dan kontak dalam desain modern dan profesional.',
                'image_path' => 'images/project-4.jpg',
                'project_url' => 'https://www.figma.com/design/vIGoSouUaeWlz2U42AbQrQ/company-profile',
                'tags' => ['Figma', 'UI/UX Design', 'Branding'],
                'sort_order' => 4,
            ],
            [
                'title' => 'Kawan Belajar',
                'description' => 'UI/UX Design Figma untuk mobile aplikasi belajar online dengan desain modern dan user-friendly yang inovatif.',
                'image_path' => 'images/project-5.jpg',
                'project_url' => 'https://www.figma.com/design/WbMB7hkcQ4DozKEsPE0Px9',
                'tags' => ['Figma', 'Mobile App', 'UI/UX'],
                'sort_order' => 5,
            ],
            [
                'title' => 'Hijup',
                'description' => 'Hijup adalah e-commerce fashion muslim yang menawarkan berbagai modest wear dari desainer lokal dengan desain modern.',
                'image_path' => 'images/project-6.jpg',
                'project_url' => 'https://www.figma.com/design/igjJTuwhcap6H5zNZdTGdn/Hijup',
                'tags' => ['Figma', 'E-Commerce', 'UI Design'],
                'sort_order' => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }

        $experiences = [
            [
                'title' => 'Juara 2 Lomba O2SN Badminton Tingkat SMK Sederajat',
                'category' => 'Achievement',
                'year' => '2024',
                'organization' => 'Dinas Pendidikan Sidoarjo',
                'description' => 'Meraih prestasi juara 2 dalam kompetisi Badminton tingkat SMK se-Jawa Timur dengan performa terbaik.',
                'image_path' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=600&h=400&fit=crop',
                'icon' => '🏆',
                'gradient' => 'linear-gradient(135deg, #f59e0b, #fbbf24)',
                'sort_order' => 1,
            ],
            [
                'title' => 'Terbaik ke-1 Pameran & Ideate Project SIJA',
                'category' => 'Project',
                'year' => '2025',
                'organization' => 'SMK Telkom Sidoarjo',
                'description' => 'Terpilih sebagai yang terbaik dalam pameran dan presentasi project internalisasi program SIJA.',
                'image_path' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop',
                'icon' => '📊',
                'gradient' => 'linear-gradient(135deg, #9333ea, #7c3aed)',
                'sort_order' => 2,
            ],
            [
                'title' => 'East Java Student Leader Summit VOL 2',
                'category' => 'Event',
                'year' => '2025',
                'organization' => 'Telkom University Surabaya',
                'description' => 'Mengikuti summit untuk mengembangkan kepemimpinan dan networking bersama student leader.',
                'image_path' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop',
                'icon' => '📅',
                'gradient' => 'linear-gradient(135deg, #06b6d4, #22d3ee)',
                'sort_order' => 3,
            ],
            [
                'title' => 'Sekretaris Anniversary Skomda Militan 3',
                'category' => 'Position',
                'year' => '2025',
                'organization' => 'Skomda Militan SMK Telkom Sidoarjo',
                'description' => 'Bertugas sebagai sekretaris dalam kepanitiaan anniversary organisasi Skomda Militan.',
                'image_path' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop',
                'icon' => '👔',
                'gradient' => 'linear-gradient(135deg, #34d399, #6ee7b7)',
                'sort_order' => 4,
            ],
            [
                'title' => 'Freelance Brand Promotion Assistant',
                'category' => 'Work',
                'year' => '2025',
                'organization' => 'English1',
                'description' => 'Membantu dalam promosi dan marketing untuk brand English1 dengan strategi digital marketing.',
                'image_path' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop',
                'icon' => '💼',
                'gradient' => 'linear-gradient(135deg, #ef4444, #f87171)',
                'sort_order' => 5,
            ],
            [
                'title' => 'Peserta AISCO Sport Competition',
                'category' => 'Competition',
                'year' => '2023',
                'organization' => 'Universitas Negeri Surabaya',
                'description' => 'Berpartisipasi dalam kompetisi olahraga tingkat universitas yang diselenggarakan Unesa.',
                'image_path' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop',
                'icon' => '🎯',
                'gradient' => 'linear-gradient(135deg, #8b5cf6, #a78bfa)',
                'sort_order' => 6,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::updateOrCreate(['title' => $experience['title']], $experience);
        }

        $skills = [
            // Design Tools
            ['category' => 'Design Tools', 'name' => 'Figma', 'level' => 92, 'sort_order' => 1],
            ['category' => 'Design Tools', 'name' => 'Wireframing', 'level' => 85, 'sort_order' => 2],
            ['category' => 'Design Tools', 'name' => 'Prototyping', 'level' => 82, 'sort_order' => 3],
            ['category' => 'Design Tools', 'name' => 'Canva', 'level' => 80, 'sort_order' => 4],

            // Frontend & Web
            ['category' => 'Frontend & Web', 'name' => 'HTML5 & CSS3', 'level' => 88, 'sort_order' => 5],
            ['category' => 'Frontend & Web', 'name' => 'Laravel', 'level' => 74, 'sort_order' => 6],
            ['category' => 'Frontend & Web', 'name' => 'JavaScript', 'level' => 65, 'sort_order' => 7],
            ['category' => 'Frontend & Web', 'name' => 'Flutter & React', 'level' => 58, 'sort_order' => 8],

            // UI/UX Design
            ['category' => 'UI/UX Design', 'name' => 'User Interface', 'level' => 90, 'sort_order' => 9],
            ['category' => 'UI/UX Design', 'name' => 'Responsive Design', 'level' => 86, 'sort_order' => 10],
            ['category' => 'UI/UX Design', 'name' => 'Design Systems', 'level' => 76, 'sort_order' => 11],
            ['category' => 'UI/UX Design', 'name' => 'User Experience', 'level' => 72, 'sort_order' => 12],

            // Workflow & Tools
            ['category' => 'Workflow & Tools', 'name' => 'AI-Assisted Workflow', 'level' => 82, 'sort_order' => 13],
            ['category' => 'Workflow & Tools', 'name' => 'Team Collaboration', 'level' => 80, 'sort_order' => 14],
            ['category' => 'Workflow & Tools', 'name' => 'UI/UX QA & Debugging', 'level' => 78, 'sort_order' => 15],
            ['category' => 'Workflow & Tools', 'name' => 'Problem Solving', 'level' => 75, 'sort_order' => 16],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['category' => $skill['category'], 'name' => $skill['name']],
                $skill
            );
        }
    }
}
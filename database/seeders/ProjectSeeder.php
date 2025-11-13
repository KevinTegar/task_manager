<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Buat beberapa proyek contoh
        $projects = [
            [
                'nama_proyek' => 'Video Komersial Toyota',
                'deskripsi' => 'Klien: Toyota Indonesia - Pembuatan video komersial untuk kampanye terbaru',
                'tanggal_mulai' => '2023-08-01',
                'tanggal_selesai' => '2023-08-25',
                'status' => 'in_progress',
            ],
            [
                'nama_proyek' => 'Animasi Produk Honda',
                'deskripsi' => 'Klien: Honda Motor - Animasi 3D untuk produk terbaru',
                'tanggal_mulai' => '2023-08-15',
                'tanggal_selesai' => '2023-09-05',
                'status' => 'pending',
            ],
            [
                'nama_proyek' => 'Video Company Profile',
                'deskripsi' => 'Klien: PT. Maju Jaya - Video profil perusahaan',
                'tanggal_mulai' => '2023-08-10',
                'tanggal_selesai' => '2023-08-15',
                'status' => 'delayed',
            ],
            [
                'nama_proyek' => 'Iklan Radio',
                'deskripsi' => 'Klien: Radio Suara Jakarta - Produksi iklan radio',
                'tanggal_mulai' => '2023-08-20',
                'tanggal_selesai' => '2023-08-30',
                'status' => 'completed',
            ],
            [
                'nama_proyek' => 'Video Sosmed',
                'deskripsi' => 'Klien: Brand Lokal - Konten untuk media sosial',
                'tanggal_mulai' => '2023-08-25',
                'tanggal_selesai' => '2023-09-10',
                'status' => 'in_progress',
            ],
        ];

        foreach ($projects as $projectData) {
            $project = Project::create($projectData);
            
            // Buat tugas untuk setiap proyek
            $this->createTasksForProject($project);
        }
    }

    private function createTasksForProject($project)
    {
        $tasks = [
            [
                'nama_task' => 'Penyelesaian Editing Video',
                'deskripsi' => 'Menyelesaikan editing video sesuai storyboard yang telah disetujui',
                'assigned_to' => 'Andi (Editor)',
                'task_priority' => 'high',
                'deadline' => now()->addDay(),
                'status' => 'in_progress',
            ],
            [
                'nama_task' => 'Pembuatan Storyboard',
                'deskripsi' => 'Membuat storyboard berdasarkan konsep yang telah disetujui',
                'assigned_to' => 'Sari (Animator)',
                'task_priority' => 'medium',
                'deadline' => now()->addDays(3),
                'status' => 'review',
            ],
            [
                'nama_task' => 'Penyusunan Naskah',
                'deskripsi' => 'Menyusun naskah untuk video sesuai brief klien',
                'assigned_to' => 'Budi (Copywriter)',
                'task_priority' => 'low',
                'deadline' => now()->addDays(5),
                'status' => 'pending',
            ],
        ];

        foreach ($tasks as $taskData) {
            $project->tasks()->create($taskData);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Task;
use App\Models\User;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = Task::all();
        $users = User::all();

        if ($tasks->isEmpty() || $users->isEmpty()) {
            return;
        }

        $comments = [
            [
                'content' => 'Saya telah menyelesaikan editing video Toyota sesuai storyboard yang disetujui',
                'user_id' => $users->first()->id,
            ],
            [
                'content' => 'Progress storyboard Honda sudah 75% selesai, mohon review',
                'user_id' => $users->first()->id,
            ],
            [
                'content' => 'Klien Honda memberikan feedback positif untuk storyboard',
                'user_id' => $users->first()->id,
            ],
            [
                'content' => 'Naskah company profile terlambat karena revisi dari klien',
                'user_id' => $users->first()->id,
            ],
        ];

        foreach ($tasks as $index => $task) {
            if (isset($comments[$index])) {
                $task->comments()->create([
                    'content' => $comments[$index]['content'],
                    'user_id' => $comments[$index]['user_id'],
                ]);
            }
        }
    }
}

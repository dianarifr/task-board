<?php

namespace Database\Seeders;

use App\Actions\CreateBoard;
use App\Enums\TaskPriority;
use App\Models\Board;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'google_id' => 'demo-google-id',
                'name' => 'Demo',
                'avatar_url' => null,
            ],
        );

        foreach ($this->boardDefinitions() as $definition) {
            $this->seedBoard($user, $definition);
        }
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function seedBoard(User $user, array $definition): void
    {
        $board = $this->findOrCreateBoard($user, $definition['name']);

        $statusIds = $board->statuses()->pluck('id', 'name');

        $tags = [];

        foreach ($definition['tags'] as $name => $color) {
            $tags[$name] = $board->tags()->firstOrCreate(
                ['name' => $name],
                ['color' => $color],
            );
        }

        foreach ($definition['tasks'] as $position => $taskDefinition) {
            $task = $board->tasks()->firstOrCreate(
                ['title' => $taskDefinition['title']],
                [
                    'status_id' => $statusIds[$taskDefinition['status']],
                    'description' => $taskDefinition['description'] ?? null,
                    'priority' => $taskDefinition['priority'] ?? null,
                    'start_date' => $taskDefinition['start'] ?? null,
                    'due_date' => $taskDefinition['due'] ?? null,
                    'position' => $position,
                    'archived_at' => $taskDefinition['archived_at'] ?? null,
                ],
            );

            if (! $task->wasRecentlyCreated) {
                continue;
            }

            $this->attachTags($task, $tags, $taskDefinition['tags'] ?? []);
            $this->createSubtasks($task, $taskDefinition['subtasks'] ?? []);
        }
    }

    private function findOrCreateBoard(User $user, string $name): Board
    {
        $board = $user->boards()->where('name', $name)->first();

        if ($board instanceof Board) {
            return $board;
        }

        $board = app(CreateBoard::class)->handle($user, $name);

        $board->statuses()->where('name', 'Selesai')->update(['position' => 3]);

        $board->statuses()->create([
            'name' => 'Review',
            'position' => 2,
            'role' => null,
            'is_system' => false,
        ]);

        return $board;
    }

    /**
     * @param  array<string, Tag>  $tags
     * @param  array<int, string>  $names
     */
    private function attachTags(Task $task, array $tags, array $names): void
    {
        $task->tags()->sync(
            array_map(fn (string $name): int => $tags[$name]->getKey(), $names),
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $subtasks
     */
    private function createSubtasks(Task $task, array $subtasks): void
    {
        foreach ($subtasks as $position => $subtask) {
            $task->subtasks()->create([
                'title' => $subtask['title'],
                'description' => $subtask['description'] ?? null,
                'url' => $subtask['url'] ?? null,
                'due_date' => $subtask['due'] ?? null,
                'is_done' => $subtask['done'] ?? false,
                'position' => $position,
            ]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function boardDefinitions(): array
    {
        return [
            [
                'name' => 'Peluncuran Situs',
                'tags' => [
                    'desain' => 'bata',
                    'konten' => 'tarum',
                    'teknis' => 'nila',
                    'riset' => 'lumut',
                    'legal' => 'arang',
                ],
                'tasks' => [
                    [
                        'title' => 'Susun struktur halaman utama',
                        'status' => 'Progress',
                        'priority' => TaskPriority::High,
                        'start' => today()->subDays(5),
                        'due' => today()->addDays(2),
                        'tags' => ['desain', 'konten'],
                        'description' => '<p>Kerangka halaman utama: hero, layanan, bukti, dan CTA.</p>',
                        'subtasks' => [
                            ['title' => 'Kumpulkan referensi layout', 'done' => true],
                            ['title' => 'Tentukan urutan section', 'done' => true],
                            [
                                'title' => 'Wireframe desktop',
                                'due' => today()->addDay(),
                                'url' => 'https://example.com/referensi-layout',
                            ],
                            ['title' => 'Wireframe mobile', 'due' => today()->addDays(2)],
                        ],
                    ],
                    [
                        'title' => 'Tulis copy hero dan CTA',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Medium,
                        'due' => today(),
                        'tags' => ['konten'],
                        'subtasks' => [
                            ['title' => 'Riset tone brand', 'done' => true],
                            ['title' => 'Draf headline', 'due' => today()],
                            ['title' => 'Review bersama pemilik', 'due' => today()->addDay()],
                        ],
                    ],
                    [
                        'title' => 'Riset kata kunci halaman layanan',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Low,
                        'due' => today()->addDays(7),
                        'tags' => ['riset'],
                    ],
                    [
                        'title' => 'Setup analitik dan event dasar',
                        'status' => 'Review',
                        'tags' => ['teknis'],
                        'subtasks' => [
                            ['title' => 'Pasang tag halaman', 'done' => true],
                            ['title' => 'Uji event klik CTA', 'done' => true],
                        ],
                    ],
                    [
                        'title' => 'Perbaiki tampilan di HP',
                        'status' => 'Progress',
                        'priority' => TaskPriority::High,
                        'start' => today()->subDays(8),
                        'due' => today()->subDays(2),
                        'tags' => ['desain', 'teknis'],
                        'subtasks' => [
                            ['title' => 'Audit overflow 360px', 'done' => true],
                            ['title' => 'Rapikan jarak section', 'done' => true],
                            ['title' => 'Perbaiki menu navigasi', 'due' => today()->subDays(1)],
                            ['title' => 'Uji tap target', 'due' => today()],
                            ['title' => 'Cek dark mode', 'due' => today()->addDay()],
                        ],
                    ],
                    [
                        'title' => 'Uji form kontak',
                        'status' => 'Selesai',
                        'priority' => TaskPriority::Medium,
                        'start' => today()->subDays(12),
                        'due' => today()->subDay(),
                        'tags' => ['teknis'],
                        'subtasks' => [
                            ['title' => 'Kirim pesan percobaan', 'done' => true],
                            ['title' => 'Cek email masuk', 'done' => true],
                        ],
                    ],
                    [
                        'title' => 'Siapkan halaman kebijakan privasi',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Low,
                        'due' => today()->addDays(14),
                        'tags' => ['legal', 'konten'],
                    ],
                    [
                        'title' => 'Eksperimen hero versi gelap',
                        'status' => 'Progress',
                        'priority' => TaskPriority::Low,
                        'due' => today()->subDays(20),
                        'tags' => ['desain'],
                        'archived_at' => today()->subDays(15),
                        'subtasks' => [
                            ['title' => 'Buat varian warna', 'done' => true],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Kerja Harian',
                'tags' => [
                    'komunikasi' => 'jambu',
                    'administrasi' => 'tebu',
                    'teknis' => 'nila',
                    'rapat' => 'kunyit',
                ],
                'tasks' => [
                    [
                        'title' => 'Balas email klien prioritas',
                        'status' => 'Progress',
                        'priority' => TaskPriority::High,
                        'due' => today(),
                        'tags' => ['komunikasi'],
                    ],
                    [
                        'title' => 'Rapikan catatan rapat minggu lalu',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Medium,
                        'due' => today()->addDay(),
                        'tags' => ['administrasi', 'rapat'],
                        'subtasks' => [
                            ['title' => 'Gabungkan catatan', 'done' => true],
                            ['title' => 'Tandai keputusan', 'due' => today()],
                            ['title' => 'Bagikan ringkasan', 'due' => today()->addDay()],
                        ],
                    ],
                    [
                        'title' => 'Update status proyek di sheet',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Low,
                        'due' => today()->addDays(3),
                        'tags' => ['administrasi'],
                    ],
                    [
                        'title' => 'Review pull request tim',
                        'status' => 'Review',
                        'priority' => TaskPriority::High,
                        'due' => today()->addDays(2),
                        'tags' => ['teknis'],
                        'subtasks' => [
                            ['title' => 'Baca perubahan migrasi', 'done' => true],
                            ['title' => 'Cek test baru', 'done' => true],
                            ['title' => 'Coba jalankan lokal', 'done' => true],
                            ['title' => 'Tulis catatan review', 'due' => today()->addDay()],
                        ],
                    ],
                    [
                        'title' => 'Backup file kerja bulan ini',
                        'status' => 'Selesai',
                        'priority' => TaskPriority::Medium,
                        'start' => today()->subDays(3),
                        'due' => today()->subDay(),
                        'tags' => ['administrasi'],
                    ],
                    [
                        'title' => 'Daftar hadir rapat lama',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Low,
                        'due' => today()->subDays(30),
                        'tags' => ['rapat'],
                        'archived_at' => today()->subDays(25),
                    ],
                ],
            ],
            [
                'name' => 'Ide Konten',
                'tags' => [
                    'video' => 'bata',
                    'naskah' => 'tarum',
                    'visual' => 'jambu',
                    'jadwal' => 'kunyit',
                    'analitik' => 'lumut',
                ],
                'tasks' => [
                    [
                        'title' => 'Outline video kerja rapi',
                        'status' => 'Progress',
                        'priority' => TaskPriority::Medium,
                        'due' => today()->addDays(4),
                        'tags' => ['video', 'naskah'],
                        'subtasks' => [
                            ['title' => 'Tentukan hook', 'done' => true],
                            ['title' => 'Susun 3 poin utama', 'done' => true],
                            ['title' => 'Tulis transisi', 'due' => today()->addDays(2)],
                            ['title' => 'Siapkan contoh layar', 'due' => today()->addDays(3)],
                            ['title' => 'Baca ulang naskah', 'due' => today()->addDays(4)],
                        ],
                    ],
                    [
                        'title' => 'Cari referensi visual kertas',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Low,
                        'tags' => ['visual'],
                    ],
                    [
                        'title' => 'Draft thread tips fokus',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Medium,
                        'due' => today(),
                        'tags' => ['naskah'],
                    ],
                    [
                        'title' => 'Jadwalkan posting minggu ini',
                        'status' => 'Review',
                        'priority' => TaskPriority::High,
                        'due' => today()->addDay(),
                        'tags' => ['jadwal'],
                        'subtasks' => [
                            ['title' => 'Pilih 3 topik', 'done' => true],
                            ['title' => 'Tulis caption', 'done' => true],
                            ['title' => 'Set jam posting', 'done' => true],
                        ],
                    ],
                    [
                        'title' => 'Rekap performa bulan lalu',
                        'status' => 'Selesai',
                        'priority' => TaskPriority::Low,
                        'start' => today()->subDays(8),
                        'due' => today()->subDays(2),
                        'tags' => ['analitik'],
                        'subtasks' => [
                            ['title' => 'Tarik data jangkauan', 'done' => true],
                            ['title' => 'Catat 3 temuan', 'done' => true],
                        ],
                    ],
                    [
                        'title' => 'Ide podcast mingguan',
                        'status' => 'Pending',
                        'priority' => TaskPriority::Low,
                        'tags' => ['video'],
                        'archived_at' => today()->subDays(10),
                    ],
                ],
            ],
        ];
    }
}

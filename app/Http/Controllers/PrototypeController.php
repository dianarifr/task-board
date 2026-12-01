<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PrototypeController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $user = User::query()->where('email', 'demo@example.com')->first();

        if (! $user instanceof User) {
            return redirect()->route('home')->withErrors([
                'demo' => 'Data demo belum ada. Jalankan: php artisan db:seed --class=DemoSeeder',
            ]);
        }

        Auth::login($user, remember: true);

        $request->session()->regenerate();

        return redirect()->route('prototype.board');
    }

    public function board(): View
    {
        return view('prototype.board', [
            'board' => $this->boardData(),
        ]);
    }

    public function task(): View
    {
        return view('prototype.task', [
            'task' => $this->taskData(),
        ]);
    }

    public function taskCreate(): View
    {
        return view('prototype.task-form', [
            'mode' => 'create',
            'board' => ['name' => 'Peluncuran Situs'],
            'task' => [
                'title' => '',
                'description' => '',
                'priority' => null,
                'start_date' => '',
                'due_date' => '',
                'tag_names' => [],
            ],
            'tags' => $this->boardTags(),
        ]);
    }

    public function taskEdit(): View
    {
        return view('prototype.task-form', [
            'mode' => 'edit',
            'board' => ['name' => 'Peluncuran Situs'],
            'task' => [
                'title' => 'Susun struktur halaman utama',
                'description' => "Target: halaman utama siap dipakai untuk uji pengguna pertama.\n\nHero menjelaskan produk dalam satu kalimat.\nTiga bukti singkat, bukan testimoni panjang.\nCTA utama hanya satu warna aksen.",
                'priority' => 'tinggi',
                'start_date' => today()->subDays(5)->toDateString(),
                'due_date' => today()->addDays(2)->toDateString(),
                'tag_names' => ['desain', 'konten'],
            ],
            'tags' => $this->boardTags(),
        ]);
    }

    public function archive(): View
    {
        return view('prototype.archive', [
            'archive' => $this->archiveData(),
        ]);
    }

    public function states(): View
    {
        return view('prototype.states', [
            'progressExamples' => [
                ['done' => 0, 'total' => 0],
                ['done' => 3, 'total' => 5],
                ['done' => 5, 'total' => 5],
            ],
            'deadlineExamples' => [
                ['title' => 'Perbaiki tampilan di HP', 'due' => $this->due(-2), 'overdue' => true],
                ['title' => 'Tulis copy hero dan CTA', 'due' => $this->due(0), 'overdue' => false],
                ['title' => 'Riset kata kunci halaman layanan', 'due' => $this->due(7), 'overdue' => false],
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function boardData(): array
    {
        return [
            'name' => 'Peluncuran Situs',
            'filters' => ['Tag', 'Status', 'Prioritas', 'Deadline'],
            'tags' => $this->boardTags(),
            'statuses' => $this->boardStatuses(),
            'columns' => [
                [
                    'name' => 'Pending',
                    'tasks' => [
                        [
                            'title' => 'Tulis copy hero dan CTA',
                            'tags' => [$this->tag('konten', 'tarum')],
                            'due' => $this->due(0),
                            'overdue' => false,
                            'progress' => ['done' => 1, 'total' => 3],
                        ],
                        [
                            'title' => 'Riset kata kunci halaman layanan',
                            'tags' => [$this->tag('riset', 'lumut')],
                            'due' => $this->due(7),
                            'overdue' => false,
                            'progress' => ['done' => 0, 'total' => 0],
                        ],
                        [
                            'title' => 'Siapkan halaman kebijakan privasi',
                            'tags' => [$this->tag('legal', 'arang'), $this->tag('konten', 'tarum')],
                            'due' => $this->due(14),
                            'overdue' => false,
                            'progress' => ['done' => 0, 'total' => 0],
                        ],
                    ],
                ],
                [
                    'name' => 'Progress',
                    'tasks' => [
                        [
                            'title' => 'Susun struktur halaman utama',
                            'tags' => [$this->tag('desain', 'bata'), $this->tag('konten', 'tarum')],
                            'due' => $this->due(2),
                            'overdue' => false,
                            'progress' => ['done' => 2, 'total' => 4],
                        ],
                        [
                            'title' => 'Perbaiki tampilan di HP',
                            'tags' => [$this->tag('desain', 'bata'), $this->tag('teknis', 'nila')],
                            'due' => $this->due(-2),
                            'overdue' => true,
                            'progress' => ['done' => 2, 'total' => 5],
                        ],
                    ],
                ],
                [
                    'name' => 'Review',
                    'tasks' => [
                        [
                            'title' => 'Setup analitik dan event dasar',
                            'tags' => [$this->tag('teknis', 'nila')],
                            'due' => null,
                            'overdue' => false,
                            'progress' => ['done' => 2, 'total' => 2],
                        ],
                    ],
                ],
                [
                    'name' => 'Selesai',
                    'tasks' => [
                        [
                            'title' => 'Uji form kontak',
                            'tags' => [$this->tag('teknis', 'nila')],
                            'due' => ['label' => today()->subDay()->translatedFormat('j M'), 'state' => 'neutral'],
                            'overdue' => false,
                            'progress' => ['done' => 2, 'total' => 2],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function taskData(): array
    {
        return [
            'board' => 'Peluncuran Situs',
            'title' => 'Susun struktur halaman utama',
            'status' => 'Progress',
            'statuses' => $this->boardStatuses(),
            'priority' => 'Tinggi',
            'start' => today()->subDays(5)->translatedFormat('j M Y'),
            'due' => $this->due(2),
            'tags' => [$this->tag('desain', 'bata'), $this->tag('konten', 'tarum')],
            'description' => '<p><strong>Target:</strong> halaman utama siap dipakai untuk uji pengguna pertama.</p><ul><li>Hero menjelaskan produk dalam satu kalimat.</li><li>Tiga bukti singkat, bukan testimoni panjang.</li><li>CTA utama hanya satu warna aksen.</li></ul>',
            'progress' => ['done' => 2, 'total' => 4],
            'subtasks' => [
                [
                    'title' => 'Kumpulkan referensi layout',
                    'description' => 'Simpan 5 referensi kertas dan tipografi serif.',
                    'url' => null,
                    'due' => null,
                    'due_date' => null,
                    'is_done' => true,
                    'attachments' => [],
                ],
                [
                    'title' => 'Tentukan urutan section',
                    'description' => null,
                    'url' => 'https://example.com/referensi-layout',
                    'due' => null,
                    'due_date' => null,
                    'is_done' => true,
                    'attachments' => [
                        ['name' => 'referensi-layout.pdf', 'size' => '1,4 MB'],
                    ],
                ],
                [
                    'title' => 'Wireframe desktop',
                    'description' => 'Grid 12 kolom, lebar maksimum 1120px.',
                    'url' => null,
                    'due' => $this->due(1),
                    'due_date' => today()->addDay()->toDateString(),
                    'is_done' => false,
                    'attachments' => [],
                ],
                [
                    'title' => 'Wireframe mobile',
                    'description' => 'Uji dari 360px tanpa overflow horizontal.',
                    'url' => null,
                    'due' => $this->due(2),
                    'due_date' => today()->addDays(2)->toDateString(),
                    'is_done' => false,
                    'attachments' => [],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function archiveData(): array
    {
        return [
            'board' => 'Peluncuran Situs',
            'tasks' => [
                [
                    'title' => 'Eksperimen hero versi gelap',
                    'status' => 'Progress',
                    'archived' => today()->subDays(15)->translatedFormat('j M Y'),
                    'tags' => [$this->tag('desain', 'bata')],
                    'progress' => ['done' => 1, 'total' => 1],
                ],
                [
                    'title' => 'Draf lama halaman harga',
                    'status' => 'Pending',
                    'archived' => today()->subDays(9)->translatedFormat('j M Y'),
                    'tags' => [$this->tag('konten', 'tarum'), $this->tag('riset', 'lumut')],
                    'progress' => ['done' => 0, 'total' => 0],
                ],
                [
                    'title' => 'Catatan riset usang',
                    'status' => 'Selesai',
                    'archived' => today()->subDays(4)->translatedFormat('j M Y'),
                    'tags' => [$this->tag('riset', 'lumut')],
                    'progress' => ['done' => 3, 'total' => 3],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{name: string, role: string|null, is_system: bool, tasks: int}>
     */
    private function boardStatuses(): array
    {
        return [
            ['name' => 'Pending', 'role' => 'Masuk', 'is_system' => true, 'tasks' => 3],
            ['name' => 'Progress', 'role' => null, 'is_system' => false, 'tasks' => 2],
            ['name' => 'Review', 'role' => null, 'is_system' => false, 'tasks' => 1],
            ['name' => 'Selesai', 'role' => 'Selesai', 'is_system' => true, 'tasks' => 1],
        ];
    }

    /**
     * @return array<int, array{name: string, color: string}>
     */
    private function boardTags(): array
    {
        return [
            $this->tag('desain', 'bata'),
            $this->tag('konten', 'tarum'),
            $this->tag('teknis', 'nila'),
            $this->tag('riset', 'lumut'),
            $this->tag('legal', 'arang'),
        ];
    }

    /**
     * @return array{name: string, color: string}
     */
    private function tag(string $name, string $color): array
    {
        return ['name' => $name, 'color' => $color];
    }

    /**
     * @return array{label: string, state: string}
     */
    private function due(int $offsetInDays): array
    {
        return [
            'label' => today()->addDays($offsetInDays)->translatedFormat('j M'),
            'state' => match (true) {
                $offsetInDays < 0 => 'overdue',
                $offsetInDays <= 1 => 'soon',
                default => 'neutral',
            },
        ];
    }
}

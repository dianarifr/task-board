<?php

namespace Database\Factories;

use App\Models\Attachment;
use App\Models\Subtask;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attachment>
 */
class AttachmentFactory extends Factory
{
    protected $model = Attachment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subtask_id' => Subtask::factory(),
            'user_id' => User::factory(),
            'original_name' => 'catatan.pdf',
            'path' => 'attachments/'.fake()->unique()->uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(1024, 5242880),
        ];
    }
}

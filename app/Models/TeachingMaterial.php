<?php

namespace App\Models;

use Database\Factories\TeachingMaterialFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'slug', 'category', 'study_program_id', 'author_name', 'description', 'file_path', 'file_size', 'file_type', 'cover_path', 'download_count', 'is_published'])]
class TeachingMaterial extends Model
{
    /** @use HasFactory<TeachingMaterialFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'download_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }
}

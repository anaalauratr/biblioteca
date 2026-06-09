<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Emprestimo extends Model
{
    use HasFactory, softDeletes;

	protected $table = 'emprestimo';
public function aluno(): BelongsTo
    {
        return $this->belongsTo(Aluno::class);
    }

    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class);
    }
}

<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    protected $table = 'article';

    protected $fillable = [
        'title',
        'summary',
        'content',
        'author',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}
}

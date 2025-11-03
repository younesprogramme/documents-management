<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'file_path', 'user_id'];

    public function tags() {
        return $this->belongsToMany(Tag::class);
    }

    public function histories() {
        return $this->hasMany(DocumentHistory::class);
    }
}

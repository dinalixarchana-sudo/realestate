<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Property extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'property_image', 'description', 'location', 'price', 'contact_number'];
    protected function casts(): array { return ['price' => 'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}

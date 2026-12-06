<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Order;
use App\Models\Category;
use App\Models\Review;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Product extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'price', 'stock', 'is_active']) 
            ->logOnlyDirty() 
            ->dontLogEmptyChanges();
    }

    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'attributes',
        'image',
        'brand',
        'model',
        'power',
        'stock',
        'category_id',        
        'is_active', 
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

}

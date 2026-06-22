<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    protected $fillable = [
    'category_id',
    'vendor_id',
    'name',
    'brand',
    'model',
    'colors',
    'description',
    'is_for_sale',
    'is_for_rent',
    'sale_price',
    'rental_price_per_day',
    'status',
    'quantity',
];

protected $casts = [
    'is_for_sale' => 'boolean',
    'is_for_rent' => 'boolean',
    'sale_price' => 'decimal:2',
    'rental_price_per_day' => 'decimal:2',
    'quantity' => 'integer',
];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function vendorProfile()
{
    return $this->belongsTo(VendorProfile::class, 'vendor_id');
}
public function vendor()
{
    return $this->belongsTo(\App\Models\VendorProfile::class, 'vendor_id');
}
public function mainImage()
{
    return $this->hasOne(InstrumentImage::class)->latestOfMany();
}

public function images()
{
    return $this->hasMany(InstrumentImage::class);
}

public function rentalItems()
{
    return $this->hasMany(RentalItem::class);
}

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}

public function reviews()
{
    return $this->hasMany(Review::class);
}
public function wishlists()
{
    return $this->hasMany(Wishlist::class);
}
public function maintenanceRecords()
{
    return $this->hasMany(MaintenanceRecord::class);
}

}

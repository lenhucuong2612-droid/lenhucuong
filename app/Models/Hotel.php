<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Star\ModelOfStarTrait;
class Hotel extends Model
{
    //
  
    protected $table = "hotels";
    protected $guarded = [];
    public function getSlugFullAttribute()
    {
        return makeLinkHotel('hotel', $this->attributes['id'], $this->attributes['slug']);
    }
    // get category by relationship 1 - nhieu
    // 1 category_tours có nhiều tours
    // 1 tour có 1 category_tours
    // use belongsTo để truy xuất ngược từ tour lấy data trong table category
    public function category()
    {
        return $this->belongsTo(CategoryHotel::class, 'category_id', 'id');
    }
    // get category by relationship nhiều - 1
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'id');
    }
     public function images()
     {
         return $this->hasMany(HotelImage::class, "hotel_id", "id");
     }
    public function hotelAttributes()
    {
        return $this->hasMany(HotelAttribute::class, "hotel_id", "id");
    }
    public function paragraphs()
    {
        return $this->hasMany(ParagraphHotel::class, 'hotel_id', 'id');
    }
    public function comments()
    {
        return $this->hasMany(HotelComment::class, "hotel_id", "id");
    }
    public function configStar(){
        return  config('star.hotelStar');
    }
}

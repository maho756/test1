<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'last_name',
        'first_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'category_id',
        'detail',
    ];

    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
 
    public function scopeKeywordSearch($query, $keyword)
    {
        if (!empty($keyword)) {
        $query->where(function ($q) use ($keyword) {
            $q->where('last_name', 'like', "%{$keyword}%")
            ->orWhere('first_name', 'like', "%{$keyword}%")
            ->orWhereRaw("CONCAT(last_name, first_name) LIKE ?", ["%{$keyword}%"])
            ->orWhere('email', 'like', "%{$keyword}%");
            });
        }
    }
    /**
     * 性別で検索
     */
    public function scopeGenderSearch($query, $gender)
    {
        if (!empty($gender) && $gender !== 'all'){
        $query->where('gender', $gender);
        }
        return $query;
    }


    /**
     * カテゴリ（お問い合わせの種類）で検索
     */
    
    public function scopeCategorySearch($query, $inquiryType)
    {
        if (!empty($inquiryType)) {
            return $query->where('category_id', $inquiryType);
        }

        return $query;
    }


    /**
     * 日付で検索
     */
    public function scopeDateSearch($query, $date)
    {
        if (!empty($date)) {
            $query->whereDate('created_at', $date);
        }
    }
}



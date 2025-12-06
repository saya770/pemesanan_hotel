<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\PricingService;

class Kamar extends Model
{
    protected $table = 'kamars';
    protected $fillable = ['nomor_kamar', 'tipe_kamar', 'harga_per_malam', 'fasilitas', 'image_path', 'status'];
    
    protected function casts(): array
    {
        return [
            'fasilitas' => 'array',
        ];
    }

    /**
     * Hitung harga total berdasarkan tipe kamar dan fasilitas
     */
    public function getHargaTotalAttribute()
    {
        return PricingService::calculatePrice($this->tipe_kamar, $this->fasilitas ?? []);
    }

    /**
     * Get harga dasar
     */
    public function getHargaBasarAttribute()
    {
        return PricingService::getBasePrice($this->tipe_kamar);
    }

    /**
     * Get harga fasilitas
     */
    public function getHargaFasilitasAttribute()
    {
        return PricingService::getFacilitiesPrice($this->fasilitas ?? []);
    }

    /**
     * Format harga total
     */
    public function getHargaTotalFormattedAttribute()
    {
        return PricingService::formatPrice($this->harga_total);
    }
}


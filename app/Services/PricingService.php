<?php

namespace App\Services;

class PricingService
{
    // Harga dasar per tipe kamar
    const BASE_PRICES = [
        'Single' => 200000,
        'Double' => 250000,
        'Suite' => 300000,
    ];

    // Harga per fasilitas
    const FACILITY_PRICES = [
        'AC' => 10000,
        'TV' => 10000,
        'Mesin Kopi' => 30000,
        'PS 5' => 50000,
    ];

    /**
     * Hitung harga total berdasarkan tipe kamar dan fasilitas
     */
    public static function calculatePrice($tipeKamar, $fasilitas = [])
    {
        $basePrice = self::BASE_PRICES[$tipeKamar] ?? 0;
        
        if (empty($fasilitas)) {
            return $basePrice;
        }

        $facilityPrice = 0;
        foreach ($fasilitas as $facility) {
            $facilityPrice += self::FACILITY_PRICES[$facility] ?? 0;
        }

        return $basePrice + $facilityPrice;
    }

    /**
     * Get harga dasar per tipe kamar
     */
    public static function getBasePrice($tipeKamar)
    {
        return self::BASE_PRICES[$tipeKamar] ?? 0;
    }

    /**
     * Get harga total untuk fasilitas
     */
    public static function getFacilitiesPrice($fasilitas = [])
    {
        if (empty($fasilitas)) {
            return 0;
        }

        $total = 0;
        foreach ($fasilitas as $facility) {
            $total += self::FACILITY_PRICES[$facility] ?? 0;
        }

        return $total;
    }

    /**
     * Get semua fasilitas dengan harganya
     */
    public static function getAllFacilities()
    {
        return self::FACILITY_PRICES;
    }

    /**
     * Get semua tipe kamar dengan harganya
     */
    public static function getAllRoomTypes()
    {
        return self::BASE_PRICES;
    }

    /**
     * Format harga dalam rupiah
     */
    public static function formatPrice($price)
    {
        return 'Rp. ' . number_format($price, 0, ',', '.');
    }
}

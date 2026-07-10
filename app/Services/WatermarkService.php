<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class WatermarkService
{
    /**
     * Tambahkan watermark ke foto absensi
     * 
     * @param string $imagePath - Path foto asli
     * @param array $data - Data untuk watermark
     * @return string - Path foto dengan watermark
     */
    public static function addWatermark(string $imagePath, array $data): string
    {
        try {
            // Load image
            $image = Image::make(storage_path('app/public/' . $imagePath));
            
            // Resize untuk optimasi (max width 1200px)
            if ($image->width() > 1200) {
                $image->resize(1200, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
            }
            
            // Add watermark info
            $watermarkText = self::generateWatermarkText($data);
            
            // Create watermark layer
            $watermark = Image::canvas($image->width(), $image->height())
                ->fill('rgba(0, 0, 0, 0.7)');
            
            // Add text watermark
            $watermark->text($watermarkText, 20, $image->height() - 80, function ($font) {
                // Cek apakah font file ada
                $fontPath = public_path('fonts/arial.ttf');
                if (file_exists($fontPath)) {
                    $font->file($fontPath);
                }
                $font->size(16);
                $font->color('#ffffff');
                $font->align('left');
                $font->valign('bottom');
            });
            
            // Add timestamp overlay di pojok kanan atas
            $timestamp = now()->format('d M Y H:i:s');
            $image->text($timestamp, $image->width() - 20, 30, function ($font) {
                // Cek apakah font file ada
                $fontPath = public_path('fonts/arial.ttf');
                if (file_exists($fontPath)) {
                    $font->file($fontPath);
                }
                $font->size(14);
                $font->color('#ffff00');
                $font->align('right');
                $font->valign('top');
            });
            
            // Merge watermark
            $image->insert($watermark, 'bottom-left', 0, 0);
            
            // Add border
            $image->border(2, '000000');
            
            // Save with watermark
            $watermarkedPath = self::getWatermarkedPath($imagePath);
            $image->save(storage_path('app/public/' . $watermarkedPath), 90);
            
            return $watermarkedPath;
            
        } catch (\Exception $e) {
            \Log::error('Watermark failed: ' . $e->getMessage());
            return $imagePath; // Return original if watermark fails
        }
    }
    
    /**
     * Generate watermark text
     */
    private static function generateWatermarkText(array $data): string
    {
        $lines = [];
        
        // Nama karyawan
        if (!empty($data['nama_karyawan'])) {
            $lines[] = "Nama: " . $data['nama_karyawan'];
        }
        
        // NIP
        if (!empty($data['nip'])) {
            $lines[] = "NIP: " . $data['nip'];
        }
        
        // Tipe absensi
        $lines[] = "Tipe: " . ($data['tipe'] ?? 'Check-In');
        
        // Timestamp
        $lines[] = "Waktu: " . now()->format('d M Y H:i:s');
        
        // Koordinat
        if (!empty($data['lat']) && !empty($data['lng'])) {
            $lines[] = "Koordinat: " . $data['lat'] . ", " . $data['lng'];
        }
        
        // Alamat (dari reverse geocoding)
        if (!empty($data['alamat'])) {
            $lines[] = "Lokasi: " . substr($data['alamat'], 0, 50) . (strlen($data['alamat']) > 50 ? '...' : '');
        }
        
        // Device info
        if (!empty($data['device_info'])) {
            $lines[] = "Device: " . substr($data['device_info'], 0, 30) . (strlen($data['device_info']) > 30 ? '...' : '');
        }
        
        // IP Address
        if (!empty($data['ip_address'])) {
            $lines[] = "IP: " . $data['ip_address'];
        }
        
        return implode("\n", $lines);
    }
    
    /**
     * Get watermarked file path
     */
    private static function getWatermarkedPath(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_watermarked.' . $pathInfo['extension'];
    }
    
    /**
     * Get address from coordinates menggunakan Nominatim (OpenStreetMap)
     */
    public static function getAddressFromCoordinates(float $lat, float $lng): ?string
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->get("https://nominatim.openstreetmap.org/reverse", [
                'query' => [
                    'format' => 'json',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 18,
                    'addressdetails' => 1
                ],
                'headers' => [
                    'User-Agent' => 'APK-HRD-System/1.0'
                ]
            ]);
            
            $data = json_decode($response->getBody(), true);
            
            if (isset($data['display_name'])) {
                return $data['display_name'];
            }
            
            return null;
            
        } catch (\Exception $e) {
            \Log::error('Geocoding failed: ' . $e->getMessage());
            return null;
        }
    }
}

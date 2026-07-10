<?php

namespace App\Services;

class SimpleWatermarkService
{
    /**
     * Tambahkan watermark sederhana menggunakan GD native PHP
     * 
     * @param string $imagePath - Path foto asli
     * @param array $data - Data untuk watermark
     * @return string - Path foto dengan watermark
     */
    public static function addWatermark(string $imagePath, array $data): string
    {
        try {
            $fullPath = storage_path('app/public/' . $imagePath);
            
            // Cek apakah file ada
            if (!file_exists($fullPath)) {
                return $imagePath;
            }
            
            // Get image info
            $imageInfo = getimagesize($fullPath);
            if (!$imageInfo) {
                return $imagePath;
            }
            
            $width = $imageInfo[0];
            $height = $imageInfo[1];
            $mimeType = $imageInfo['mime'];
            
            // Create image resource based on mime type
            switch ($mimeType) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($fullPath);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($fullPath);
                    break;
                case 'image/gif':
                    $image = imagecreatefromgif($fullPath);
                    break;
                default:
                    return $imagePath;
            }
            
            if (!$image) {
                return $imagePath;
            }
            
            // Resize if too large
            if ($width > 1200) {
                $newWidth = 1200;
                $newHeight = intval($height * ($newWidth / $width));
                $resized = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $resized;
                $width = $newWidth;
                $height = $newHeight;
            }
            
            // Add watermark text
            $watermarkText = self::generateWatermarkText($data);
            
            // Create semi-transparent black overlay
            $overlayHeight = 120;
            $overlay = imagecreatetruecolor($width, $overlayHeight);
            $black = imagecolorallocate($overlay, 0, 0, 0);
            imagefill($overlay, 0, 0, $black);
            imagecolortransparent($overlay, $black);
            
            // Make overlay semi-transparent
            for ($y = 0; $y < $overlayHeight; $y++) {
                for ($x = 0; $x < $width; $x++) {
                    $alpha = 70; // 70% opacity
                    imagesetpixel($overlay, $x, $y, imagecolorallocatealpha($overlay, 0, 0, 0, $alpha));
                }
            }
            
            // Merge overlay at bottom
            imagecopy($image, $overlay, 0, $height - $overlayHeight, 0, 0, $width, $overlayHeight);
            imagedestroy($overlay);
            
            // Add text
            $white = imagecolorallocate($image, 255, 255, 255);
            $yellow = imagecolorallocate($image, 255, 255, 0);
            
            // Add watermark lines
            $lines = explode("\n", $watermarkText);
            $fontSize = 4; // Built-in font size
            $lineHeight = 15;
            $startY = $height - count($lines) * $lineHeight - 10;
            
            foreach ($lines as $index => $line) {
                imagestring($image, $fontSize, 10, $startY + ($index * $lineHeight), $line, $white);
            }
            
            // Add timestamp at top right
            $timestamp = now()->format('d M Y H:i:s');
            imagestring($image, 2, $width - strlen($timestamp) * 6 - 10, 5, $timestamp, $yellow);
            
            // Add border
            $borderColor = imagecolorallocate($image, 0, 0, 0);
            imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);
            
            // Save watermarked image
            $watermarkedPath = self::getWatermarkedPath($imagePath);
            $fullWatermarkedPath = storage_path('app/public/' . $watermarkedPath);
            
            // Create directory if not exists
            $dir = dirname($fullWatermarkedPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            
            // Save based on original format
            switch ($mimeType) {
                case 'image/jpeg':
                    imagejpeg($image, $fullWatermarkedPath, 90);
                    break;
                case 'image/png':
                    imagepng($image, $fullWatermarkedPath, 9);
                    break;
                case 'image/gif':
                    imagegif($image, $fullWatermarkedPath);
                    break;
                default:
                    imagejpeg($image, $fullWatermarkedPath, 90);
            }
            
            imagedestroy($image);
            
            return $watermarkedPath;
            
        } catch (\Exception $e) {
            \Log::error('Simple watermark failed: ' . $e->getMessage());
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
            $lines[] = "Koordinat: " . substr($data['lat'], 0, 9) . ", " . substr($data['lng'], 0, 9);
        }
        
        // Alamat
        if (!empty($data['alamat'])) {
            $lines[] = "Lokasi: " . substr($data['alamat'], 0, 40) . (strlen($data['alamat']) > 40 ? '...' : '');
        }
        
        // Device info
        if (!empty($data['device_info'])) {
            $lines[] = "Device: " . substr($data['device_info'], 0, 25) . (strlen($data['device_info']) > 25 ? '...' : '');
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
            $context = stream_context_create([
                'http' => [
                    'header' => "User-Agent: APK-HRD-System/1.0\r\n"
                ]
            ]);
            
            $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lng}&zoom=18&addressdetails=1";
            $response = file_get_contents($url, false, $context);
            
            if ($response) {
                $data = json_decode($response, true);
                if (isset($data['display_name'])) {
                    return $data['display_name'];
                }
            }
            
            return null;
            
        } catch (\Exception $e) {
            \Log::error('Geocoding failed: ' . $e->getMessage());
            return null;
        }
    }
}

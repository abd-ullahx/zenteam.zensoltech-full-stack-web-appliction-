<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeoFence extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'radius',
        'address',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function attendanceRecords()
    {
        return $this->hasMany(Attendance::class);
    }

    // Accessors
    public function getIsActiveBadgeAttribute()
    {
        return $this->is_active ? 
            '<span class="badge bg-success">Active</span>' : 
            '<span class="badge bg-secondary">Inactive</span>';
    }

    public function getCoordinatesAttribute()
    {
        return $this->latitude . ', ' . $this->longitude;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    // Methods
    public function isPointWithinRadius($latitude, $longitude)
    {
        $distance = $this->calculateDistance($latitude, $longitude);
        return $distance <= $this->radius;
    }

    public function calculateDistance($latitude, $longitude)
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($latitude);
        $lonTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Distance in meters
    }

    public function getDistanceFromPoint($latitude, $longitude)
    {
        return $this->calculateDistance($latitude, $longitude);
    }

    public function activate()
    {
        $this->update(['is_active' => true]);
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }

    public function getFormattedRadius()
    {
        if ($this->radius >= 1000) {
            return round($this->radius / 1000, 1) . ' km';
        }
        return $this->radius . ' meters';
    }

    public static function getActiveGeoFence()
    {
        return self::active()->first();
    }

    public static function validateLocation($latitude, $longitude)
    {
        $geoFence = self::getActiveGeoFence();
        
        if (!$geoFence) {
            return [
                'valid' => true,
                'message' => 'No geo-fence configured',
                'distance' => null,
                'geo_fence' => null,
            ];
        }

        $distance = $geoFence->getDistanceFromPoint($latitude, $longitude);
        $isValid = $geoFence->isPointWithinRadius($latitude, $longitude);

        return [
            'valid' => $isValid,
            'message' => $isValid ? 
                'Within office premises' : 
                'Outside office premises',
            'distance' => round($distance, 2),
            'geo_fence' => $geoFence,
        ];
    }
}

<?php

namespace App\Services;

use App\Models\GeoFence;

class GeoFenceService
{
    public function validateLocation($latitude, $longitude)
    {
        $geoFence = GeoFence::getActiveGeoFence();
        
        if (!$geoFence) {
            return [
                'valid' => true,
                'message' => 'No geo-fence configured',
                'distance' => null,
                'geo_fence' => null,
            ];
        }

        $distance = $this->calculateDistance($latitude, $longitude, $geoFence->latitude, $geoFence->longitude);
        $isValid = $distance <= $geoFence->radius;

        return [
            'valid' => $isValid,
            'message' => $isValid ? 
                'Within office premises' : 
                'Outside office premises',
            'distance' => round($distance, 2),
            'geo_fence' => $geoFence,
        ];
    }

    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Distance in meters
    }

    public function isWithinRadius($latitude, $longitude, $centerLatitude, $centerLongitude, $radius)
    {
        $distance = $this->calculateDistance($latitude, $longitude, $centerLatitude, $centerLongitude);
        return $distance <= $radius;
    }

    public function getActiveGeoFence()
    {
        return GeoFence::active()->first();
    }

    public function createGeoFence($name, $latitude, $longitude, $radius, $address = null)
    {
        return GeoFence::create([
            'name' => $name,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius' => $radius,
            'address' => $address,
            'is_active' => true,
        ]);
    }

    public function updateGeoFence($geoFenceId, $name, $latitude, $longitude, $radius, $address = null)
    {
        $geoFence = GeoFence::findOrFail($geoFenceId);
        
        $geoFence->update([
            'name' => $name,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius' => $radius,
            'address' => $address,
        ]);

        return $geoFence;
    }

    public function deactivateGeoFence($geoFenceId)
    {
        $geoFence = GeoFence::findOrFail($geoFenceId);
        $geoFence->deactivate();
        return $geoFence;
    }

    public function getAllGeoFences()
    {
        return GeoFence::orderBy('created_at', 'desc')->get();
    }

    public function getLocationSummary($latitude, $longitude)
    {
        $geoFences = GeoFence::active()->get();
        $summary = [];

        foreach ($geoFences as $geoFence) {
            $distance = $this->calculateDistance($latitude, $longitude, $geoFence->latitude, $geoFence->longitude);
            $isWithin = $distance <= $geoFence->radius;

            $summary[] = [
                'geo_fence' => $geoFence,
                'distance' => round($distance, 2),
                'within_fence' => $isWithin,
                'formatted_distance' => $this->formatDistance($distance),
            ];
        }

        return $summary;
    }

    private function formatDistance($distanceInMeters)
    {
        if ($distanceInMeters >= 1000) {
            return round($distanceInMeters / 1000, 2) . ' km';
        }
        return round($distanceInMeters, 2) . ' m';
    }

    public function getGeoFenceBoundary($geoFenceId)
    {
        $geoFence = GeoFence::findOrFail($geoFenceId);
        
        // Calculate approximate boundary points for visualization
        $radius = $geoFence->radius;
        $lat = $geoFence->latitude;
        $lng = $geoFence->longitude;
        
        // Convert radius to degrees (approximate)
        $latDelta = $radius / 111320; // 1 degree latitude ≈ 111.32 km
        $lngDelta = $radius / (111320 * cos(deg2rad($lat))); // longitude varies by latitude
        
        return [
            'center' => ['lat' => $lat, 'lng' => $lng],
            'bounds' => [
                'north' => $lat + $latDelta,
                'south' => $lat - $latDelta,
                'east' => $lng + $lngDelta,
                'west' => $lng - $lngDelta,
            ],
            'radius' => $radius,
        ];
    }
}

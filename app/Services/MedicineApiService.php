<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MedicineApiService
{
    private const API_BASE_URL = 'http://recruitment.rsdeltasurya.com/api/v1';
    private const TOKEN_CACHE_KEY = 'medicine_api_token';
    private const TOKEN_EXPIRY_KEY = 'medicine_api_token_expiry';

    /**
     * Authenticate with the medicine API
     */
    public function authenticate(): bool
    {
        if ($this->isTokenValid()) {
            return true;
        }

        try {
            $response = Http::post(
                self::API_BASE_URL . '/auth',
                [
                    'email' => config('services.medicine_api.email'),
                    'password' => config('services.medicine_api.password'),
                ]
            );

            if ($response->successful() && isset($response['data']['access_token'])) {
                $token = $response['data']['access_token'];
                $expiresIn = $response['data']['expires_in'] ?? 3600;

                Cache::put(self::TOKEN_CACHE_KEY, $token, now()->addSeconds($expiresIn - 60));
                Cache::put(self::TOKEN_EXPIRY_KEY, now()->addSeconds($expiresIn - 60), $expiresIn);

                return true;
            }
        } catch (\Exception $e) {
            \Log::error('Medicine API Authentication failed: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Get the cached token
     */
    private function getToken(): ?string
    {
        if (!$this->isTokenValid()) {
            $this->authenticate();
        }

        return Cache::get(self::TOKEN_CACHE_KEY);
    }

    /**
     * Check if cached token is still valid
     */
    private function isTokenValid(): bool
    {
        return Cache::has(self::TOKEN_CACHE_KEY) &&
               Cache::has(self::TOKEN_EXPIRY_KEY) &&
               now()->isBefore(Cache::get(self::TOKEN_EXPIRY_KEY));
    }

    /**
     * Get all medicines
     */
    public function getMedicines(): array
    {
        try {
            $token = $this->getToken();
            if (!$token) {
                // Return dummy medicines for development if API fails
                return $this->getDummyMedicines();
            }

            $response = Http::withToken($token)
                ->get(self::API_BASE_URL . '/medicines');

            if ($response->successful()) {
                return $response->json('data', []);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to fetch medicines: ' . $e->getMessage());
        }

        // Return dummy medicines for development
        return $this->getDummyMedicines();
    }

    /**
     * Get dummy medicines for development
     */
    private function getDummyMedicines(): array
    {
        return [
            [
                'id' => '1',
                'name' => 'Paracetamol 500mg',
                'unit' => 'tablet',
                'description' => 'Analgesik dan antipiretik'
            ],
            [
                'id' => '2',
                'name' => 'Ibuprofen 400mg',
                'unit' => 'tablet',
                'description' => 'NSAID untuk peradangan'
            ],
            [
                'id' => '3',
                'name' => 'Amoxicillin 500mg',
                'unit' => 'kapsul',
                'description' => 'Antibiotik beta-laktam'
            ],
            [
                'id' => '4',
                'name' => 'Aspirin 325mg',
                'unit' => 'tablet',
                'description' => 'Antikoagulan dan antiinflamasi'
            ],
            [
                'id' => '5',
                'name' => 'Loratadine 10mg',
                'unit' => 'tablet',
                'description' => 'Antihistamin non-sedatif'
            ],
            [
                'id' => '6',
                'name' => 'Omeprazole 20mg',
                'unit' => 'kapsul',
                'description' => 'Proton pump inhibitor'
            ],
            [
                'id' => '7',
                'name' => 'Metformin 500mg',
                'unit' => 'tablet',
                'description' => 'Antidiabetes oral'
            ],
            [
                'id' => '8',
                'name' => 'Atorvastatin 20mg',
                'unit' => 'tablet',
                'description' => 'Statin untuk kolesterol'
            ],
            [
                'id' => '9',
                'name' => 'Lisinopril 10mg',
                'unit' => 'tablet',
                'description' => 'ACE inhibitor untuk hipertensi'
            ],
            [
                'id' => '10',
                'name' => 'Cetirizine 10mg',
                'unit' => 'tablet',
                'description' => 'Antihistamin untuk alergi'
            ],
        ];
    }

    /**
     * Get medicine prices by ID and examination date
     */
    public function getMedicinePrices(string $medicineId, \DateTime $examinedAt): ?array
    {
        try {
            $token = $this->getToken();
            if (!$token) {
                // Return dummy price for development if API fails
                return $this->getDummyPrice($medicineId);
            }

            $response = Http::withToken($token)
                ->get(self::API_BASE_URL . "/medicines/{$medicineId}/prices");

            if ($response->successful()) {
                $prices = $response->json('data', []);
                return $this->selectApplicablePrice($prices, $examinedAt);
            }
        } catch (\Exception $e) {
            \Log::error("Failed to fetch prices for medicine {$medicineId}: " . $e->getMessage());
        }

        // Return dummy price for development
        return $this->getDummyPrice($medicineId);
    }

    /**
     * Get dummy price for development
     */
    private function getDummyPrice(string $medicineId): array
    {
        $prices = [
            '1' => 5000,   // Paracetamol
            '2' => 8000,   // Ibuprofen
            '3' => 12000,  // Amoxicillin
            '4' => 6000,   // Aspirin
            '5' => 10000,  // Loratadine
            '6' => 15000,  // Omeprazole
            '7' => 7000,   // Metformin
            '8' => 25000,  // Atorvastatin
            '9' => 18000,  // Lisinopril
            '10' => 9000,  // Cetirizine
        ];

        return [
            'id' => $medicineId,
            'price' => $prices[$medicineId] ?? 10000,
            'unit_type' => 'pcs',
            'start_date' => now()->toDateString(),
            'end_date' => null,
        ];
    }

    /**
     * Select the applicable price based on examination date
     *
     * Choose price where:
     * examined_at BETWEEN start_date AND end_date (or end_date null)
     */
    private function selectApplicablePrice(array $prices, \DateTime $examinedAt): ?array
    {
        foreach ($prices as $price) {
            $startDate = \Carbon\Carbon::parse($price['start_date']);
            $endDate = isset($price['end_date']) && $price['end_date']
                ? \Carbon\Carbon::parse($price['end_date'])
                : null;

            $examinationDate = \Carbon\Carbon::instance($examinedAt);

            if ($examinationDate->isSameDay($startDate) || $examinationDate->isAfter($startDate)) {
                if ($endDate === null || $examinationDate->isSameDay($endDate) || $examinationDate->isBefore($endDate)) {
                    return $price;
                }
            }
        }

        return null;
    }

    /**
     * Invalidate cached token
     */
    public function invalidateToken(): void
    {
        Cache::forget(self::TOKEN_CACHE_KEY);
        Cache::forget(self::TOKEN_EXPIRY_KEY);
    }
}

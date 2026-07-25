<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApiLog;
use Carbon\Carbon;

class ApiLogSeeder extends Seeder
{
    public function run()
    {
        $endpoints = [
            '/api/countries',
            '/api/countries/risk-assessment',
            '/api/ports',
            '/api/ports/markers',
            '/api/exchange-rates',
            '/api/weather/current',
            '/api/disasters/recent',
            '/api/risk-scores'
        ];

        $methods = ['GET', 'POST', 'PUT', 'DELETE'];
        $statusCodes = [200, 201, 400, 401, 404, 500];

        $logs = [];

        // Generate API logs for the past week
        for ($i = 0; $i < 100; $i++) {
            $endpoint = $endpoints[array_rand($endpoints)];
            $method = $methods[array_rand($methods)];
            
            // Weight status codes to be more realistic (more 200s, fewer errors)
            if (rand(1, 100) <= 80) {
                $statusCode = rand(200, 299);
            } elseif (rand(1, 100) <= 15) {
                $statusCode = rand(400, 499);
            } else {
                $statusCode = rand(500, 599);
            }

            $responseTime = rand(50, 2000); // 50ms to 2s
            if ($statusCode >= 500) {
                $responseTime = rand(3000, 10000); // Slower for errors
            } elseif ($statusCode >= 400) {
                $responseTime = rand(100, 1000);
            }

            $logs[] = [
                'endpoint' => $endpoint,
                'method' => $method,
                'response_code' => $statusCode,
                'response_time' => $responseTime,
                'request_data' => json_encode($this->generateRequestData($endpoint, $method)),
                'response_data' => json_encode($this->generateResponseData($statusCode)),
                'created_at' => Carbon::now()->subMinutes(rand(1, 10080)), // Past week
                'updated_at' => Carbon::now()->subMinutes(rand(1, 10080)),
            ];
        }

        // Add recent logs for today
        for ($i = 0; $i < 30; $i++) {
            $endpoint = $endpoints[array_rand($endpoints)];
            $method = $methods[array_rand($methods)];
            $statusCode = 200; // Mostly successful for today
            if (rand(1, 100) <= 10) {
                $statusCode = rand(400, 499);
            }

            $logs[] = [
                'endpoint' => $endpoint,
                'method' => $method,
                'response_code' => $statusCode,
                'response_time' => rand(50, 500),
                'request_data' => json_encode($this->generateRequestData($endpoint, $method)),
                'response_data' => json_encode($this->generateResponseData($statusCode)),
                'created_at' => Carbon::today()->addMinutes(rand(0, 1440)),
                'updated_at' => Carbon::today()->addMinutes(rand(0, 1440)),
            ];
        }

        // Insert logs in chunks to avoid errors
        foreach (array_chunk($logs, 25) as $chunk) {
            ApiLog::insert($chunk);
        }
    }

    private function generateRequestData($endpoint, $method)
    {
        $data = [];
        
        if ($method === 'GET') {
            if (strpos($endpoint, 'countries') !== false) {
                $data = ['limit' => rand(10, 100), 'page' => rand(1, 5)];
            } elseif (strpos($endpoint, 'risk') !== false) {
                $data = ['country_id' => rand(1, 50)];
            }
        } elseif ($method === 'POST') {
            if (strpos($endpoint, 'risk') !== false) {
                $data = ['country_id' => rand(1, 50), 'assessment_type' => 'full'];
            }
        }

        return $data;
    }

    private function generateResponseData($statusCode)
    {
        $responses = [
            200 => ['status' => 'success', 'data' => ['count' => rand(1, 100)]],
            201 => ['status' => 'created', 'id' => rand(1, 1000)],
            400 => ['status' => 'error', 'message' => 'Bad request'],
            401 => ['status' => 'error', 'message' => 'Unauthorized'],
            404 => ['status' => 'error', 'message' => 'Resource not found'],
            500 => ['status' => 'error', 'message' => 'Internal server error']
        ];

        return $responses[$statusCode] ?? ['status' => 'unknown'];
    }
}

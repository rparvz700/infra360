<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HrdbService
{
    protected string $baseUrl = 'http://172.20.17.150:9000/api';

    /**
     * Get employees supervised by a given email
     *
     * @param string $supervisorEmail
     * @return array
     */

    public function getSupervisorEmailByEmployee(string $employeeEmail): ?string
    {
        //dd($supervisorEmail);
        $token = "de8a8e4f962dc19d2c6c48bed6606e4ab2f1ef365f950bf6e3f4846a5ef4dfdc";
        $response = Http::withToken($token)
            ->acceptJson()
            ->get("{$this->baseUrl}/employees", [
                'company' => 'SComm',
                'email' => $employeeEmail,
            ]);
        if (! $response->successful()) {
            // Optional: log error
            logger()->error('HRDB API failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return [];
        }
        $data = $response->json('data', []);
        dd($data);
        if (count($data) > 0) { 
            return $data[0]['employee']['supervisor_email'] ?? null;
        }   
        return null;
    }


    public function getEmployeesBySupervisorEmail(string $supervisorEmail): array
    {   
        //dd($supervisorEmail);
        $token = "de8a8e4f962dc19d2c6c48bed6606e4ab2f1ef365f950bf6e3f4846a5ef4dfdc";
        $response = Http::withToken($token)
            ->acceptJson()
            ->get("{$this->baseUrl}/employees", [
                'company' => 'SComm',
            ]);
        if (! $response->successful()) {
            // Optional: log error
            logger()->error('HRDB API failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return [];
        }
        
        return collect($response->json('data', []))
        ->filter(fn ($item) =>
            isset($item['employee']['supervisor_email']) &&
            strcasecmp(
                $item['employee']['supervisor_email'],
                $supervisorEmail
            ) === 0
        )
        ->map(fn ($item) => $item['employee']['email'] ?? null)
        ->filter()           // remove nulls
        ->unique()           // avoid duplicates
        ->values()
        ->all();
    }
}

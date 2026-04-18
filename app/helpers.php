<?php

if (!function_exists('activity_log')) {
    function activity_log(string $action, string $description = ''): void
    {
        try {
            \Illuminate\Support\Facades\DB::table('activity_logs')->insert([
                'user_id'     => \Illuminate\Support\Facades\Auth::id(),
                'action'      => $action,
                'description' => $description,
                'ip_address'  => request()->ip(),
                'user_agent'  => request()->userAgent(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        } catch (\Exception $e) {
            // Ne pas bloquer l'app si le log échoue
        }
    }
}
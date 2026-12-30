<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HealthController extends Controller
{
    public function __invoke(): Response
    {
        try {
            DB::connection()->getPdo();
            if (! Schema::hasTable('training_programs') || ! Schema::hasTable('migrations')) {
                throw new \RuntimeException('Migrations missing');
            }

            return response('ok', 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'no-store',
            ]);
        } catch (\Throwable) {
            return response('unavailable', 503, [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'no-store',
            ]);
        }
    }
}

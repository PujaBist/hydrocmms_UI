<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class APIAuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hardware_id' => 'required|string',
            'os' => 'required|string',
            'mac_address' => 'required|string',
            'cpu_id' => 'required|string',
            'motherboard_serial' => 'required|string',
        ]);
        // If validation fails, return a JSON response with the errors.
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $tenant = Tenant::where('hardware_id', $request->hardware_id)
            ->where('os', $request->os)
            ->where('mac_address', $request->mac_address)
            ->where('cpu_id', $request->cpu_id)
            ->where('motherboard_serial', $request->motherboard_serial)
            ->first();

        if (!$tenant) {
            throw ValidationException::withMessages([
                'hardware_id' => ['Invalid hardware ID.'],
            ]);
        }
        $expirationIntensity = 0;

        // Check if the subscription has expired.
        if ($tenant->subscription_ends && Carbon::parse($tenant->subscription_ends)->isPast()) {
            $expirationDate = Carbon::parse($tenant->subscription_ends);
            $now = Carbon::now();
            $weeksExpired = $expirationDate->diffInWeeks($now);

            $expirationIntensity = 1;
            if ($weeksExpired >= 2 && $weeksExpired < 4) {
                $expirationIntensity = 2;
            } elseif ($weeksExpired >= 4) {
                $expirationIntensity = 3;
                return response()->json([
                    'message' => 'Your subscription has expired for ' . round($weeksExpired) . ' weeks.',
                    'expiration_intensity' => $expirationIntensity,
                ], 402);
            }
        }

        $tenant->tokens()->delete();
        $token = $tenant->createToken('tenant-token')->plainTextToken;

        if($expirationIntensity > 0){
            return response()->json([
                'message' => 'Authentication successful. Your subscription has expired for ' . round($weeksExpired) . ' weeks.',
                'token' => $token,
                'expiration_intensity' => $expirationIntensity,
            ], 200);
        }
        return response()->json([
            'message' => 'Authentication successful.',
            'token' => $token,
        ]);
    }
}

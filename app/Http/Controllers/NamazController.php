<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NamazTiming;
use Carbon\Carbon;

class NamazController extends Controller
{
    public function index(Request $r)
    {
        $country = $r->query('country', 'NP'); // Default Nepal
        $countryList = json_decode(file_get_contents(resource_path('data/countries.json')), true);

        $timing = NamazTiming::where('country_code', $country)->first();

        // Get timezone from country list
        $timezone = collect($countryList)->firstWhere('code', $country)['timezone'] ?? 'Asia/Kathmandu';

        // Detect current prayer
        $now = Carbon::now($timezone)->format('H:i');
        $currentPrayer = null;
        $prayers = $timing ? $timing->timings_json : [];

        foreach ($prayers as $prayer => $time) {
            if ($now < $time) {
                $currentPrayer = $prayer;
                break;
            }
        }
        $currentPrayer = $currentPrayer ?? 'Isha'; // fallback

        return view('namaz.index', compact('timing', 'country', 'countryList', 'currentPrayer', 'timezone'));
    }

    public function apiTimings($countryCode)
    {
        $timing = NamazTiming::where('country_code', strtoupper($countryCode))->first();
        if (!$timing) return response()->json(['error' => 'not found'], 404);
        return response()->json($timing->timings_json);
    }
}

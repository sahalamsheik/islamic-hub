<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\IslamicContent;

class AIController extends Controller
{
    public function query(Request $r){
        $r->validate(['q'=>'required|string']);
        $q = strtolower($r->q);

        // Very simple "NLP": search IslamicContent titles and content for keywords
        $results = IslamicContent::where('title','like',"%{$q}%")
            ->orWhere('content','like',"%{$q}%")
            ->limit(5)->get();

        // If nothing found, return a helpful default message
        if($results->isEmpty()){
            return response()->json([
                'reply'=>"Sorry, I couldn't find an exact match. Try searching for 'dua for travel' or 'fajr time'.",
                'results'=>[]
            ]);
        }

        return response()->json([
            'reply'=>'Here are results I found.',
            'results'=>$results
        ]);
    }
}

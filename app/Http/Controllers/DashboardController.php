<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\IslamicContent;
use App\Models\NamazTiming;
use App\Models\Masjid;
use App\Models\Notice;
use App\Models\QA;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if(!$user) return redirect()->route('login');

        if($user->role === 'admin'){
            return view('dashboards.admin', [
                'pendingRequests' => \DB::table('registration_requests')->where('status','pending')->get()
            ]);
        }
        if($user->role === 'imam'){
            return view('dashboards.imam');
        }
        return view('dashboards.user');
    }
}

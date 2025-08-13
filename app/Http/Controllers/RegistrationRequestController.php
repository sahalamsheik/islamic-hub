<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Masjid;
use Illuminate\Support\Facades\Auth;

class RegistrationRequestController extends Controller
{
    public function create(){ return view('auth.request_role'); }

    public function store(Request $r){
        $r->validate([
            'requested_role'=>'required|in:imam,admin',
            'evidence'=>'required|file|mimes:jpg,jpeg,png,pdf'
        ]);
        $user = Auth::user();
        $path = $r->file('evidence')->store('evidence','public');
        \DB::table('registration_requests')->insert([
            'user_id'=>$user->id,
            'requested_role'=>$r->requested_role,
            'message'=>$r->message,
            'evidence_path'=>$path,
            'status'=>'pending',
            'created_at'=>now(),'updated_at'=>now()
        ]);
        return back()->with('success','Request submitted, awaiting admin approval.');
    }

    // Admin actions
    public function review($id){
        $req = \DB::table('registration_requests')->where('id',$id)->first();
        return view('admin.review_request', compact('req'));
    }

    public function respond(Request $r, $id){
        $r->validate(['status'=>'required|in:approved,denied','admin_message'=>'nullable']);
        $req = \DB::table('registration_requests')->where('id',$id)->first();
        if(!$req) abort(404);
        \DB::table('registration_requests')->where('id',$id)->update([
            'status'=>$r->status,'admin_message'=>$r->admin_message,'updated_at'=>now()
        ]);
        if($r->status === 'approved'){
            \DB::table('users')->where('id',$req->user_id)->update([
                'role'=>$req->requested_role,
                'approved'=>1
            ]);
        } else {
            \DB::table('users')->where('id',$req->user_id)->update(['approved'=>0]);
        }
        return back()->with('success','Request updated.');
    }
}

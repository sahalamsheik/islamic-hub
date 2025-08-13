<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\QA;
use Illuminate\Support\Facades\Auth;

class QAController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if($user->role === 'imam'){
            $qas = QA::where('status','open')->orWhere('asked_by',$user->id)->paginate(20);
        } else {
            $qas = QA::where('asked_by',$user->id)->paginate(20);
        }
        return view('qas.index', compact('qas'));
    }

    public function create(){ return view('qas.create'); }

    public function store(Request $r){
        $r->validate(['question'=>'required']);
        QA::create(['asked_by'=>Auth::id(),'question'=>$r->question]);
        return redirect()->route('qas.index')->with('success','Question submitted.');
    }

    public function show(QA $qa){
        return view('qas.show', compact('qa'));
    }

    public function answer(Request $r, QA $qa){
        $this->authorizeActionForImam();
        $r->validate(['answer'=>'required']);
        $qa->update([
            'answer' => $r->answer,
            'answered_by' => Auth::id(),
            'status' => 'answered'
        ]);
        return back()->with('success','Answered.');
    }

    protected function authorizeActionForImam(){
        if(!in_array(auth()->user()->role,['imam','admin'])){
            abort(403);
        }
    }
}

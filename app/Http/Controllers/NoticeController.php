<?php
namespace App\Http\Controllers;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{
    public function index(Request $r)
    {
        $country = $r->query('country');
        $query = Notice::orderBy('created_at','desc');
        if($country) $query->where('country',$country);
        $notices = $query->paginate(20);
        return view('notices.index', compact('notices'));
    }

    public function create(){ return view('notices.create'); }

    public function store(Request $r){
        $r->validate(['title'=>'required','body'=>'required']);
        $data = $r->only(['title','body','country']);
        $data['posted_by'] = Auth::id();
        Notice::create($data);
        return redirect()->route('notices.index')->with('success','Notice posted.');
    }

    public function edit(Notice $notice){ return view('notices.edit', compact('notice')); }

    public function update(Request $r, Notice $notice){
        $notice->update($r->only(['title','body','country']));
        return back()->with('success','Updated.');
    }

    public function destroy(Notice $notice){ $notice->delete(); return back()->with('success','Deleted.'); }
}

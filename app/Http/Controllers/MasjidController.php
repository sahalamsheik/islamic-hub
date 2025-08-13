<?php
namespace App\Http\Controllers;
use App\Models\Masjid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasjidController extends Controller
{
    public function index(Request $request)
    {
        $country = $request->query('country');
        // For simplicity: return all; you can filter by country later
        $masjids = Masjid::paginate(20);
        return view('masjids.index', compact('masjids'));
    }

    public function create()
    {
        return view('masjids.create');
    }

    public function store(Request $r)
    {
        $r->validate([
            'name'=>'required',
            'latitude'=>'nullable|numeric',
            'longitude'=>'nullable|numeric'
        ]);
        $data = $r->only(['name','address','contact_number','committee_info','latitude','longitude']);
        $data['added_by'] = Auth::id();
        Masjid::create($data);
        return redirect()->route('masjids.index')->with('success','Masjid added.');
    }

    public function edit(Masjid $masjid){
        return view('masjids.edit', compact('masjid'));
    }

    public function update(Request $r, Masjid $masjid)
    {
        $masjid->update($r->only(['name','address','contact_number','committee_info','latitude','longitude']));
        return back()->with('success','Updated.');
    }

    public function destroy(Masjid $masjid){
        $masjid->delete();
        return back()->with('success','Deleted.');
    }
}

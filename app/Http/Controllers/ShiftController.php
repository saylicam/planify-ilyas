<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Site;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function create()
    {
        $sites = Site::orderBy('name')->get();
        return view('shifts.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'site_id'   => ['required','exists:sites,id'],
            'role'      => ['required','string','max:255'],
            'starts_at' => ['required','date'],
            'ends_at'   => ['required','date','after:starts_at'],
            'capacity'  => ['nullable','integer','min:1'],
        ]);

        $data['status'] = 'published'; // ⬅️ Auto publish

        Shift::create($data);

        return redirect()->route('planning')->with('success', 'Shift créé et publié !');
    }

    public function edit(Shift $shift)
    {
        $sites = Site::orderBy('name')->get();
        return view('shifts.edit', compact('shift','sites'));
    }

    public function update(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'site_id'   => ['required','exists:sites,id'],
            'role'      => ['required','string','max:255'],
            'starts_at' => ['required','date'],
            'ends_at'   => ['required','date','after:starts_at'],
            'capacity'  => ['nullable','integer','min:1'],
            'status'    => ['required','in:draft,published'],
        ]);

        $shift->update($data);

        return redirect()->route('planning')->with('success', 'Shift mis à jour.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return back()->with('success', 'Shift supprimé.');
    }
}

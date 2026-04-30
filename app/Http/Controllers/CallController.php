<?php

namespace App\Http\Controllers;

use App\Models\Calls;
use App\Models\Sector;
use App\Models\Status;
use DateTime;
use Illuminate\Http\Request;
use Psy\CommandArgumentCompletionAware;

class CallController extends Controller
{

    public function newCall(){

        $sectors = Sector::all();

        return view('open-call', compact('sectors'));
    }

    public function viewCall($id){

        $call = Calls::with('sector', 'user')->findOrFail($id);

        $sectors = Sector::all();
        $status = Status::cases();

        return view('view-call', compact('call', 'sectors', 'status'));
    }

    public function index(Request $request){
        $user = $request->user();

        $calls = $user->hasRole('admin') || $user->hasRole('god')
            ? Calls::paginate(10)
            : Calls::where('user_id', $user->id)->paginate(10);

        return view('view-calls', compact('calls'));
    }

    public function create(Request $request){
        $sector = $request->input('sector');
        $description = $request->input('description');

        $user = $request->user();

        $sector = Sector::where('id', $sector)->first();

        if(!$sector) {
            return redirect("/");
        }

        $call = Calls::create([
            'sector_id' => $sector->id,
            'user_id' => $user->id,
            'status' => Status::OPEN->value,
            'description' => $description,
        ]);

        $call->save();

        // validação extra de segurança
        if (!$call || !$call->id) {
            abort(500, 'Erro ao salvar o chamado.');
        }

        return view('dashboard');
    }

    public function update($id, Request $request){
        $call = Calls::findOrFail($id);

        $description = $request->input('description');
        $status = $request->input('status');
        $statusEnum = Status::tryFrom($status) ?? Status::ANALYZING;

        $call->update([
            'status' => $statusEnum,
            'description' => $description
        ]);

        return view('dashboard');
    }

    public function delete($id){

        $call = Calls::findOrFail($id);
        $call->delete();

        return redirect()->route('view-calls');
    }
}

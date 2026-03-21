<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Request as RequestModel;

class RequestController extends Controller
{
    public function index()
{
    $requests = RequestModel::with('user')->latest()->get();

    return view('requests.index', compact('requests'));
    // if(auth()->user()->role == 'admin')
    //     {
    //         $requests = RequestModel::all();
    //     }else{
    //         $requests = RequestModel::where('user_id', auth()->id())->get();
    //     }
}

    public function store(Request $request){
        RequestModel::create([
            'user_id' => Auth::id(),
            'description' => $request->description,
        ]);
        return redirect()
         ->route('requests.index')
         ->with('successs', 'requete ajoutee avec success');
    }
    //  public function update(Request $request, $id)
    // {
    //     $request = Request::find($id);
    //     if (!$request) {
    //         return response()->json(['message' => 'requete introuvable'],404);
    //     }
    //     $request->update($request->only(['name', 'description']));
    //     return back();
    // }
    
}

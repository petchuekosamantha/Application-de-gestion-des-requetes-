<?php

namespace App\Http\Controllers;

use App\Services\ApplicationService;
use Illuminate\Http\Request;
use Illuminate\contracts\View\View;

class ApplicationController extends Controller
{
    protected ApplicationService $applicationService;
    public function __construct(ApplicationService $applicationService )
    {
        $this->applicationService = $applicationService;
    }
    public function index(): View
    {
        $applications = $this->applicationService->getAll();
        return view('applications.index', compact('applications'));
    }
    public function create()
    {
        return view('application.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $this->applicationService->store(
            $request->only('name', 'description')
        );
         return redirect()
         ->route('application.index')
         ->with('success', 'Applicatrion cree avec sucess');
    }
    public  function edit($id)
    {
        $application = $this->applicationService->find($id);
        return view('application.edit', compact('application'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);
        $this->applicationService->update(
            $id,
            $request->only('name', 'description')
        );
         return redirect()
         ->route('application.index')
         ->with('success', 'Applicatrion modifiee sucess');
    }
    public function destroy($id)
    {
        $this->applicationService->delete($id);
        return redirect()
         ->route('apllication.index')
         ->with('success', 'Application supprimee avec successs');
    }
}

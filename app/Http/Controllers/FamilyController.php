<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyRequest;
use App\Models\FamilyHead;
use App\Services\FamilyService;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    protected $familyService;


    public function index()
    {
        if (request()->ajax()) {

            $families = \App\Models\FamilyHead::withCount('members')
                ->with('hobbies')
                ->latest()
                ->get();

            return response()->json([
                'status' => true,
                'data' => $families
            ]);
        }

        return view('family_list');
    }

    // public function show($id)
    // {
    //     $familyHead = \App\Models\FamilyHead::with('members', 'hobbies')->findOrFail($id);
    //     return view('family_details', compact('familyHead'));
    // }


    public function __construct(FamilyService $familyService)
    {
        $this->familyService = $familyService;
    }

    public function store(StoreFamilyRequest $request)
    {
        $family = $this->familyService->store($request);

        return response()->json([
            'status' => true,
            'message' => 'Family saved successfully'
        ]);
    }

    public function show($id)
    {
        $family = FamilyHead::with('members', 'hobbies')->findOrFail($id);

        if (request()->wantsJson()) {
            return response()->json($family);
        }

        return view('family_details', compact('family'));
    }
}

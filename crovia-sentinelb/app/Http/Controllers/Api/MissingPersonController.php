<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMissingPersonRequest;
use App\Http\Resources\MissingPersonResource;
use App\Models\MissingPerson;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class MissingPersonController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return MissingPersonResource::collection(
            MissingPerson::with('reporter')->latest()->paginate(20)
        );
    }

    public function store(StoreMissingPersonRequest $request): MissingPersonResource
    {
        $missingPerson = MissingPerson::create([
            ...$request->validated(),
            'reporter_id' => $request->user()->id,
            'status' => $request->validated('status', 'missing'),
        ]);

        return MissingPersonResource::make($missingPerson->load('reporter'));
    }

    public function show(MissingPerson $missingPerson): MissingPersonResource
    {
        return MissingPersonResource::make($missingPerson->load('reporter'));
    }

    public function update(Request $request, MissingPerson $missingPerson): MissingPersonResource
    {
        $data = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:255'],
            'last_name' => ['sometimes', 'string', 'max:255'],
            'gender' => ['sometimes', Rule::in(['male', 'female'])],
            'age' => ['nullable', 'string', 'max:50'],
            'photo' => ['sometimes', 'string', 'max:2048'],
            'last_seen_location' => ['nullable', 'string', 'max:255'],
            'last_seen_latitude' => ['sometimes', 'numeric', 'between:-90,90'],
            'last_seen_longitude' => ['sometimes', 'numeric', 'between:-180,180'],
            'last_seen_at' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in(['missing', 'found', 'closed'])],
        ]);

        $missingPerson->update($data);

        return MissingPersonResource::make($missingPerson->refresh()->load('reporter'));
    }

    public function destroy(MissingPerson $missingPerson): Response
    {
        $missingPerson->delete();

        return response()->noContent();
    }
}

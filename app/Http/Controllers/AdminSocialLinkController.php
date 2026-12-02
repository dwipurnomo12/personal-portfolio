<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminSocialLinkController extends Controller
{
    public function index()
    {
        return view('admin.social-links.index', [
            'platforms' => config('social'),
        ]);
    }

    public function getData()
    {
        return response()->json([
            'data' => SocialLink::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $link = SocialLink::create($this->payload($request));

        return response()->json([
            'success' => true,
            'message' => 'Data successfully added!',
            'data'    => $link,
        ]);
    }

    public function edit(string $id)
    {
        return response()->json([
            'success' => true,
            'data'    => SocialLink::findOrFail($id),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $link = SocialLink::findOrFail($id);
        $validator = $this->validator($request);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $link->update($this->payload($request));

        return response()->json([
            'success' => true,
            'message' => 'Data updated successfully!',
            'data'    => $link,
        ]);
    }

    public function destroy(string $id)
    {
        $link = SocialLink::findOrFail($id);
        $link->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data deleted successfully',
            'data'    => $link,
        ]);
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'platform'   => ['required', Rule::in(array_keys(config('social')))],
            'url'        => $request->input('platform') === 'email'
                ? ['required', 'email', 'max:255']
                : ['required', 'url:http,https', 'max:255'],
            'label'      => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active'  => ['nullable', 'boolean'],
        ]);
    }

    private function payload(Request $request): array
    {
        return [
            'platform'   => $request->input('platform'),
            'url'        => trim($request->input('url')),
            'label'      => $request->input('label') ?: null,
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active'  => $request->boolean('is_active'),
        ];
    }
}

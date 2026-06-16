<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClinicSettingController extends Controller
{
    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $query = ClinicSetting::where('clinic_id', $clinicId);

        if ($request->filled('group')) {
            $query->where('group', $request->group);
        }

        if ($request->filled('is_public')) {
            $query->where('is_public', $request->boolean('is_public'));
        }

        $settings = $query->orderBy('group', 'asc')
            ->orderBy('key', 'asc')
            ->get();

        return response()->json($settings);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:255|unique:clinic_settings,key',
            'value' => 'nullable|string',
            'group' => 'nullable|string|max:255',
            'type' => 'nullable|in:string,integer,boolean,json,array',
            'label' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_public' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $setting = ClinicSetting::create(array_merge($validator->validated(), ['clinic_id' => auth()->user()->clinic_id]));

        return response()->json($setting, 201);
    }

    public function show(ClinicSetting $clinicSetting)
    {
        return response()->json($clinicSetting);
    }

    public function update(Request $request, ClinicSetting $clinicSetting)
    {
        $clinicId = auth()->user()->clinic_id;
        if ($clinicSetting->clinic_id !== $clinicId) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $validator = Validator::make($request->all(), [
            'key' => 'sometimes|string|max:255|unique:clinic_settings,key,' . $clinicSetting->id,
            'value' => 'nullable|string',
            'group' => 'nullable|string|max:255',
            'type' => 'nullable|in:string,integer,boolean,json,array',
            'label' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_public' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $clinicSetting->update($validator->validated());

        return response()->json($clinicSetting);
    }

    public function destroy(ClinicSetting $clinicSetting)
    {
        $clinicSetting->delete();
        return response()->json(['message' => 'Setting deleted successfully']);
    }

    public function publicSettings()
    {
        $clinicId = auth()->user()->clinic_id;
        $settings = ClinicSetting::where('clinic_id', $clinicId)->where('is_public', true)
            ->get()
            ->keyBy('key')
            ->map(function ($setting) {
                return $setting->value;
            });

        return response()->json($settings);
    }
}
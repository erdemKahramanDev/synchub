<?php

namespace App\Http\Controllers\Checklist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\ThemeTrait;
use App\Models\ThemeType;
use App\Models\Checklist;
use Carbon\Carbon;

class ChecklistController extends Controller
{
    use ThemeTrait;


    public function listChecklist()
    {
        $checkLists = Checklist::with('checkLists')->get();
        return view('Checklist.checklist-list', compact('checkLists'));
    }


    public function add()
    {
        $themeNames = ThemeType::all();
        return view('Checklist.checklist-add', compact('themeNames'));
    }

    public function getCheckList()
    {
        if (request()->ajax()) {
            $checkLists = Checklist::with('user:id,first_name,last_name,avatar,department') 
                ->select('id', 'theme', 'title', 'user_id', 'created_at', 'status') 
                ->get()
                ->map(function ($checklist) {
                    return [
                        'id' => $checklist->id,
                        'theme' => $checklist->theme,
                        'title' => $checklist->title,
                        'user_full_name' => $checklist->user->first_name . ' ' . $checklist->user->last_name,
                        'avatar' => $checklist->user->avatar,
                        'department' => $checklist->user->type_name,
                        'created_at' => $checklist->created_at->format('Y-m-d H:m:s'),
                        'status' => $checklist->status,
                        'user_id' => $checklist->user_id,
                    ];
                });

            return response()->json($checkLists);
        }

        return redirect()->route('checklist');
    }

    public function getCategories()
    {
        if (request()->ajax()) {
            $themeNames = ThemeType::all();
            return response()->json($themeNames);
        }


        return redirect()->route('add-checklist');
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\ThemeType
     */
    public function addTheme(Request $request)
    {

        if ($this->themeExists($request->input('theme'))) {
            return response()->json([
                'success' => false,
                'message' => 'Bu tema zaten mevcut!'
            ], 400);
        }


        $this->validator($request->all())->validate();


        $this->create($request->all());


        return response()->json([
            'success' => true,
            'message' => 'Tema başarıyla eklendi!'
        ], 201);
    }


    public function checklistAdd(Request $request)
    {
        $request->validate([
            'theme' => 'required|string|max:255',
            'title.*' => 'required|string|max:255',
        ]);

        $existingTasks = [];
        $user = Auth::user();
        foreach ($request->title as $task) {

            $exists = Checklist::where('theme', $request->theme)
                ->where('title', $task)
                ->exists();

            if (!$exists) {
                Checklist::create([
                    'theme' => $request->theme,
                    'title' => $task,
                    'user_id' => $user->id,
                ]);
            } else {

                $existingTasks[] = $task;
            }
        }

        if (count($existingTasks) > 0) {
            $message = 'Bazı görevler zaten mevcut: ' . implode(', ', $existingTasks);
            return response()->json(['success' => false, 'message' => $message]);
        }

        return response()->json(['success' => true, 'message' => 'Görevler başarıyla kaydedildi.']);
    }

    public function destroy($id)
    {
        $checklist = Checklist::find($id);
        
        if ($checklist) {
            $checklist->delete();
            if (request()->ajax()) {
            return response()->json(['success' => true]);
            }
        }
        return response()->json(['success' => false, 'message' => 'Checklist not found.'], 404);
    }

    
    public function deactivate($id)
    {
        $checklist = Checklist::find($id);
        if ($checklist) {
            $checklist->status = 0;
            $checklist->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Checklist not found.'], 404);
    }


    public function activateChecklist($id)
    {
        $checklist = Checklist::find($id);

        if ($checklist) {
            $checklist->status = 1;
            $checklist->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Kayıt bulunamadı.']);
    }
}

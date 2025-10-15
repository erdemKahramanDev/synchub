<?php

namespace App\Http\Controllers\CM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checklist;
use App\Models\ConverterData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Exception;
use Carbon\Carbon;
use Throwable;

class CMController extends Controller
{

    protected $databaseName;


    public function index()
    {
        return view('CM.cm-home');
    }

    public function cmDataCreate(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'old_db_name' => 'required|string',
            'new_db_name' => 'required|string',
            'site_extension' => 'required|string',
            'image_extension' => 'required|string',
            'reporter' => 'required|string',
            'reporterReportage' => 'required|string',
            'video' => 'required|string',
            'bik_category_id' => 'required|string',
            'archive_months' => 'required|integer',
        ]);

        $archiveDate = Carbon::now()->subMonths($validated['archive_months']);

        ConverterData::create([
            'theme' => 'CM',
            'old_db_name' => $validated['old_db_name'],
            'new_db_name' => $validated['new_db_name'],
            'url' => $validated['site_extension'],
            'image' => $validated['image_extension'],
            'reporter' => $validated['reporter'],
            'reporterReportage' => $validated['reporterReportage'],
            'video' => $validated['video'],
            'bik_category_id' => $validated['bik_category_id'],
            'archive' => $validated['archive_months'],
            'archive_datetime' => $archiveDate->format('Y-m-d H:i:s'),
            'created_at' => now('Europe/istanbul'),
            'updated_at' => now('Europe/istanbul'),
            'user_id' => $user->id,
        ]);


        return redirect()->route('cm-create')->with('success', 'Veri başarıyla kaydedildi.');
    }

    public function cmConverter()
    {
        return view('CM.cm-converter');
    }


    
}

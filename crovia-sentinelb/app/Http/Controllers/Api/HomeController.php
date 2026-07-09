<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Incident;
use App\Models\MissingPersonReport;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $hasIncidentsTable = Schema::hasTable('incidents');
        $hasMissingPersonsTable = Schema::hasTable('missing_person_reports');
        $hasAgenciesTable = Schema::hasTable('agencies');

        return view('citizen.home', [
            'incidents' => $hasIncidentsTable ? Incident::query()->latest()->take(6)->get() : new Collection(),
            'missingPersons' => $hasMissingPersonsTable ? MissingPersonReport::query()->latest()->take(6)->get() : new Collection(),
            'agencies' => $hasAgenciesTable ? Agency::query()->count('*') : 0,
            'incidentCount' => $hasIncidentsTable ? Incident::query()->count('*') : 0,
            'resolvedCount' => $hasIncidentsTable ? Incident::query()->where('status', 'resolved')->count('*') : 0,
        ]);
    }
}
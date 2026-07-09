<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Ambulance;
use App\Models\Hospital;
use App\Models\Incident;
use App\Models\MissingPersonReport;
use App\Models\RiskZone;
use App\Models\SosAlert;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class PublicDirectoryController extends Controller
{
    public function incidents()
    {
        return $this->render('incidents', 'Incidents publics', 'Les derniers incidents qualifies et suivis par la plateforme.', $this->incidentsData());
    }

    public function alerts()
    {
        return $this->render('alerts', 'Alertes SOS', 'Les alertes SOS citoyennes recues et transmises aux autorites concernees.', $this->alertsData());
    }

    public function agencies()
    {
        return $this->render('agencies', 'Agences partenaires', 'Les autorites et organisations de reponse connectees a Crovia Sentinel.', $this->agenciesData());
    }

    public function hospitals()
    {
        return $this->render('hospitals', 'Hopitaux et centres de soins', 'Les structures sanitaires disponibles pour les urgences medicales.', $this->hospitalsData());
    }

    public function ambulances()
    {
        return $this->render('ambulances', 'Ambulances', 'Les moyens mobiles de secours references dans la base.', $this->ambulancesData());
    }

    public function riskZones()
    {
        return $this->render('risk-zones', 'Zones a risque', 'Les zones surveillees pour mieux anticiper et informer les citoyens.', $this->riskZonesData());
    }

    public function missing()
    {
        return $this->render('missing', 'Personnes disparues', 'Les dossiers de recherche et informations utiles au public.', $this->missingData());
    }

    private function render(string $type, string $title, string $description, Collection $items)
    {
        return view('citizen.directory', [
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'items' => $items,
            'total' => $items->count(),
        ]);
    }

    private function incidentsData(): Collection
    {
        if (! Schema::hasTable('incidents')) {
            return collect();
        }

        $query = Incident::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('incidents', 'location_id')) {
            $query->with('location');
        }

        if (Schema::hasTable('incident_categories') && Schema::hasColumn('incidents', 'incident_category_id')) {
            $query->with('category');
        }

        return $query->latest()->take(30)->get();
    }

    private function alertsData(): Collection
    {
        if (! Schema::hasTable('sos_alerts')) {
            return collect();
        }

        $query = SosAlert::query();

        if (Schema::hasTable('agencies') && Schema::hasColumn('sos_alerts', 'agency_id')) {
            $query->with('agency');
        }

        return $query->latest()->take(30)->get();
    }

    private function agenciesData(): Collection
    {
        if (! Schema::hasTable('agencies')) {
            return collect();
        }

        $query = Agency::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('agencies', 'location_id')) {
            $query->with('location');
        }

        return $query->latest()->take(30)->get();
    }

    private function hospitalsData(): Collection
    {
        if (! Schema::hasTable('hospitals')) {
            return collect();
        }

        $query = Hospital::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('hospitals', 'location_id')) {
            $query->with('location');
        }

        return $query->latest()->take(30)->get();
    }

    private function ambulancesData(): Collection
    {
        if (! Schema::hasTable('ambulances')) {
            return collect();
        }

        $query = Ambulance::query();

        if (Schema::hasTable('agencies') && Schema::hasColumn('ambulances', 'agency_id')) {
            $query->with('agency');
        }

        return $query->latest()->take(30)->get();
    }

    private function riskZonesData(): Collection
    {
        if (! Schema::hasTable('risk_zones')) {
            return collect();
        }

        $query = RiskZone::query();

        if (Schema::hasTable('locations') && Schema::hasColumn('risk_zones', 'location_id')) {
            $query->with('location');
        }

        return $query->latest()->take(30)->get();
    }

    private function missingData(): Collection
    {
        if (! Schema::hasTable('missing_person_reports')) {
            return collect();
        }

        return MissingPersonReport::query()->latest()->take(30)->get();
    }
}

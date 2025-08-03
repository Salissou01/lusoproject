<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Place;

class ReservationController extends Controller
{
    public function index()
    {
        // Pas de données au chargement initial, elles seront récupérées via l'API
        return view('plan', ['reservationsData' => json_encode([])]);
    }

    public function getPlaces($zone, $table)
    {
      
        $formattedTable = str_pad($table, 2, '0', STR_PAD_LEFT);
        $key = strtolower($zone) . "-" . $formattedTable;
        $places = array_fill(0, 10, false);

       
        $reservations = Reservation::where('zone', $zone)
            ->where('table', $formattedTable)
            ->with(['places' => function($q) {
                $q->orderBy('place_number');
            }])
            ->get();

        foreach ($reservations as $reservation) {
            foreach ($reservation->places as $place) {
                $places[$place->place_number - 1] = "confirmed";
            }
        }

        return response()->json([
            'key' => $key,
            'places' => $places
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'zone'   => 'required|string',
            'table'  => 'required|string',
            'places' => 'required|array|min:1'
        ]);

        
        $formattedTable = str_pad($request->table, 2, '0', STR_PAD_LEFT);

        // Vérifier si certaines places sont déjà prises pour cette table et cette zone
        $exists = Place::whereHas('reservation', function($q) use ($request, $formattedTable) {
            $q->where('zone', $request->zone)
              ->where('table', $formattedTable);
        })->whereIn('place_number', $request->places)->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Certaines places sont déjà réservées.'
            ], 409);
        }

      
        $reservation = Reservation::firstOrCreate([
            'zone' => $request->zone,
            'table' => $formattedTable,
        ]);

        // Enregistrer les nouvelles places
        foreach ($request->places as $place) {
            Place::create([
                'reservation_id' => $reservation->id,
                'place_number'   => $place
            ]);
        }

        return response()->json([
            'success' => true,
            'reservation_id' => $reservation->id,
            'places' => $request->places
        ]);
    }
}

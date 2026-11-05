<?php

namespace App\Http\Controllers;

use App\Models\Countries;
use App\Models\States;
use App\Models\Cities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LocationMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* =========================================================================
     *  CITIES CRUD
     * ========================================================================= */

    public function createCity()
    {
        $countries = Countries::where('status', 1)->orderBy('name', 'asc')->get();
        return view('location.createCity', compact('countries'));
    }

    public function cities(Request $request)
    {
        $query = Cities::with(['state.country']);

        if ($request->filled('country_id')) {
            $countryId = $request->country_id;
            $query->whereHas('state', function ($q) use ($countryId) {
                $q->where('country_id', $countryId);
            });
        }

        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('state', function ($sq) use ($search) {
                      $sq->where('name', 'LIKE', "%{$search}%")
                         ->orWhereHas('country', function ($cq) use ($search) {
                             $cq->where('name', 'LIKE', "%{$search}%");
                         });
                  });
            });
        }

        if ($request->filled('status')) {
            if ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        } else {
            $query->where('status', 1);
        }

        $cities = $query->orderBy('id', 'desc')->paginate(25)->appends($request->all());

        $countries = Countries::where('status', 1)->orderBy('name', 'asc')->get();

        $states = [];
        if ($request->filled('country_id')) {
            $states = States::where('country_id', $request->country_id)->where('status', 1)->orderBy('name', 'asc')->get();
        }

        $totalCities    = Cities::where('status', 1)->count();
        $totalStates    = States::where('status', 1)->count();
        $totalCountries = Countries::where('status', 1)->count();

        return view('location.cities', compact('cities', 'countries', 'states', 'totalCities', 'totalStates', 'totalCountries'));
    }

    public function storeCity(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'state_id' => 'required|integer',
        ]);

        $name = trim($request->name);
        $stateId = $request->state_id;

        // Check duplicate
        $exists = Cities::where('state_id', $stateId)
            ->whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->first();

        if ($exists) {
            if ($exists->status == 0) {
                // Reactivate
                $exists->status = 1;
                $exists->save();
                if ($request->ajax()) {
                    return response()->json(['success' => true, 'message' => "City '{$name}' was inactive and has been reactivated!"]);
                }
                return redirect()->back()->with('success', "City '{$name}' was inactive and has been reactivated!");
            }
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => "City '{$name}' already exists in this state."], 422);
            }
            return redirect()->back()->with('error', "City '{$name}' already exists in this state.")->withInput();
        }

        $city = new Cities();
        $city->name = $name;
        $city->state_id = $stateId;
        $city->status = 1;
        $city->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "City '{$city->name}' added successfully!", 'city' => $city]);
        }

        $m = $request->filled('m') ? '?m=' . $request->m : '';
        return redirect(url('location/cities' . $m))->with('success', "City '{$city->name}' added successfully!");
    }

    public function editCity($id)
    {
        $city = Cities::with(['state.country'])->findOrFail($id);
        if (request()->ajax()) {
            return response()->json([
                'id'         => $city->id,
                'name'       => $city->name,
                'state_id'   => $city->state_id,
                'country_id' => $city->state ? $city->state->country_id : null,
                'status'     => $city->status
            ]);
        }
        $countries = Countries::where('status', 1)->orderBy('name', 'asc')->get();
        return view('location.editCity', compact('city', 'countries'));
    }

    public function updateCity(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'state_id' => 'required|integer',
        ]);

        $city = Cities::findOrFail($id);
        $city->name = trim($request->name);
        $city->state_id = $request->state_id;
        if ($request->has('status')) {
            $city->status = $request->status;
        }
        $city->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "City '{$city->name}' updated successfully!"]);
        }

        return redirect()->route('location.cities')->with('success', "City '{$city->name}' updated successfully!");
    }

    public function destroyCity($id)
    {
        $city = Cities::findOrFail($id);
        $city->status = $city->status == 1 ? 0 : 1;
        $city->save();

        $statusText = $city->status == 1 ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "City '{$city->name}' {$statusText} successfully!");
    }

    /* =========================================================================
     *  STATES CRUD
     * ========================================================================= */

    public function createState()
    {
        $countries = Countries::where('status', 1)->orderBy('name', 'asc')->get();
        return view('location.createState', compact('countries'));
    }

    public function states(Request $request)
    {
        $query = States::with('country')->withCount('cities');

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('country', function ($cq) use ($search) {
                      $cq->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            if ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        } else {
            $query->where('status', 1);
        }

        $states = $query->orderBy('name', 'asc')->paginate(25)->appends($request->all());
        $countries = Countries::where('status', 1)->orderBy('name', 'asc')->get();

        $totalCities    = Cities::where('status', 1)->count();
        $totalStates    = States::where('status', 1)->count();
        $totalCountries = Countries::where('status', 1)->count();

        return view('location.states', compact('states', 'countries', 'totalCities', 'totalStates', 'totalCountries'));
    }

    public function storeState(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'country_id' => 'required|integer',
        ]);

        $name = trim($request->name);
        $countryId = $request->country_id;

        $exists = States::where('country_id', $countryId)
            ->whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->first();

        if ($exists) {
            if ($exists->status == 0) {
                $exists->status = 1;
                $exists->save();
                if ($request->ajax()) {
                    return response()->json(['success' => true, 'message' => "State '{$name}' was inactive and has been reactivated!"]);
                }
                return redirect()->back()->with('success', "State '{$name}' was inactive and has been reactivated!");
            }
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => "State '{$name}' already exists in this country."], 422);
            }
            return redirect()->back()->with('error', "State '{$name}' already exists in this country.")->withInput();
        }

        $state = new States();
        $state->name = $name;
        $state->country_id = $countryId;
        $state->status = 1;
        $state->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "State '{$state->name}' added successfully!", 'state' => $state]);
        }

        $m = $request->filled('m') ? '?m=' . $request->m : '';
        return redirect(url('location/states' . $m))->with('success', "State '{$state->name}' added successfully!");
    }

    public function editState($id)
    {
        $state = States::with('country')->findOrFail($id);
        if (request()->ajax()) {
            return response()->json([
                'id'         => $state->id,
                'name'       => $state->name,
                'country_id' => $state->country_id,
                'status'     => $state->status
            ]);
        }
        $countries = Countries::where('status', 1)->orderBy('name', 'asc')->get();
        return view('location.editState', compact('state', 'countries'));
    }

    public function updateState(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'country_id' => 'required|integer',
        ]);

        $state = States::findOrFail($id);
        $state->name = trim($request->name);
        $state->country_id = $request->country_id;
        if ($request->has('status')) {
            $state->status = $request->status;
        }
        $state->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "State '{$state->name}' updated successfully!"]);
        }

        return redirect()->route('location.states')->with('success', "State '{$state->name}' updated successfully!");
    }

    public function destroyState($id)
    {
        $state = States::findOrFail($id);
        $state->status = $state->status == 1 ? 0 : 1;
        $state->save();

        $statusText = $state->status == 1 ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "State '{$state->name}' {$statusText} successfully!");
    }

    /* =========================================================================
     *  COUNTRIES CRUD
     * ========================================================================= */

    public function createCountry()
    {
        return view('location.createCountry');
    }

    public function countries(Request $request)
    {
        $query = Countries::withCount('states');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sortname', 'LIKE', "%{$search}%")
                  ->orWhere('phonecode', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status !== 'all') {
                $query->where('status', $request->status);
            }
        } else {
            $query->where('status', 1);
        }

        $countries = $query->orderBy('name', 'asc')->paginate(25)->appends($request->all());

        $totalCities    = Cities::where('status', 1)->count();
        $totalStates    = States::where('status', 1)->count();
        $totalCountries = Countries::where('status', 1)->count();

        return view('location.countries', compact('countries', 'totalCities', 'totalStates', 'totalCountries'));
    }

    public function storeCountry(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:150',
            'sortname'  => 'nullable|string|max:3',
            'phonecode' => 'nullable|numeric',
        ]);

        $name = trim($request->name);

        $exists = Countries::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();

        if ($exists) {
            if ($exists->status == 0) {
                $exists->status = 1;
                $exists->save();
                if ($request->ajax()) {
                    return response()->json(['success' => true, 'message' => "Country '{$name}' was inactive and has been reactivated!"]);
                }
                return redirect()->back()->with('success', "Country '{$name}' was inactive and has been reactivated!");
            }
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => "Country '{$name}' already exists."], 422);
            }
            return redirect()->back()->with('error', "Country '{$name}' already exists.")->withInput();
        }

        $country = new Countries();
        $country->name = $name;
        $country->sortname = strtoupper(trim($request->sortname ?? ''));
        $country->phonecode = $request->phonecode ?? 0;
        $country->status = 1;
        $country->save();

        $m = $request->filled('m') ? '?m=' . $request->m : '';
        return redirect(url('location/countries' . $m))->with('success', "Country '{$country->name}' added successfully!");
    }

    public function editCountry($id)
    {
        $country = Countries::findOrFail($id);
        if (request()->ajax()) {
            return response()->json([
                'id'        => $country->id,
                'name'      => $country->name,
                'sortname'  => $country->sortname,
                'phonecode' => $country->phonecode,
                'status'    => $country->status
            ]);
        }
        return view('location.editCountry', compact('country'));
    }

    public function updateCountry(Request $request, $id)
    {
        $request->validate([
            'name'      => 'required|string|max:150',
            'sortname'  => 'nullable|string|max:3',
            'phonecode' => 'nullable|numeric',
        ]);

        $country = Countries::findOrFail($id);
        $country->name = trim($request->name);
        $country->sortname = strtoupper(trim($request->sortname ?? ''));
        $country->phonecode = $request->phonecode ?? 0;
        if ($request->has('status')) {
            $country->status = $request->status;
        }
        $country->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => "Country '{$country->name}' updated successfully!"]);
        }

        return redirect()->route('location.countries')->with('success', "Country '{$country->name}' updated successfully!");
    }

    public function destroyCountry($id)
    {
        $country = Countries::findOrFail($id);
        $country->status = $country->status == 1 ? 0 : 1;
        $country->save();

        $statusText = $country->status == 1 ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Country '{$country->name}' {$statusText} successfully!");
    }

    /* =========================================================================
     *  AJAX LINKED HELPERS
     * ========================================================================= */

    public function ajaxGetStates(Request $request)
    {
        $countryId = $request->country_id;
        $states = States::where('country_id', $countryId)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($states);
    }

    public function ajaxGetCities(Request $request)
    {
        $stateId = $request->state_id;
        $cities = Cities::where('state_id', $stateId)
            ->where('status', 1)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($cities);
    }
}

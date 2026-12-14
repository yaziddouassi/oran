<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Encryption\DecryptException;

Route::middleware('web')->group(function () {
   
 Route::post('/oran17485RRY4R4RD9448RK48K4RFRFIRU/valideur/framework', function (Request $request) {

    

    if ($request->has('oranFormKey4R4RD9448RK48K4RFRFIRUddjeddnszusnideddjskeje')) {
       $key = $request->oranFormKey4R4RD9448RK48K4RFRFIRUddjeddnszusnideddjskeje;
       $formKey = decrypt($key);
       $sessionOran = Session::get('oranListPermissions');

        
       if (array_key_exists($formKey, $sessionOran)) {
            $temoin = 0 ;
            $userPermissions = auth()->user()->getAllPermissions()->pluck('name')->all();

                if (!empty(array_intersect($sessionOran[$formKey], $userPermissions))) {
                     $temoin = 1 ;
              }

                if (empty($sessionOran[$formKey])) {
                   $temoin = 0 ; 
               }

              if($temoin == 0) {
                 $parts = explode('-fonction-', $formKey);
                 $classe  = $parts[0];          
                 $fonction = $parts[1];     
                 return app($classe)->$fonction($request);

              }

        }

    }

})->middleware(['auth', 'throttle:30,1']);


Route::post('/oran17485RRY4R4RD9448RK48K4RFRFIRU/logout', function (Request $request) {
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth');



Route::post('/oran17485RRY4R4RD9448RK48K4RFRFIRU/valideur/select',
    function (Request $request) {
        
if (!$request->has('formKey')) {
    return response()->json([
        'contents' => [],
        'labels'   => [],
        'rempli'   => 'oui',
    ]);
}

if ($request->has('formKey')) {
    $key = $request->formKey;

    try {
        $formKey = decrypt($key);
    } catch (DecryptException $e) {
        return response()->json([
            'contents' => [],
            'labels'   => [],
            'rempli'   => 'oui',
        ]);
    }

    $sessionOran = Session::get('oranListPermissions');

    if (!array_key_exists($formKey, $sessionOran)) {
        return response()->json([
            'contents' => [],
            'labels'   => [],
            'rempli'   => 'oui',
        ]);
    }

    if (array_key_exists($formKey, $sessionOran)) {
        $temoin = 0;
        $userPermissions = auth()->user()->getAllPermissions()->pluck('name')->all();

        

        if (!empty(array_intersect($sessionOran[$formKey], $userPermissions))) {
            $temoin = 1 ;
        }

        if (empty($sessionOran[$formKey])) {
            $temoin = 0 ; 
          }


        if ($temoin == 0) {
            return response()->json([
                'contents' => [],
                'labels'   => [],
                'rempli'   => 'oui',
            ]);
        }
    }
}

        $model =  decrypt($request->model);

        $limit = (int) $request->limit;
        $offset = (int) $request->numberToskip;

        $colonneContent = $request->colonneContent;
        $colonneLabel   = $request->colonneLabel;

        $fillables = $request->fillables ?? [];
        $queryList = $request->queryList ?? [];
        $querySearch = $request->querySearch ?? '';

        $query = $model::query();

        /*
        |--------------------------------------------------------------------------
        | Recherche
        |--------------------------------------------------------------------------
        */

        if ($querySearch !== '') {
            $query->where(function ($q) use ($fillables, $querySearch) {

                foreach ($fillables as $fillable) {
                    $q->orWhere(
                        $fillable,
                        'LIKE',
                        '%' . $querySearch . '%'
                    );
                }

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filtres
        |--------------------------------------------------------------------------
        */

        foreach ($queryList as $field => $value) {
            $query->where($field, $value);
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination SQL
        |--------------------------------------------------------------------------
        */

        $records = $query
            ->offset($offset)
            ->limit($limit)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Résultats
        |--------------------------------------------------------------------------
        */

        $contents = $records
            ->pluck($colonneContent)
            ->values()
            ->toArray();

        $labels = $records
            ->pluck($colonneLabel)
            ->values()
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Indique s'il existe des résultats
        |--------------------------------------------------------------------------
        */

        $rempli = count($contents) > 0 ? 'oui' : 'non';

        return response()->json([
            'contents' => $contents,
            'labels'   => $labels,
            'rempli'   => $rempli,
        ]);
    }
)->middleware('auth');
 
 
});
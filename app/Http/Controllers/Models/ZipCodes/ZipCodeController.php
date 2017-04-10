<?php

namespace App\Http\Controllers\Models\ZipCodes;

use App\Http\Controllers\Controller;
use App\Models\Traits\Cacheable;
use App\Models\ZipCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ZipCodeController extends Controller  {
    use Cacheable;

    /**
     * Given an input zip code, returns the city and state
     *
     * @param Request $request
     * @param string $zipCodeValue
     *
     * @return JsonResponse
     */
    public function getZipCode(Request $request, $zipCodeValue){
        $this->validateArray([
            'zipCode' => $zipCodeValue
        ], [
            'zipCode' => 'string|between:1,20',
        ]);

        /** @var ZipCode $zipCode */
        $zipCode = self::getFromCacheOrSet($zipCodeValue, function() use ($request, $zipCodeValue){
            return ZipCode::where('postal_code',$zipCodeValue)->get();
        });

        // Throw a 404, but no error. Don't want unnecessary exceptions logged
        if(is_null($zipCode)){
            return $this->jsonResponse([
                'data' => null
            ], 404);
        }

        return $this->jsonResponse([
            'data' => $zipCode
        ]);
    }

}
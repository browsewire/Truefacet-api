<?php namespace App\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Exception\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Validator;

trait ValidatesRequestsJson {

    /**
     * Validate a Request and always return any validation errors as JSON. The ValidatesRequests trait would only
     * return JSON errors when the call was made via AJAX (called via ValidatesRequests::validate)
     *
     * @param Request $request
     * @param array $rules
     * @param array $messages
     * @param array $customAttributes
     *
     * @see ValidatesRequests
     */
    public function validateForJson(Request $request, array $rules, array $messages = [], array $customAttributes = [])
    {
        $validator = Validator::make($request->all(), $rules, $messages, $customAttributes);

        if ($validator->fails()) {
            $jsonResponse = new JsonResponse($this->formatValidatorMessages($validator->errors()->getMessages()), 422);
            throw new HttpResponseException($jsonResponse);
        }
    }

    protected function formatValidatorMessages($messages){
        return ['error' => $messages];
    }
}

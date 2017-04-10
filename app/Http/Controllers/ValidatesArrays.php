<?php namespace App\Http\Controllers;

use Illuminate\Http\Exception\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Validator;

trait ValidatesArrays {

    /**
     * Validates an array instead of a Request object. Will always return a JSON error message
     *
     * @param array $data
     * @param array $rules
     * @param array $messages
     * @param array $customAttributes
     *
     * @throws HttpResponseException Thrown with standard JSON error when validation fails
     */
    public function validateArray(array $data, array $rules, array $messages = [], array $customAttributes = []){
        $validator = Validator::make($data, $rules, $messages, $customAttributes);

        if ($validator->fails()) {
            $jsonResponse = new JsonResponse(['error' => $validator->errors()->getMessages()], 422);
            throw new HttpResponseException($jsonResponse);
        }
    }
}

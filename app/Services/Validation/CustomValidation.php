<?php namespace App\Services\Validation;

use Illuminate\Validation\Validator;

class CustomValidation extends Validator {

    /**
     * An array of integers, or an integer itself. Integer validation is using parent class's validator (ie, Laravel's
     * own integer validator, which is just using filter_var())
     *
     * @param $attribute
     * @param $value
     * @param $parameters
     * @return bool
     */
    public function validateArrayOfIntsOrInt($attribute, $value, $parameters)
    {
        $arrElementsAreInt = true;
        $isArray = is_array($value);

        if(!$isArray && !$this->validateInteger($attribute, $value)) {
            return false;
        }
        else if($isArray){
            foreach($value as $element){
                if(!$this->validateInteger($attribute, $element)){
                    $arrElementsAreInt = false;
                    break;
                }
            }
            return $arrElementsAreInt;
        }
        else{
            return true;
        }
    }

}
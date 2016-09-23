<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttributeOptionValue
 *
 * @property-read int value_id
 * @property int option_id
 * @property int store_id
 * @property string value
 */
class EavAttributeOptionValue extends Model
{
    protected $table = 'eav_attribute_option_value';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'option_id',
        'store_id',
        'value'
    ];

    protected $guarded = [];


    /**
     * @param $value
     * @return $this
     */
    public static function getByValueAndCategory($value, $categoryId){
        return self::where('value','=',$value)->get();
    }

    public function eavEntityType(){
        return $this->hasManyThrough('App\Models\EavAttributeOption', 'App\Models\EavAttribute');
    }
}
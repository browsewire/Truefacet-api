<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttribute
 *
 * @property int $entity_type_id
 * @property int $attribute_code
 * @property string $attribute_model
 * @property string $backend_model
 * @property string $backend_type
 * @property string $backend_table
 * @property string $frontend_model
 * @property string $frontend_input
 * @property string $frontend_label
 * @property string $frontend_class
 * @property string $source_model
 * @property int $is_required
 * @property int $is_user_defined
 * @property string $default_value
 * @property int $is_unique
 * @property string $note
 *
 * Dynamic Properties
 *
 * @property EavEntityType $entityType
 * @property Collection $options
 * @property Collection $optionValues
 */
class EavAttribute extends Model
{
    protected $table = 'eav_attribute';

    protected $primaryKey = 'attribute_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'attribute_code',
        'attribute_model',
        'backend_model',
        'backend_type',
        'backend_table',
        'frontend_model',
        'frontend_input',
        'frontend_label',
        'frontend_class',
        'source_model',
        'is_required',
        'is_user_defined',
        'default_value',
        'is_unique',
        'note'
    ];

    protected $guarded = [];

	public function entityType(){
        return $this->belongsTo('App\Models\EavEntityType', 'entity_type_id', 'entity_type_id');
    }

    public function options(){
        return $this->hasMany('App\Models\EavAttributeOption', 'attribute_id', 'attribute_id');
    }

    public function optionValues(){
        // Signature: (Final model, Intermediate model, intermediate key, final key, local key)
        return $this->hasManyThrough('App\Models\EavAttributeOptionValue', 'App\Models\EavAttributeOption',
            'attribute_id', 'option_id', 'attribute_id');
    }

    /**
     * Builds a mapping of attribute values to the corresponding ID. For example, given gender=MENS as URL params, this
     * will create an array that has a mapping like (note, 'gender' is the attribute, 'MENS' is the attribute value)
     *
     *      [
     *          ...,
     *          "MENS" => 23
     *          ...,
     *      ]
     *
     *
     * @return array
     */
    public function getAttributeValuesMap(){
        $mappings = [];
        $optionValues = $this->optionValues;

        /** @var EavAttributeOptionValue $value */
        foreach($optionValues as $value){
            $mappings[$value->value] = $value->option_id;
        }

        return $mappings;
    }

    /**
     * @param $attributeCode
     * @return EavAttribute|static
     */
    public static function getByCode($attributeCode){
        return EavAttribute::with('optionValues')->where('attribute_code', '=', $attributeCode)->firstOrFail();
    }

}
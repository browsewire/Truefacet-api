<?php

namespace App\Models;

use App\Models\Traits\Cacheable;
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
    use Cacheable;

    /**
     * @var string $redisPrimaryKey First part of the redis storage key
     */
    public static $redisPrimaryKey = 'eav_attribute';

    protected $table = 'eav_attribute';
    protected $primaryKey = 'attribute_id';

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
    public $timestamps = false;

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
     *          "MENS" => "23"
     *          "CARTIER" => "876"
     *          ...,
     *      ]
     *
     *
     * @return array
     */
    public function buildAttributeValuesMap(){
        $redisKey = self::$redisPrimaryKey.':'.$this->getKey().':'.'attributeValuesMap';

        $optionValues = $this->optionValues;
        $mappings = static::getFromCacheOrSet($redisKey, function() use ($optionValues){
            $mappings = [];

            /** @var EavAttributeOptionValue $value */
            foreach($optionValues as $value){
                $mappings[$value->value] = $value->option_id;
            }

            return $mappings;
        });

        return $mappings;
    }

    /**
     * Retrieves an EavAttribute by entity_code. The entity_code is used by Magento as URL params
     *
     * @param string $attributeCode     The 'attribute_code' of the EavAttribute. Typically something like 'gender'
     * @param bool $withOptionValues    When true, will eager-load any associated EavAttributeOptionValue objects along
     *                                  with it. Default: false
     *
     * @return EavAttribute
     */
    public static function getByCode($attributeCode, $withOptionValues=false){
        $colName = 'attribute_code';
        $redisKey = self::$redisPrimaryKey.':'.$colName.':'.$attributeCode;

        $value = self::getFromCacheOrSet($redisKey, function() use ($attributeCode, $withOptionValues){
            $attribute = null;
            if($withOptionValues){
                $attribute = EavAttribute::with('optionValues')->where('attribute_code', '=', $attributeCode)->firstOrFail();
            }
            else{
                $attribute = EavAttribute::where('attribute_code', '=', $attributeCode)->firstOrFail();
            }

            return $attribute;
        });

        return $value;
//
//        $cachedAttribute = Redis::get($redisKey);
//        if($cachedAttribute){
//            $cachedAttribute = unserialize($cachedAttribute);
//            return $cachedAttribute;
//        }
//        else{
//            $attribute = null;
//            if($withOptionValues){
//                $attribute = EavAttribute::with('optionValues')->where('attribute_code', '=', $attributeCode)->firstOrFail();
//            }
//            else{
//                $attribute = EavAttribute::where('attribute_code', '=', $attributeCode)->firstOrFail();
//            }
//
//            $attribute = serialize($attribute);
//            Redis::set($redisKey, $attribute);
//
//            return $attribute;
//        }
    }
}
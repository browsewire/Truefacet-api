<?php

namespace App\Models;

use App\Models\Traits\Cacheable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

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
     * @param string $attributeCode Attribute code
     * @param array $storeIds       Array of store IDs, to help constrain which option values are returned
     *
     * @return array
     */
    public static function buildAttributeValuesMap($attributeCode, array $storeIds){
        $redisKey = static::getRedisKey("$attributeCode.attributeValuesMap", 'storeIds='.implode('|', $storeIds));

        $mappings = static::getFromCacheOrSet($redisKey, function() use ($attributeCode, $storeIds){
            $attributes = EavAttribute::getByCode($attributeCode, $storeIds, true);

            $mappings = [];
            if($attributes){
                if($attributes instanceof EavAttribute){
                    $attributes = [$attributes];
                }

                /** @var EavAttribute $attribute */
                foreach($attributes as $attribute){
                    $optionValues = $attribute->optionValues;

                    /** @var EavAttributeOptionValue $value */
                    foreach($optionValues as $value){
                        $mappings[$value->value] = $value->option_id;
                    }
                }
            }
            else{
                Log::error('Attribute with entity_code of '.$attributeCode.' not found. Try checking ElasticSearchController::parseSearchInputs, and make sure it\'s in the blacklist of "attributes".');
            }

            return $mappings;
        });

        return $mappings;
    }

    /**
     * Retrieves an EavAttribute by attribute_code. The attribute_code is used by Magento as the key for URL params. For
     * example, https://website.com/endpoint?codeA[0]=Mens&codeB[0]=johns
     *
     * @param string $attributeCode     The 'attribute_code' of the EavAttribute. Typically something like 'gender'
     * @param array $storeIds           Limit to specific storeIds. WHether it's just one or many, should be an array
     * @param bool $withOptionValues    When true, will eager-load any associated EavAttributeOptionValue objects along
     *                                  with it. Default: false
     *
     * @return Collection|EavAttribute
     */
    public static function getByCode($attributeCode, array $storeIds, $withOptionValues=false){
        $redisKey = static::getRedisKey($attributeCode, 'attribute_code');

        $value = self::getFromCacheOrSet($redisKey, function() use ($attributeCode, $storeIds, $withOptionValues){

            /** @var EavAttribute $attribute */
            $attribute = EavAttribute::getModel(); // get model instance to build queries on

            if($withOptionValues){
                $attribute = $attribute->with('optionValues');

                // Only return EavOptionValues with the defined storeId
                $attribute = $attribute->whereHas('optionValues', function ($query) use ($storeIds) {
                    /** @var \Illuminate\Database\Eloquent\Builder $query */
                    /** @var \Illuminate\Database\Query\Builder $queryBuilder */

                    // Get the underlying query builder (ie, turn Eloquent\Builder --> Query\Builder). This is mainly so we
                    // can use the whereIn() function
                    $queryBuilder = $query->getQuery();
                    $queryBuilder = $queryBuilder->whereIn('store_id', $storeIds);
                    $query->setQuery($queryBuilder);
                });
            }

            return $attribute
                ->where('attribute_code', '=', $attributeCode)
                ->get();
        });

        return $value;
    }
}
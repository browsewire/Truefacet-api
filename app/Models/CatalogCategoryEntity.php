<?php

namespace App\Models;

use App\Constants\ValueType;
use App\Exceptions\Models\ModelNotFoundException;
use App\Models\Traits\Cacheable;
use App\Services\MagentoTranslator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\Routing\Exception\InvalidParameterException;

/**
 * Class CatalogCategoryEntity
 *
 * @property int $entity_type_id
 * @property int $attribute_set_id
 * @property int $parent_id
 * @property string $path
 * @property int $position
 * @property int $level
 * @property int $children_count
 *
 *  Dynamic properties:
 * @property Collection $eavAttribute   EavAttribute objects
 * @property Collection $store          CoreStore objects
 * @property Collection $text           CatalogCategoryEntityText objects
 * @property Collection $varchar        CatalogCategoryEntityVarchar objects
 *
 * @method static $this find(integer $id, integer $columns = ['*']):$this
 * @method static $this findOrFail(integer $id, integer $columns = ['*']):$this
 */
class CatalogCategoryEntity extends Model
{
    use Cacheable;

    public static $redisPrimaryKey = 'catalog_category_entity';

    protected $table = 'catalog_category_entity';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'entity_type_id',
        'attribute_set_id',
        'parent_id',
        'path',
        'position',
        'level',
        'children_count'
    ];

    protected $guarded = [];

    /**
     * Any attributes that are relevant to this category
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function eavAttribute(){
        // Signature: (Final model, Intermediate model, intermediate key, final key, local key)
        return $this->hasManyThrough('App\Models\EavAttribute', 'App\Models\CatalogCategoryEntityVarchar',
            'entity_id', 'attribute_id', 'entity_id');
    }

    public function store(){
        // Signature: (Final model, Intermediate model, intermediate key, final key, local key)
        return $this->hasManyThrough('App\Models\CoreStore', 'App\Models\CatalogCategoryEntityVarchar',
            'entity_id', 'store_id', 'entity_id');
    }

    /**
     * Unlike varchar, this contains strings that are more descriptive or contain promotional details.
     * For example, "Watches, 50% off"
     */
    public function text(){
        return $this->hasMany('App\Models\CatalogCategoryEntityText', 'entity_id', 'entity_id');
    }

    /**
     * Unlike category text, this contains strings such as the URL path ("/watches/mens.html") and drop-down menu or
     * page labels and headers
     */
    public function varchar(){
        return $this->hasMany('App\Models\CatalogCategoryEntityVarchar', 'entity_id', 'entity_id');
    }

    /**
     * Returns all child category IDs, if any. Result is cached at each level.
     * ------
     *
     * For example, in a tree structure such as:
     *
     *       13
     *      /  \
     *     8   12
     *        /  \
     *       60  61
     *
     * There will be a Redis key/value for all nodes, not just the root (13).
     *
     * ####Note: cached for default time.
     *
     * @param array $childIds       All existing childIds that are known for this categoryId. Mainly used for the
     *                              recursive functionality
     *
     * @return array Child category IDs. Empty array if none found
     */
    public function getChildCategoryIds($childIds=[]){
        $thisId = $this->getKey();
        $variableKey = $thisId.','.implode(',', $childIds);
        $redisKey = self::getRedisKey($variableKey, 'childCategoryIds', self::$redisPrimaryKey);

        $self = $this; // Can't use $this in closures, sadly

        $childIds = self::getFromCacheOrSet($redisKey, function() use ($self, $childIds, $thisId){
            $children = CatalogCategoryEntity::getByParentId($thisId);

            if($children->count() > 0){
                /** @var CatalogCategoryEntity $childCategory */
                foreach ($children as $childCategory){
                    $childCategoryId = $childCategory->getKey();
                    $childCategory = CatalogCategoryEntity::find($childCategoryId);

                    $childIds = $childCategory->getChildCategoryIds($childIds);
                    $childIds[] = (string) $childCategoryId;
                }
            }

            return $childIds;
        });

        return $childIds;
    }

    /**
     * Returns collection of categories with the specified parent (category) ID
     *
     * @param mixed $parentId
     * @return Collection
     */
    public static function getByParentId($parentId){
        return self::where('parent_id', '=', $parentId)->get();
    }

    /**
     * Returns first found CatalogCategoryEntity by its URL path (attribute_code = 'url_path')
     *
     * This assumes that the 'url_path' of a category is unique. Therefore, this will only ever return a single
     * category. Never a collection/multiple.
     *
     * @param $url
     * @param array $storeIds
     * @return CatalogCategoryEntity|null
     */
    public static function getByUrlPath($url, $storeIds = [MagentoTranslator::MAGENTO_MAIN_STORE_ID]){

        $eavValue = self::getByAttrCodeValue('url_path', $url, ValueType::VARCHAR, $storeIds);
        if($eavValue){
            return self::find($eavValue->getKey());
        }
        else{
            return null;
        }
    }

    /**
     * Gets Category attribute code by both code and value.
     *
     * ####Note: cached for default time.
     *
     * @param string $code          Attribute code, as a string
     * @param string $value         Attribute code's value to search for
     * @param string $valueType     The type of attribute value to search on (datetime, string, etc)
     *                              The value is a string, but
     * @param array $storeIds       Store IDs to search on. Default: MagentoTranslator::MAGENTO_MAIN_STORE_ID
     *
     * @return  CatalogCategoryEntity|null
     *
     * @see ValueType For valid values for the $valueType parameter
     *
     * TODO If EAV is to be used more often within Laravel, perhaps consider https://github.com/IsraelOrtuno/Eavquent
     */
    protected static function getByAttrCodeValue($code, $value, string $valueType, $storeIds = [MagentoTranslator::MAGENTO_MAIN_STORE_ID]){
        $variableKey = $code.$value.$valueType.implode(',', $storeIds);
        $redisKey = self::getRedisKey($variableKey, 'childCategoryIds', self::$redisPrimaryKey);

        /** @var CatalogCategoryEntity|null $categoryEntity */
        $categoryEntity = self::getFromCacheOrSet($redisKey, function() use ($code, $value, $valueType, $storeIds){
            $valueClass = null;
            switch ($valueType){
                case ValueType::DATETIME:
                    $valueClass = CatalogCategoryEntityDatetime::class;
                    break;
                case ValueType::DECIMAL:
                    $valueClass = CatalogCategoryEntityDecimal::class;
                    break;
                case ValueType::INT:
                    $valueClass = CatalogCategoryEntityInt::class;
                    break;
                case ValueType::TEXT:
                    $valueClass = CatalogCategoryEntityText::class;
                    break;
                case ValueType::VARCHAR:
                    $valueClass = CatalogCategoryEntityVarchar::class;
                    break;
                default:
                    throw new InvalidParameterException("$valueType is not a valid attribute value type. See ValueType constants for valid values.");
            }

            /** @var Collection $urlPathAttributeId */
            $urlPathAttributeId = EavAttribute::getByCode($code, $storeIds);
            /** @var EavAttribute|null $urlPathAttributeId */
            $urlPathAttributeId = (isset($urlPathAttributeId[0])) ? $urlPathAttributeId[0] : null;

            if(is_null($urlPathAttributeId)){
                throw new ModelNotFoundException(EavAttribute::class);
            }

            /** @var    CatalogCategoryEntityDatetime|
             *          CatalogCategoryEntityDecimal|
             *          CatalogCategoryEntityInt|
             *          CatalogCategoryEntityText|
             *          CatalogCategoryEntityVarchar
             * $eavValue */
            $eavValue = $valueClass::where('value', '=', $value)
                ->whereIn('store_id', $storeIds)
                ->where('attribute_id', '=', $urlPathAttributeId->getKey())
                ->first();

            if($eavValue && $eavValue->entity_id){
                return self::find($eavValue->entity_id);
            }
            else{
                return null;
            }
        });

        return $categoryEntity;
    }
}
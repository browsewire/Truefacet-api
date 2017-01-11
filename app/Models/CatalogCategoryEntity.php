<?php

namespace App\Models;

use App\Models\Traits\Cacheable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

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
     * @param array $childIds       All existing childIds that are known for this categoryId. Mainly used for the
     *                              recursive functionality
     *
     * @return array Child category IDs. Empty array if none found
     */
    public function getChildCategoryIds($childIds=[]){
        $thisId = $this->getKey();
        $variableKey = $thisId.','.implode(',', $childIds);
        $redisKey = self::getRedisKey($variableKey, 'childCategoryIds', CatalogCategoryEntity::$redisPrimaryKey);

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
}
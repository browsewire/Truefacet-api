<?php

namespace App\Models;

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
 * @property Collection $eavAttribute
 * @property Collection $text
 * @property Collection $varchar
 *
 * @method static $this find(integer $id, integer $columns = ['*']):$this
 */
class CatalogCategoryEntity extends Model
{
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

    /*
    public function store(){
        // Signature: (Final model, Intermediate model, intermediate key, final key, local key)
        return $this->hasManyThrough('App\Models\CoreStore', 'App\Models\CatalogCategoryEntityVarchar',
            'entity_id', 'store_id', 'entity_id');
    }
    */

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
     * Array of store ids that this category belongs to. Note that store IDs
     *
     * @param string $categoryId ID ('entity_id') of the category model
     * @param bool $idsToString Whether to cast the storeIds to strings or keep them as ints. Default: true
     *
     * @return array
     */
    public static function getStoreIds($categoryId, $idsToString = true){
        $varchars = CatalogCategoryEntityVarchar::getByCategoryId($categoryId);
        $storeIds = [];

        /** @var CatalogCategoryEntityVarchar $varchar */
        foreach($varchars as $varchar){
            $id = $varchar->store_id;
            if(!isset($storeIds[$id])){
                $storeIds[] = $idsToString ? ((string) $id) : $id;
            }
        }

        return $storeIds;
    }
}
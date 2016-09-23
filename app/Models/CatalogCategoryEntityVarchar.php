<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogCategoryEntityVarchar
 *
 * Helps match partial URL paths to CatalogCategoryEntity models (eg, "/watches/mens.html" => 10). Similar to
 * CatalogCategoryEntityText, but usually contains more label/header type strings
 *
 * @property int $entity_type_id
 * @property int $attribute_id
 * @property int $store_id
 * @property int $entity_id
 * @property string $value
 *
 * Dynamic Properties:
 *
 * @property Collection $category
 */
class CatalogCategoryEntityVarchar extends Model
{
    protected $table = 'catalog_category_entity_varchar';

    protected $primaryKey = 'value_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'attribute_id',
        'store_id',
        'entity_id',
        'value'
    ];

    protected $guarded = [];

    public function category(){
        return $this->belongsTo('App\Models\CatalogCategoryEntity', 'entity_id', 'entity_id');
    }

    public static function getByCategoryId($categoryId){
        return self::where('entity_id', '=', $categoryId)->get();
    }
}
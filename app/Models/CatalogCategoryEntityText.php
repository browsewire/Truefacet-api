<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogCategoryEntityText
 *
 * Strings that are more of descriptions for a category. For example, "Watches, 50% off"
 *
 *
 * @property int entity_type_id
 * @property int attribute_id
 * @property int store_id
 * @property int entity_id
 * @property string value
 */
class CatalogCategoryEntityText extends Model
{
    protected $table = 'catalog_category_entity_text';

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

    /**
     * @return CatalogCategoryEntity
     */
    public function category(){
        return $this->belongsTo('App\Models\CatalogCategoryEntity', 'entity_id', 'entity_id');
    }

}
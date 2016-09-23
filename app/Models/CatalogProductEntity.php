<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CatalogProductEntity
 *
 * Models all products
 *
 * @property int entity_type_id
 * @property int attribute_set_id
 * @property string type_id
 * @property string sku
 * @property int has_options
 * @property int required_options
 *
 * Dynamic Properties
 *
 * @property Collection $text
 */
class CatalogProductEntity extends MagentoModel
{
    protected $table = 'catalog_product_entity';
    protected $primaryKey = 'entity_id';

    /** @var string Helps map this with Magento's object type */
    protected static $entityTypeCode = 'catalog_product';

	public $timestamps = true;


    protected $fillable = [
        'entity_type_id',
        'attribute_set_id',
        'type_id',
        'sku',
        'has_options',
        'required_options'
    ];

    protected $guarded = [];

    /**
     * Text for this product. Usually has two strings, one for each attribute
     */
    public function text(){
        return $this->hasMany('App\Models\CatalogProductEntityText', 'entity_id', 'entity_id');
    }
}
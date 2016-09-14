<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavEntityType
 *
 * What model and type an entity is. For example, type is "customer", model (in Magento) is customer/customer, etc
 *
 * @property-read string entity_type_id
 * @property string entity_type_code
 * @property string entity_model
 * @property string attribute_model
 * @property string entity_table
 * @property string value_table_prefix
 * @property string entity_id_field
 * @property int is_data_sharing
 * @property string data_sharing_key
 * @property int default_attribute_set_id
 * @property string increment_model
 * @property int increment_per_store
 * @property int increment_pad_length
 * @property string increment_pad_char
 * @property string additional_attribute_table
 * @property string entity_attribute_collection
 */
class EavEntityType extends Model
{
    protected $table = 'eav_entity_type';

    protected $primaryKey = 'entity_type_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_code',
        'entity_model',
        'attribute_model',
        'entity_table',
        'value_table_prefix',
        'entity_id_field',
        'is_data_sharing',
        'data_sharing_key',
        'default_attribute_set_id',
        'increment_model',
        'increment_per_store',
        'increment_pad_length',
        'increment_pad_char',
        'additional_attribute_table',
        'entity_attribute_collection'
    ];

    protected $guarded = [];

    public function eavAttributes(){
        return $this->belongsTo('App\Models\EavAttribute', 'entity_type_id', 'entity_type_id');
    }

    public function catalogProductEntity(){
        return $this->belongsTo('App\Models\CatalogProductEntity', 'entity_type_id', 'entity_type_id');
    }

}
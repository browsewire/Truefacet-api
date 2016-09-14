<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttributeOption
 *
 * One or many (usually many) options that belong to an attribute. Example:
 *
 *      attribute: gender
 *      options: "Mens", "Womens", "Unisex"
 *
 * @property-read int option_id
 * @property int attribute_id
 * @property int sort_order
 */
class EavAttributeOption extends Model
{
    protected $table = 'eav_attribute_option';

    protected $primaryKey = 'option_id';

	public $timestamps = false;

    protected $fillable = [
        'attribute_id',
        'sort_order'
    ];

    protected $guarded = [];

    /**
     * @return EavAttribute
     */
    public function eavAttribute(){
        return $this->belongsTo('App\Models\EavAttribute', 'attribute_id', 'attribute_id');
    }

}
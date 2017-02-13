<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerEntity
 *
 * @property int entity_type_id
 * @property int attribute_set_id
 * @property int website_id
 * @property int email
 * @property int group_id
 * @property int increment_id
 * @property int store_id
 * @property int is_active
 * @property int disable_auto_group_change
 */
class CustomerEntity extends Model
{
    protected $table = 'customer_entity';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'email',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'entity_id',
        'email',
        'store_id',
        'is_active'
    ];

}
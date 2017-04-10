<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ZipCode
 * --------------
 * Zip codes database, imported from geonames.org
 *
 * These are used to auto-fill the city/town and state for Magento checkout processes
 *
 *
 * @property string $country_code
 * @property string $postal_code
 * @property string $place_name
 * @property string $state_name
 * @property string $state_code
 */
class ZipCode extends Model
{
    protected $table = 'zip_code';

    protected $primaryKey = 'id';

	public $timestamps = false;

    protected $fillable = [];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'country_code',
        'postal_code',
        'place_name',
        'state_name',
        'state_code',
    ];
}
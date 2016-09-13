<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CatalogruleAffectedProduct
 */
class CatalogruleAffectedProduct extends Model
{
    protected $table = 'catalogrule_affected_product';

    protected $primaryKey = 'product_id';

	public $timestamps = false;

    protected $fillable = [];

    protected $guarded = [];

    

    


}
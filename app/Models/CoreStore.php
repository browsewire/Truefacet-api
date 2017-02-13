<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreStore
 *
 * Store
 *
 * @property string $code
 * @property int $website_id
 * @property int $group_id
 * @property string $name
 * @property int $sort_order
 * @property int $is_active
 *
 *
 */
class CoreStore extends Model
{
    protected $table = 'core_store';

    protected $primaryKey = 'store_id';

	public $timestamps = false;

    protected $fillable = [
        'code',
        'website_id',
        'group_id',
        'name',
        'sort_order',
        'is_active'
    ];

    protected $guarded = [];

    /**
     * CoreStore constructor.
     *
     * @param string $name
     * @param int $sortOrder
     * @param bool $isActive Gets converted to int
     * @param CoreWebsite $coreWebsite
     * @param CoreStoreGroup $coreStoreGroup
     */
    public function __construct(string $name,
                                int $sortOrder,
                                bool $isActive,
                                CoreWebsite $coreWebsite,
                                CoreStoreGroup $coreStoreGroup){

        $attributes = [
            'website_id' => $coreWebsite->getKey(),
            'group_id' => $coreStoreGroup->getKey(),
            'name' => $name,
            'sort_order' => $sortOrder,
            'is_active' => (int) $isActive,
        ];

        parent::__construct($attributes);
    }


    /**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

    public function categoryVarchar(){
        return $this->belongsToMany('App\Models\CatalogCategoryEntityVarchar', 'category_store', 'store_id', 'store_id');
    }


}
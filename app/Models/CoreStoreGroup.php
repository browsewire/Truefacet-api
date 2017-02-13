<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreStoreGroup
 */
class CoreStoreGroup extends Model
{
    protected $table = 'core_store_group';

    protected $primaryKey = 'group_id';

	public $timestamps = false;

    protected $fillable = [
        'website_id',
        'name',
        'root_category_id',
        'default_store_id'
    ];

    protected $guarded = [];

    public function __construct(CoreWebsite $coreWebsite, $name){
        $attributes = [
            'website_id' => $coreWebsite->getKey(),
            'name' => $name
        ];

        parent::__construct($attributes);
    }


    /**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}

	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getRootCategoryId() {
		return $this->root_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultStoreId() {
		return $this->default_store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRootCategoryId($value) {
		$this->root_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultStoreId($value) {
		$this->default_store_id = $value;
		return $this;
	}



}
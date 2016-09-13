<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CmsBlockStore
 */
class CmsBlockStore extends Model
{
    protected $table = 'cms_block_store';

    public $timestamps = false;

    protected $fillable = [
        'block_id',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getBlockId() {
		return $this->block_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setBlockId($value) {
		$this->block_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}



}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CmsBlock
 */
class CmsBlock extends Model
{
    protected $table = 'cms_block';

    protected $primaryKey = 'block_id';

	public $timestamps = false;

    protected $fillable = [
        'title',
        'identifier',
        'content',
        'creation_time',
        'update_time',
        'is_active'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getIdentifier() {
		return $this->identifier;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
	}

	/**
	 * @return mixed
	 */
	public function getCreationTime() {
		return $this->creation_time;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateTime() {
		return $this->update_time;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIdentifier($value) {
		$this->identifier = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContent($value) {
		$this->content = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreationTime($value) {
		$this->creation_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateTime($value) {
		$this->update_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}



}
<?php

namespace App\Models\TradeIns;

use App;
use App\Models\Traits\Cacheable;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * Class TradeStatusType
 * ---------------------
 * All the different status values a tarde request can have. This is a largely static table
 *
 * @property string $value  Human-readable value of the status
 */
class TradeStatusType extends Model
{
    use Cacheable;

    protected $table = 'trade_status_type';

    protected $primaryKey = 'id';

	public $timestamps = false;

    protected $fillable = [

    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'value'
    ];

    /**
     * All trade statuses with this status type
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function tradeStatuses(){
        return $this->belongsToMany('App\Models\TradeIns\TradeStatus', 'trade_status', 'id', 'status_type_id');
    }

    /**
     * Get TradeStatusType by the given status value
     *
     * @param $value
     *
     * @return TradeStatusType
     */
    public static function getByValue($value){
        $statusType = self::where('value', $value)->get();

        if(is_null($statusType)){
            throw new InvalidArgumentException('Invalid StatusType value. Received: '.print_r($value, true));
        }

        return $statusType;
    }

    /**
     * Get TradeStatusType by the given status value
     *
     * @param int $id
     *
     * @return string
     */
    public static function getValueById($id){
        /** @var TradeStatusType $statusType */
        $statusType = self::find($id);

        return $statusType->value;
    }

}
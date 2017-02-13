<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TradeRequest
 *
 * @property string $comment
 * @property string $customer_id
 */
class TradeRequest extends Model
{
    protected $table = 'trade_request';

    protected $primaryKey = 'id';

	public $timestamps = true;

    protected $fillable = [
        'comment',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'comment',

        /* dynamic relationships */
        'customer',
        'itemsToTrade',
        'itemsRequested',
        'tradeStatuses',
    ];

    public function customer(){
        return $this->hasOne('App\Models\CustomerEntity', 'entity_id', 'customer_id');
    }

    public function itemsToTrade(){
        return $this->hasMany('App\Models\TradeIns\ItemToTrade', 'trade_request_id', 'id');
    }

    public function itemsRequested(){
        return $this->hasMany('App\Models\TradeIns\ItemRequested', 'trade_request_id', 'id');
    }

    public function tradeStatuses(){
        return $this->hasMany('App\Models\TradeIns\TradeStatus', 'trade_request_id', 'id');
    }

}
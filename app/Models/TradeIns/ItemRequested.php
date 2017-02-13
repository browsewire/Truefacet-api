<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ItemRequested
 *
 * @property int $trade_request_id trade_request ID,
 * @property string $item_type Type of item, eg, "Watches" or "Jewelry",
 * @property int $brand_id Manufacturer (EAV) option id,
 * @property int $model_id Watch_type (EAV) option id,
 * @property string $condition_scale Condition (EAV) option id,
 * @property string $other_brands Other brands,
 * @property string $other_watch_type Other watch types this may fall under,
 * @property string $source Where this item came from,
 * @property string $retail_price Retail price,
 * @property string $cost What it costs to source item if we dont already have it,
 * @property string $tell_us Customer comments,
 * @property string $extra_credit Extra credit given to customer for this item, aka, discount on new
 */
class ItemRequested extends Model
{
    protected $table = 'item_requested';

    protected $primaryKey = 'id';

	public $timestamps = false;

    protected $fillable = [
        'id',
        'cost',
        'retail_price',
        'extra_credit',
        'source',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        // 'customer_id', // not visible as we already have the customer entity
        'item_type',
        'brand_id',
        'model_id',
        'condition_scale',
        'box_sizers',
        'other_brands',
        'tell_us',
        'cost',
        'list_price',
        'retail_price',
        'flip_price',
        'destination',
        'file_path',
        'other_watch_type',
        'extra_credit',
        'source',

        /* Dynamic */
        'itemRequestedAtTf',
    ];

    /**
     * Get the post that owns the comment.
     */
    public function tradeRequest()
    {
        return $this->belongsTo('App\Models\TradeIns\TradeRequest', 'id', 'trade_request_id');
    }

    /**
     * Get the post that owns the comment.
     */
    public function itemRequestedAtTf()
    {
        return $this->hasOne('App\Models\TradeIns\ItemRequestedAtTf', 'item_requested_id', 'id');
    }

    /**
     * Converts 'brand_id' EAV option ID to option value
     * @return null|string
     */
    public function getBrandIdAttribute(){
        $attr = $this->attributes['brand_id'];
        $translator = App::make('App\Services\MagentoTranslator');

        return $translator->attribOptionIdToValue('manufacturer', $attr);
    }

    /**
     * Converts 'model_id' EAV option ID to option value
     * ------------------------------------
     * Note that trade in items of type jewelry will not have this
     *
     * @return null|string
     */
    public function getModelIdAttribute(){
        $attr = $this->attributes['model_id'];
        $translator = App::make('App\Services\MagentoTranslator');

        return $translator->attribOptionIdToValue('watch_type', $attr);
    }

    /**
     * Converts 'condition_scale''s EAV option ID to option value ("Pre-Owned", "Never Worn")
     *
     * @return null|string
     */
    public function getConditionScaleAttribute(){
        $attr = $this->attributes['condition_scale'];
        $translator = App::make('App\Services\MagentoTranslator');

        return $translator->attribOptionIdToValue('condition', $attr);
    }
}
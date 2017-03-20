<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ItemRequested
 * -------------------
 * Item that the customer wants from us
 *
 * @property int $trade_request_id      ID of parent TradeRequest entity
 * @property string $item_type          Type of item, eg, "Watches" or "Jewelry"
 * @property int $brand_id              EAV Option ID of the 'manufacturer' attribute
 * @property int $model_id              EAV Option ID of the 'watch_type' attribute. Jewelry trade-ins will always have
 *                                      this prop be null
 * @property string $condition_scale    EAV Option ID of the 'condition' attribute
 * @property string $other_brands       If the item they want is of a brand that we don't have in our system
 * @property string $other_watch_type   If the item they want is of a brand that we don't have in our system, but for
 *                                      watches
 * @property string $source             Where this item came from, like a vendor name as one example
 * @property string $retail_price       Retail price of item
 * @property string $cost               What it costs to source item if we dont already have it
 * @property string $tell_us            Customer comments for the item. Sometimes contains TrueFacet SKU if the item
 *                                      they want is in our system, in the form: "Product Code: $sku"
 * @property string $extra_credit       Extra credit given to the customer for this item (aka, discount on new)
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

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('manufacturer', $attr);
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

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('watch_type', $attr);
    }

    /**
     * Converts 'condition_scale''s EAV option ID to option value ("Pre-Owned", "Never Worn")
     *
     * @return null|string
     */
    public function getConditionScaleAttribute(){
        $attr = $this->attributes['condition_scale'];

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('condition', $attr);
    }
}
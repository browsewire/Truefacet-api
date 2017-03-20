<?php

namespace App\Models\TradeIns;

use App;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ItemToTrade
 *
 * @property int $trade_request_id      ID/Primary key of the item that the customer wants. Note that there's a foreign
 *                                      key constraint, so the trade item must first exist. Accepts NULL as value
 * @property string $item_type          Type of item. Either 'Watches' or 'Jewelry'
 * @property int $brand_id              EAV Attribute Option ID of the 'manufacturer' attribute
 * @property int $model_id              EAV Attribute Option ID of the 'watch_type' attribute. Jewelry trade-ins will
 *                                      always have this prop be null
 * @property string $box_sizers         EAV Attribute Option ID of the 'box_and_paper' attribute
 * @property string $other_brands       Customer entered data if their brand doesn't exist in our system
 * @property string $item_name          Custom name/label we give the item. Used in emails, etc
 * @property string $tell_us            Customer's own description of their item
 * @property string $cost               Amount we are paying customer for their item
 * @property string $credit_added       Extra credit we are adding onto the cost. This is calculated based off of
 *                                      TradeRequest's `extra_credit`. If there's only one ItemToTrade, then
 *                                      this is equal to TradeRequest::extra_credit. if there are multiple
 *                                      items to trade, it could be all, or just a fraction.
 *
 *                                      If fraction, it defaults to (1/$numItemsToTrade). eg. if 3 items, then defaults
 *                                      to 1/3 of the extra_credit
 * @property string $list_price         If item exists in our inventory, this is how much it is
 * @property string $retail_price       Market/Retail price
 * @property string $flip_price         When pre-sold to 3rd party vendor to flip, this is how much we're flipping it for
 * @property string $destination        Where the product is headed
 * @property string $file_path          Path to customer's uploaded images of their item
 * @property string $other_watch_type   Customer-entered string if the watch's model/brand is not in our system
 */
class ItemToTrade extends Model
{
    protected $table = 'item_to_trade';

    protected $primaryKey = 'id';

	public $timestamps = true;

    protected $fillable = [
        'id',
        'cost',
        'credit_added',
        'item_name',
        'list_price',
        'retail_price',
        'flip_price',
        'destination',
    ];

    /**
     * The attributes that should be visible in arrays (aka, when rendered as JSON)
     *
     * @var array
     */
    protected $visible = [
        'id',
        'item_type',
        'brand_id',
        'model_id',
        'box_sizers',
        'other_brands',
        'credit_added',
        'item_name',
        'tell_us',
        'cost',
        'credit_added',
        'list_price',
        'retail_price',
        'flip_price',
        'destination',
        'file_path',
        'other_watch_type',
    ];

    /**
     * Get the post that owns the comment.
     */
    public function tradeRequest()
    {
        return $this->belongsTo('App\Models\TradeIns\TradeInFinal', 'id', 'trade_in_final_id');
    }

    /**
     * Converts 'box_sizers' to string value
     *
     * @return null|string
     */
    public function getBoxSizersAttribute(){
        $boxAndPaper = $this->attributes['box_sizers'];

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('box_and_paper', $boxAndPaper);
    }

    /**
     * Converts 'brand_id' to string value
     *
     * @return null|string
     */
    public function getBrandIdAttribute(){
        $brandId = $this->attributes['brand_id'];

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('manufacturer', $brandId);
    }

    /**
     * Converts 'model_id' to string value
     *
     * @return null|string
     */
    public function getModelIdAttribute(){
        $modelId = $this->attributes['model_id'];

        /** @var App\Services\Magento\MagentoLookupService $lookupService */
        $lookupService = App::make('App\Services\Magento\MagentoLookupService');

        return $lookupService->getAttribValueFromId('watch_type', $modelId);
    }
}
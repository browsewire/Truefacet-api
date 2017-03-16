<?php namespace App\Http\Controllers\Models\TradeIns;

use App\Http\Controllers\Controller;
use App\Models\TradeIns\ItemRequested;
use App\Models\TradeIns\ItemRequestedAtTf;
use App\Models\TradeIns\ItemToTrade;
use App\Models\TradeIns\TradeRequest;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Log;
use Route;


class TradesController extends Controller {

    /**
     * Show all trade-ins
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $this->validateForJson($request, [
            'status_type_id' => 'int|digits_between:1,10',
        ]);

        $statusTypeId = $request->get('status_type_id');

        /** @var LengthAwarePaginator $tradeIns */
        /** @var HasMany $query */
        $urlPath = Route::getCurrentRoute()->getUri();
        $tradeIns =  TradeRequest::with([
            'customer',
            'itemsToTrade',
            'itemsRequested.itemRequestedAtTf',
            'tradeStatuses' => function ($query) {
                $query->orderBy('trade_status.status_date', 'asc');
            },
            'tradeStatuses.tradeStatusType'])
            // Only return TradeRequests where the status_type_id is $statusTypeId
            ->whereHas('tradeStatuses', function($query) use ($statusTypeId) {
                if(!is_null($statusTypeId)){
                    $query->where('status_type_id', '=', $statusTypeId);
                }
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagingSize, ['*'], self::PARAM_NAME_PAGE_NUMBER, $this->pageNumber)
            ->setPath($urlPath);

        return $this->jsonResponse($tradeIns);
    }

    /**
     * Show single trade-in
     * ---------------------
     * If more than one is found, it will only show the first one. If no trade in is found, the "data" field will be
     * null and the response code will be 404. No exception will be thrown, though a warning that it wasn't found
     * will be logged.
     *
     * @param string $tradeRequestId Primary key for trade_in_final table
     * @return JsonResponse
     */
    public function show($tradeRequestId){
        /** @var TradeRequest $tradeRequest */
        $tradeRequest = TradeRequest::with([
            'customer',
            'itemsToTrade',
            'itemsRequested.itemRequestedAtTf',
            'tradeStatuses.tradeStatusType',
            'tradeStatuses' => function ($query) {
                $query->orderBy('status_date', 'asc');
            }])
            ->find($tradeRequestId);

        // Throw a 404, but no error, when trade in with that ID is not found
        if(is_null($tradeRequest)){
            Log::warning('No TradeRequest model with id: '.$tradeRequestId.' is found');
            return $this->jsonResponse([
                'data' => null
            ], 404);
        }

        return $this->jsonResponse([
            'data' => $tradeRequest
        ]);
    }

    /**
     * Create a new trade
     */
    public function store(Request $request){
        // TODO
    }

    /**
     * Update a trade
     * ----------------
     * See TradeRequest class's $fillable property to see which fields are settable.
     *
     * @param Request $request
     * @param int $tradeRequestId
     * @return JsonResponse
     *
     * @see TradeRequest::$fillable
     */
    public function update(Request $request, $tradeRequestId){
        /** @var TradeRequest $tradeRequest */
        $tradeRequest = TradeRequest::with([
            'customer',
            'itemsToTrade',
            'itemsRequested.itemRequestedAtTf',
            'tradeStatuses' => function ($query) {
                $query->orderBy('status_date', 'asc');
            },
            'tradeStatuses.tradeStatusType'])
            ->find($tradeRequestId);
        if(is_null($tradeRequest)){
            return $this->jsonResponse([
                'data' => null
            ], 404);
        }

        $tradesAsArrays = ($request->json()->all());
        $itemsToTradeAsArrays = $tradesAsArrays['items_to_trade'] ?? null;
        $itemsRequestedAsArrays = $tradesAsArrays['items_requested'] ?? null;
        $this->validateArray($tradesAsArrays, [
            'comment' => 'string|min:3',
        ]);

        // Note that all prices are validated as decimal(12,4), which is their type in MySQL.
        // So a length of 12, plus the addition of a dot
        $fillable = new ItemToTrade();
        $fillable = $fillable->getFillable();
        foreach ($itemsToTradeAsArrays as &$itemAttributes){
            $itemAttributes = array_filter($itemAttributes, function($attr) use ($fillable){
                return in_array($attr, $fillable);
            }, ARRAY_FILTER_USE_KEY);

            $this->validateArray($itemAttributes, [
                'id' => 'int|min:1|required',
                'cost' => 'string|between:1,13',
                'item_name' => 'string|between:2,255',
                'credit_added' => 'string|between:1,13',
                'list_price' => 'string|between:1,13',
                'retail_price' => 'string|between:1,13',
                'flip_price' => 'string|between:1,13',
                'destination' => 'string|between:2,255',
            ]);

            $itemId = $itemAttributes['id'];
            /** @var ItemToTrade $itemToTrade */
            $itemToTrade = ItemToTrade::find($itemId);
            if(is_null($itemToTrade)){
                return $this->jsonError('ItemToTrade with received ID not found. ID received: '.print_r($itemId, true));
            }

            $itemToTrade->fill($itemAttributes);
            $itemToTrade->save();
        }

        $fillable = new ItemRequested();
        $fillable = $fillable->getFillable();
        foreach ($itemsRequestedAsArrays as &$itemAttributes){
            $itemAttributes = array_filter($itemAttributes, function($attr) use ($fillable){
                return in_array($attr, $fillable);
            }, ARRAY_FILTER_USE_KEY);

            $this->validateArray($itemAttributes, [
                'id' => 'int|min:1|required',
                'cost' => 'string|between:1,13',
                'retail_price' => 'string|between:1,13',
                'extra_credit' => 'string|between:2,255',
                'source' => 'string|between:2,255',
            ]);

            $itemId = $itemAttributes['id'];
            /** @var ItemRequested $itemRequested */
            $itemRequested = ItemRequested::find($itemId);
            if(is_null($itemRequested)){
                return $this->jsonError('ItemRequested with received ID not found. ID received: '.print_r($itemId, true));
            }

            $itemRequested->fill($itemAttributes);
            $itemRequested->save();
        }

        if(isset($tradesAsArrays['comment'])){
            $tradeRequest->comment = $tradesAsArrays['comment'];
            $tradeRequest->save();
        }
//
//        // Save multiple ItemToTrade
//        $tradeRequest->itemsToTrade()->saveMany($itemsToTradeAsArrays);
//        // Save multiple ItemRequested
//        $tradeRequest->itemsRequested()->saveMany($itemsRequestedAsArrays);

        return $this->jsonResponse([
            'data' => $tradeRequest
        ]);
    }

    /**
     * @param Request $request
     * @param $tradeRequestId
     */
    public function delete(Request $request, $tradeRequestId){
        // TODO
    }

    /**
     * Creates a new ItemRequestedAtTf
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function addTrueFacetItem(Request $request){
        $this->validateForJson($request, [
            'item_requested_id' => 'int|digits_between:1,10|required',
            'product_id' => 'int|digits_between:1,10',
            'owning_customer_id' => 'int|digits_between:1,10',
            'price' => 'string|between:1,12',
            'payout' => 'string|between:3,255',
            'sku' => 'string|between:1,64|required',
        ]);

        $itemRequestedId = $request->get('item_requested_id');
        /** @var ItemRequested $itemRequested */
        $itemRequested = ItemRequested::find($itemRequestedId);
        if(is_null($itemRequested)){
            return $this->jsonError('No linkable ItemRequested object found with ID: '.print_r($itemRequestedId, true), 404);
        }

        // Creating via mass assignment.
        // ---
        // Uses the $fillable property as a whitelist of attributes that can be saved via mass assignment
        // See ItemRequestedAtTf::$fillable
        $newTfItemAsArray = ($request->all());
        $itemRequestedAtTf = ItemRequestedAtTf::create($newTfItemAsArray);
        // force load relation. This ensures that the customer data shows up in the final JSON result
        $itemRequestedAtTf->customer;

        return $this->jsonResponse([
            'data' => $itemRequestedAtTf
        ]);
    }
}
<?php namespace App\Http\Controllers\Models\TradeIns;

use App\Http\Controllers\Controller;
use App\Models\TradeIns\TradeRequest;
use App\Models\TradeIns\TradeStatus;
use App\Models\TradeIns\TradeStatusType;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatusesController extends Controller {

    /**
     * Create a new status
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(Request $request){
        $this->validateForJson($request, [
            'trade_request_id' => 'int|digits_between:1,10|required',
            'status_type_id' => 'int|digits_between:1,10|required',
            'status_date' => 'date|required',
        ]);

        /** @var TradeRequest $tradeRequest */
        $tradeRequestId = $request->get('trade_request_id');
        $tradeRequest = TradeRequest::find($tradeRequestId);
        if(is_null($tradeRequest)){
            return $this->jsonError('Trade request with ID not found. ID received: '.print_r($tradeRequestId, true));
        }

        // New TradeStatus attributes as an array
        $newStatusAsArray = ($request->all());

        // Transform date - local timezone to UTC
        $statusDate = $newStatusAsArray['status_date'];
        $statusDate = Carbon::parse($statusDate);
        $statusDate->setTimezone('UTC');
        $statusDate = $statusDate->format(DateTime::ISO8601);
        $newStatusAsArray['status_date'] = $statusDate;

        // Creating via mass assignment.
        // ---
        // Uses the $fillable property as a whitelist of attributes that can be saved via mass assignment
        // See ItemRequestedAtTf::$fillable
        $tradeStatus = TradeStatus::create($newStatusAsArray);
        // force load relation. This ensures that the customer data shows up in the final JSON result
        $tradeStatus->tradeStatusType;

        return $this->jsonResponse([
            'data' => $tradeStatus
        ]);
    }


    public function update(Request $request, $statusId){
        $this->validateForJson($request, [
            'status_date' => 'date|required',
        ]);

        /** @var TradeStatus $tradeStatus */
        $tradeStatus = TradeStatus::find($statusId);
        if(is_null($tradeStatus)){
            return $this->jsonError('Trade request with ID not found. ID received: '.print_r($statusId, true));
        }

        // Transform date - local timezone to UTC
        $statusDate = $request->get('status_date');
        $statusDate = Carbon::parse($statusDate);
        $statusDate->setTimezone('UTC');
        $statusDate = $statusDate->format(DateTime::ISO8601);
        $tradeStatus->status_date = $statusDate;
        $tradeStatus->save();

        $tradeStatus->tradeStatusType;

        return $this->jsonResponse([
            'data' => $tradeStatus
        ]);
    }

    public function getAllStatusTypes(Request $request){
        $allStatusTypes = TradeStatusType::all();

        return $this->jsonResponse([
            'data' => $allStatusTypes
        ]);
    }
}
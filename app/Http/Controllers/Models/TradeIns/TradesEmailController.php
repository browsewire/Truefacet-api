<?php namespace App\Http\Controllers\Models\TradeIns;

use App;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TradesEmailController extends Controller {

    /**
     * Proxy a request to the Magento API, which will send a trade-in email to the customer of the give trade
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function sendEmail(Request $request){
        $this->validateForJson($request, [
            'trade_request_id' => 'int|digits_between:1,13|required',
            'template_name' => 'string|required',
//            'item_to_trade_ids' => 'array|required',
        ]);

        $clientService = App::make('App\Services\Magento\MagentoClientService');
        $client = $clientService->getClient();
        $response = $client->request('POST', '/admin_trade/index/sendEmail/', [
            'form_params' => [
                'tradeRequestId' => $request->get('trade_request_id'),
                'templateName' => $request->get('template_name'),
                'itemToTradeIds' => $request->get('item_to_trade_ids'),
            ]
        ]);

        return $this->jsonResponse([
            'data' => json_decode($response->getBody())
        ]);
    }
}
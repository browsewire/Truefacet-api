<?php namespace App\Http\Controllers;

use HttpResponseException;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as RequestInput;
use Validator;

abstract class Controller extends BaseController {

	use DispatchesJobs, ValidatesArrays, ValidatesRequestsJson;

    /**
     * Default number of results per page
     */
    const PAGING_DEFAULT_SIZE = 60;

    // JSONP callback param name. Existence of input param is also used to determine if request is type JSONP
    const PARAM_NAME_JSONP_CALLBACK = 'callback';
    // Page number for paged results, either pages from the database using Laravel's Paginator, or ElasticSearch pages
    // @see Illuminate\Pagination\LengthAwarePaginator
    const PARAM_NAME_PAGE_NUMBER = 'p';
    // Number of search results per page
    const PARAM_NAME_SIZE = 'count';

    /**
     * Javascript callback to bypass Javascript cross-origin security
     *
     * @var null|string
     */
    protected $callback = null;

    /**
     * Page number for either database or ElasticSearch results
     *
     * @var null|int
     **/
    protected $pageNumber = null;

    /**
     * Number of items per page
     *
     * @var null|int
     */
    protected $pagingSize = null;

    public function __construct()
    {
        /** @var Request $request */
        $request = RequestInput::getFacadeRoot();

        $this->validateForJson($request, [
            self::PARAM_NAME_JSONP_CALLBACK => 'string',
            self::PARAM_NAME_PAGE_NUMBER => 'integer|min:1',
            self::PARAM_NAME_SIZE => 'integer',
        ]);

        $this->callback = $request->input(self::PARAM_NAME_JSONP_CALLBACK);
        $this->pageNumber = $request->input(self::PARAM_NAME_PAGE_NUMBER);
        $this->pagingSize = $request->has(self::PARAM_NAME_SIZE) ? $request->input(self::PARAM_NAME_SIZE) : self::PAGING_DEFAULT_SIZE;
    }

    /**
     * Returns a JSON response, with callback if the param was set in the Request
     *
     * @param mixed $responseData   Response data, usually an array. Any data should be set in the array key, 'data'
     * @param int $responseCode
     * @return JsonResponse
     */
    public function jsonResponse($responseData, $responseCode = 200){
        if($this->callback){
            return (new JsonResponse($responseData, $responseCode))->setCallback($this->callback);
        }
        else{
            return (new JsonResponse($responseData, $responseCode));
        }
    }

    /**
     * @param $errorMessage
     * @param int $responseCode
     * @return JsonResponse
     */
    public function jsonError($errorMessage, $responseCode = 400){
        $responseData = [ 'error' => $errorMessage ];
        if($this->callback){
            return (new JsonResponse($responseData, $responseCode))->setCallback($this->callback);
        }
        else{
            return (new JsonResponse($responseData, $responseCode));
        }
    }
}

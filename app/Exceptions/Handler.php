<?php namespace App\Exceptions;

use App;
use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Response;

class Handler extends ExceptionHandler {

	/**
	 * A list of the exception types that should not be reported.
	 *
	 * @var array
	 */
	protected $dontReport = [
		'Symfony\Component\HttpKernel\Exception\HttpException',
		'Symfony\Component\HttpKernel\Exception\NotFoundHHttpException'
	];

	/**
	 * Report or log an exception.
	 *
	 * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
	 *
	 * @param  \Exception  $e
	 * @return void
	 */
	public function report(Exception $e)
	{
		return parent::report($e);
	}

	/**
	 * Render an exception into an HTTP response. Will always render as JSON. If the exception does not have a status
     * code, the error message will be a generic "Internal Server Error". Check Laravel logs to see the actual
     * error message
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  \Exception  $e
	 * @return JsonResponse|Response
	 */
	public function render($request, Exception $e)
	{
        $response = [
            'error' => 'Internal Server Error'
        ];

        $statusCode = 500;
        if (method_exists($e, 'getStatusCode')) {
            $statusCode = $e->getStatusCode();
            switch ($statusCode) {
                case 404:
                    $response['error'] = 'The server has not found anything matching the Request-URI.';
                    break;
                default:
                    $response['error'] = $e->getMessage();
            }
        }

//        if((App::environment() === 'local' && getenv('APP_DEBUG')) &&
//            (!$request->ajax() && !$request->wantsJson())){
//            return parent::render($request, $e);
//        }

        $response['code'] = $statusCode;

        return new JsonResponse($response, $statusCode);
	}

}

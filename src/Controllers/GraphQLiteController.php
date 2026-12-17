<?php


namespace TheCodingMachine\GraphQLite\Laravel\Controllers;


use Illuminate\Http\Request;
use GraphQL\Error\DebugFlag;
use GraphQL\Executor\ExecutionResult;
use GraphQL\Executor\Promise\Promise;
use GraphQL\Server\StandardServer;
use GraphQL\Upload\UploadMiddleware;
use Laminas\Diactoros\ResponseFactory;
use Laminas\Diactoros\ServerRequestFactory;
use Laminas\Diactoros\StreamFactory;
use Laminas\Diactoros\UploadedFileFactory;
use TheCodingMachine\GraphQLite\Http\HttpCodeDecider;
use TheCodingMachine\GraphQLite\Http\HttpCodeDeciderInterface;
use function array_map;
use function json_decode;
use function json_last_error;
use Psr\Http\Message\ServerRequestInterface;
use RuntimeException;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;
use Symfony\Bridge\PsrHttpMessage\HttpMessageFactoryInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use function max;


class GraphQLiteController
{
    /**
     * @var HttpMessageFactoryInterface
     */
    private $httpMessageFactory;
    /** @var StandardServer */
    private $standardServer;
    /** @var bool|int */
    private $debug;
    /** @var HttpCodeDeciderInterface */
    private $httpCodeDecider;

    public function __construct(StandardServer $standardServer, HttpCodeDeciderInterface $httpCodeDecider, ?HttpMessageFactoryInterface $httpMessageFactory = null, ?int $debug = DebugFlag::RETHROW_UNSAFE_EXCEPTIONS)
    {
        $this->standardServer = $standardServer;
        $this->httpCodeDecider = $httpCodeDecider;
        // Not DiactorosFactory: it was removed in symfony/psr-http-message-bridge 2.0.
        $this->httpMessageFactory = $httpMessageFactory ?? new PsrHttpFactory(new ServerRequestFactory(), new StreamFactory(), new UploadedFileFactory(), new ResponseFactory());
        $this->debug = $debug === null ? false : $debug;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function index(Request $request): JsonResponse
    {
        $psr7Request = $this->httpMessageFactory->createRequest($request);

        if (strtoupper($request->getMethod()) === "POST" && empty($psr7Request->getParsedBody())) {
            $content = $psr7Request->getBody()->getContents();
            $parsedBody = json_decode($content, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsedBody) || $parsedBody === []) {
                return new JsonResponse(['errors' => [['message' => 'Invalid GraphQL request body.']]], 400);
            }
            $psr7Request = $psr7Request->withParsedBody($parsedBody);
        }

        if (class_exists('\GraphQL\Upload\UploadMiddleware')) {
            // Let's parse the request and adapt it for file uploads.
            $uploadMiddleware = new UploadMiddleware();
            $psr7Request = $uploadMiddleware->processRequest($psr7Request);
        }

        return $this->handlePsr7Request($psr7Request);
    }

    private function handlePsr7Request(ServerRequestInterface $request): JsonResponse
    {
        $result = $this->standardServer->executePsrRequest($request);

        $httpCodeDecider = $this->httpCodeDecider;
        if ($result instanceof ExecutionResult) {
            return new JsonResponse($result->toArray($this->debug), $httpCodeDecider->decideHttpStatusCode($result));
        }
        if (is_array($result)) {
            $finalResult =  array_map(function (ExecutionResult $executionResult) {
                return $executionResult->toArray($this->debug);
            }, $result);
            // Let's return the highest result.
            $statuses = array_map([$httpCodeDecider, 'decideHttpStatusCode'], $result);
            $status = max($statuses);
            return new JsonResponse($finalResult, $status);
        }
        if ($result instanceof Promise) {
            throw new RuntimeException('Only SyncPromiseAdapter is supported');
        }
        throw new RuntimeException('Unexpected response from StandardServer::executePsrRequest'); // @codeCoverageIgnore
    }
}

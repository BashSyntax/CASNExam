<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    /**
     * Safely extract POST payload whether sent as JSON (application/json)
     * or form data (application/x-www-form-urlencoded / multipart/form-data).
     * Avoids CI4 IncomingRequest::getJSON() throwing HTTPException on non-JSON bodies.
     */
    protected function getRequestPayload(): array
    {
        $contentType = strtolower((string) $this->request->getHeaderLine('Content-Type'));
        if (str_contains($contentType, 'application/json')) {
            try {
                $json = $this->request->getJSON(true);
                if (is_array($json)) {
                    return $json;
                }
            } catch (\Throwable $e) {
                // Fallback to regular POST data below
            }
        }

        $post = $this->request->getPost();
        if (is_array($post) && $post !== []) {
            return $post;
        }

        // Last fallback if client sent raw JSON without explicit Content-Type header
        $raw = trim((string) $this->request->getBody());
        if ($raw !== '' && ($raw[0] === '{' || $raw[0] === '[')) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    /**
     * Verify Cloudflare Turnstile token for the current incoming request.
     *
     * @param array<string, mixed>|null $payload Optional decoded JSON/AJAX payload
     *
     * @return array{success:bool, message:string, error_codes:list<string>, hostname:?string, action:?string}
     */
    protected function verifyTurnstile(string $action, ?array $payload = null): array
    {
        if (! $this->request instanceof IncomingRequest) {
            return [
                'success'     => false,
                'message'     => 'Permintaan tidak valid untuk verifikasi keamanan.',
                'error_codes' => ['invalid-request'],
                'hostname'    => null,
                'action'      => null,
            ];
        }

        return \Config\Services::turnstile()->verifyRequest($this->request, $action, $payload);
    }
}

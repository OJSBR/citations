<?php

namespace APP\plugins\generic\citations\classes\client;

use APP\core\Application;
use APP\plugins\generic\citations\CitationsPlugin;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

class CitationsHttpClient
{
    /** Get data from url
     * @param string $url url to get data from
     * @param string $type Response type
     *
     * @return string Data from url
     */
    public static function get(string $url, string $type = 'text/xml'): string
    {
        $data = '';
        $httpClient = Application::get()->getHttpClient();
        try {
            $response = $httpClient->request(
                'GET',
                $url,
                [
                    'headers' => [
                        'Accept' => $type,
                        'Content-Type' => $type,
                        'Cache-Control' => 'no-cache',
                    ],
                ]
            );
            if ($response->getStatusCode() == 200) {
                $data = $response->getBody()->getContents();
            }
        } catch (GuzzleException $e) {
            error_log(CitationsPlugin::class . ': ' . self::describeFailure($e, $url));
        }

        return $data;
    }

    /**
     * Describes a failed request for the error log without its query string or
     * the body of the answer. Crossref takes the depositor's user and password
     * and Scopus its API key in the query string, and Guzzle's own message
     * repeats the whole URL and the start of the body, so it is never logged.
     */
    public static function describeFailure(GuzzleException $e, string $url): string
    {
        $parts = parse_url($url) ?: [];
        $where = 'GET ' . ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '') . ($parts['path'] ?? '');

        if ($e instanceof RequestException && $e->hasResponse()) {
            $response = $e->getResponse();
            return trim($where . ' answered HTTP ' . $response->getStatusCode() . ' ' . $response->getReasonPhrase());
        }

        $context = ($e instanceof RequestException || $e instanceof ConnectException) ? $e->getHandlerContext() : [];
        if (!empty($context['errno'])) {
            return $where . ' failed with cURL error ' . (int) $context['errno'];
        }

        return $where . ' failed (' . (new \ReflectionClass($e))->getShortName() . ')';
    }
}

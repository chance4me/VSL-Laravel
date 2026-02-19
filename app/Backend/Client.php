<?php


namespace App\Backend;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;

class Client
{
    protected GuzzleClient $client;

    protected array $options;

    public function __construct()
    {
        $this->client = new GuzzleClient(['base_uri' => env('BACKEND_GATEWAY')]);
        $this->options = [
            'allow_redirects' => [
                'max' => 20,

            ],
            'verify' => false,
            'http_errors' => false,
        ];
    }

    public function storeLandingpageLead($data)
    {
        $data['git_sha_frontend'] = $this->getCommitHash();
        $request['query'] = array_merge(['api_token' => env('BACKEND_API_TOKEN')], $data);
        $request = array_merge($request, $this->options);
        $response = $this->client->request('POST', 'api/landingpageLeads', $request);

        $returnObject =  json_decode((string)$response->getBody());

        if (isset($returnObject->data) && is_object($returnObject->data)) {
            $returnObject->data = $this->handleConfirmationPage($returnObject->data);
        }
        return $returnObject;
    }

    /**
     * @param int $customerId
     *
     * @return mixed
     * @throws GuzzleException
     */
    public function checkStatus(int $customerId)
    {
        $secret = env('BACKEND_API_TOKEN');
        $hash = hash('sha256', $customerId . $secret);
        $request['query'] = ['hash' => $hash];
        $request = array_merge($request, $this->options);

        $response = $this->client->request('GET', "api/customer/{$customerId}/status", $request);
        $returnObject = json_decode((string)$response->getBody());

        $returnObject = $this->handleConfirmationPage($returnObject);
        return $returnObject;
    }

}

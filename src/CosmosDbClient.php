<?php

namespace PdfContainer;

use GuzzleHttp\Client;

class CosmosDbClient
{
    private string $cosmosDbUri;
    private string $key;
    private string $databaseId = "Articles";
    private string $containerId = "Articles";
    private string $apiVersion = "2018-12-31";

    public function __construct()
    {
        $this->cosmosDbUri = "";
        $this->key = "";
    }

    function generateAuthorizationToken(
        string $method,
        string $resourceType,
        string $resourceLink,
        string $date,
    ): string {
        $key = base64_decode($this->key);

        $stringToSign = strtolower($method) . "\n" .
            strtolower($resourceType) . "\n" .
            $resourceLink . "\n" .
            strtolower($date) . "\n" .
            "" . "\n";

        $signature = hash_hmac('sha256', $stringToSign, $key, true);
        $encodedSignature = base64_encode($signature);
        return urlencode("type=master&ver={$this->apiVersion}&sig=$encodedSignature");
    }

    public function getCategoryArticles($subtask)
    {
        $resourceLink = "dbs/$this->databaseId/colls/$this->containerId";
        $url = $this->cosmosDbUri . $resourceLink . "/docs";
        $date = gmdate('D, d M Y H:i:s T', time());

        $authorizationToken = $this->generateAuthorizationToken(
            "POST",
            "docs",
            $resourceLink,
            $date,
        );

        $sqlQuery = "SELECT TOP {$subtask->number} c.id, c.title, c.category FROM c WHERE c.category = @category";
        $requestBody = json_encode([
            'query' => $sqlQuery,
            'parameters' => [
                [
                    'name'  => '@category',
                    'value' => $subtask->category
                ]
            ]
        ]);

        $client = new Client();

        $response = $client->request('POST', $url, [
            'headers' => [
                'Authorization'             => "type=master&ver={$this->apiVersion}&sig=$authorizationToken",
                'x-ms-date'                 => $date,
                'x-ms-version'              => $this->apiVersion,
                'x-ms-documentdb-isquery'   => 'true', // Essential for telling Cosmos DB it's a query
                'Content-Type'              => 'application/query+json', // Essential query content type
                // IMPORTANT: For best performance (single-partition query)
                'x-ms-documentdb-partitionkey' => json_encode([$subtask->category]),
                'Accept'                    => 'application/json',
            ],
            'body' => $requestBody,
            // Disable SSL verification if needed for local testing, but use 'true' in production
            'verify' => false
        ]);

        $body = $response->getBody()->getContents();
        $data = json_decode($body, true);
        return $data['Documents'];
    }
}
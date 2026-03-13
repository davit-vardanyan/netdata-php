<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata;

use DavitVardanyan\Netdata\Contracts\HttpClientInterface;
use DavitVardanyan\Netdata\HttpClient\GuzzleHttpClient;
use DavitVardanyan\Netdata\Resources\AlertResource;
use DavitVardanyan\Netdata\Resources\AllMetricsResource;
use DavitVardanyan\Netdata\Resources\BadgeResource;
use DavitVardanyan\Netdata\Resources\ClaimResource;
use DavitVardanyan\Netdata\Resources\ConfigResource;
use DavitVardanyan\Netdata\Resources\ContextResource;
use DavitVardanyan\Netdata\Resources\DataResource;
use DavitVardanyan\Netdata\Resources\FunctionResource;
use DavitVardanyan\Netdata\Resources\InfoResource;
use DavitVardanyan\Netdata\Resources\NodeResource;
use DavitVardanyan\Netdata\Resources\SearchResource;
use DavitVardanyan\Netdata\Resources\StreamPathResource;
use DavitVardanyan\Netdata\Resources\WeightsResource;
use DavitVardanyan\Netdata\Support\Config;
use Psr\Log\LoggerInterface;

final class NetdataClient
{
    private readonly NetdataConnector $connector;
    private ?DataResource $dataResource = null;
    private ?WeightsResource $weightsResource = null;
    private ?ContextResource $contextResource = null;
    private ?NodeResource $nodeResource = null;
    private ?AlertResource $alertResource = null;
    private ?FunctionResource $functionResource = null;
    private ?InfoResource $infoResource = null;
    private ?SearchResource $searchResource = null;
    private ?BadgeResource $badgeResource = null;
    private ?AllMetricsResource $allMetricsResource = null;
    private ?ConfigResource $configResource = null;
    private ?StreamPathResource $streamPathResource = null;
    private ?ClaimResource $claimResource = null;

    /**
     * @param Config $config
     * @param HttpClientInterface|null $httpClient
     * @param LoggerInterface|null $logger
     */
    public function __construct(
        private readonly Config $config,
        ?HttpClientInterface $httpClient = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->connector = new NetdataConnector(
            config: $this->config,
            httpClient: $httpClient ?? new GuzzleHttpClient(
                connectTimeout: $this->config->connectTimeout,
                readTimeout: $this->config->readTimeout,
            ),
            logger: $logger,
        );
    }

    /**
     * Quick factory method.
     *
     * @param string $token
     *
     * @return static
     */
    public static function make(string $token): static
    {
        return new static(
            config: new Config(token: $token),
        );
    }

    /**
     * @return DataResource
     */
    public function data(): DataResource
    {
        return $this->dataResource ??= new DataResource($this->connector);
    }

    /**
     * @return WeightsResource
     */
    public function weights(): WeightsResource
    {
        return $this->weightsResource ??= new WeightsResource($this->connector);
    }

    /**
     * @return ContextResource
     */
    public function contexts(): ContextResource
    {
        return $this->contextResource ??= new ContextResource($this->connector);
    }

    /**
     * @return NodeResource
     */
    public function nodes(): NodeResource
    {
        return $this->nodeResource ??= new NodeResource($this->connector);
    }

    /**
     * @return AlertResource
     */
    public function alerts(): AlertResource
    {
        return $this->alertResource ??= new AlertResource($this->connector);
    }

    /**
     * @return FunctionResource
     */
    public function functions(): FunctionResource
    {
        return $this->functionResource ??= new FunctionResource($this->connector);
    }

    /**
     * @return InfoResource
     */
    public function info(): InfoResource
    {
        return $this->infoResource ??= new InfoResource($this->connector);
    }

    /**
     * @return SearchResource
     */
    public function search(): SearchResource
    {
        return $this->searchResource ??= new SearchResource($this->connector);
    }

    /**
     * @return BadgeResource
     */
    public function badges(): BadgeResource
    {
        return $this->badgeResource ??= new BadgeResource($this->connector);
    }

    /**
     * @return AllMetricsResource
     */
    public function allMetrics(): AllMetricsResource
    {
        return $this->allMetricsResource ??= new AllMetricsResource($this->connector);
    }

    /**
     * @return ConfigResource
     */
    public function config(): ConfigResource
    {
        return $this->configResource ??= new ConfigResource($this->connector);
    }

    /**
     * @return StreamPathResource
     */
    public function streamPath(): StreamPathResource
    {
        return $this->streamPathResource ??= new StreamPathResource($this->connector);
    }

    /**
     * @return ClaimResource
     */
    public function claim(): ClaimResource
    {
        return $this->claimResource ??= new ClaimResource($this->connector);
    }
}

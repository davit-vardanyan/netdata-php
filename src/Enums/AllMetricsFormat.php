<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Enums;

enum AllMetricsFormat: string
{
    case Prometheus = 'prometheus';
    case PrometheusAllHosts = 'prometheus_all_hosts';
    case Json = 'json';
    case Shell = 'shell';
}

<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Enums;

enum WeightsMethod: string
{
    case Ks2 = 'ks2';
    case Volume = 'volume';
    case AnomalyRate = 'anomaly-rate';
}

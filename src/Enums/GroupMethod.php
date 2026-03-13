<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Enums;

enum GroupMethod: string
{
    case Average = 'average';
    case Sum = 'sum';
    case Min = 'min';
    case Max = 'max';
    case IncrementalSum = 'incremental_sum';
    case StandardDeviation = 'stddev';
    case Median = 'median';
    case SingleExponentialSmoothing = 'ses';
    case DoubleExponentialSmoothing = 'des';
    case CountValues = 'countvalues';
}

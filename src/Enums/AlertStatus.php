<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Enums;

enum AlertStatus: string
{
    case Warning = 'warning';
    case Critical = 'critical';
    case Clear = 'clear';
    case Undefined = 'undefined';
    case Uninitialized = 'uninitialized';
}

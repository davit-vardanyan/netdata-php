<?php

declare(strict_types=1);

namespace DavitVardanyan\Netdata\Enums;

enum Format: string
{
    case Json = 'json';
    case Json2 = 'json2';
    case Csv = 'csv';
    case Tsv = 'tsv';
    case Html = 'html';
    case Markdown = 'markdown';
    case Array_ = 'array';
    case Ssv = 'ssv';
    case Datasource = 'datasource';
}

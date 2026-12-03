<?php

namespace App\Enums;

enum ReporterType: string
{
    case Taxpayer = 'taxpayer';
    case Enforcer = 'enforcer';
    case Other = 'other';
}
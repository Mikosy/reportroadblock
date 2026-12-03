<?php

namespace App\Enums;

enum ActorType: string
{
    case Irs = 'irs';
    case Police = 'police';
    case EnforcementAgent = 'enforcement_agent';
    case CivilianUnknown = 'civilian_unknown';
}
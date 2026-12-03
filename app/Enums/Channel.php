<?php

namespace App\Enums;

enum Channel: string
{
    case Call = 'call';
    case Sms = 'sms';
    case Ussd = 'ussd';
    case Whatsapp = 'whatsapp';
    case Web = 'web';
    case Walkin = 'walkin';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Call => 'Call',
            self::Sms => 'SMS',
            self::Ussd => 'USSD',
            self::Whatsapp => 'WhatsApp',
            self::Web => 'Web/App',
            self::Walkin => 'Walk-in',
            self::Other => 'Other',
        };
    }
}
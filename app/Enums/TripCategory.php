<?php

namespace App\Enums;

enum TripCategory: string
{
    //
    case GROUP = 'GROUP';
    case PERSONAL = 'PERSONAL';
    case WEDDING = 'WEDDING';
    case CRUISE = 'CRUISE';

    public function label(): string{
      return match($this){
        self::GROUP => 'GROUP',
        self::PERSONAL => 'PERSONAL',
        self::WEDDING => 'WEDDING',
        self::CRUISE => 'CRUISE',
      };
    }
}

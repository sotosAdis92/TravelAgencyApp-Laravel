<?php

namespace App\Enums;

enum PhysicalCondition: string
{
    //
    case ANY = 'ANY';
    case GOOD = 'GOOD';
    case VERY_GOOD = 'VERY_GOOD';

    public function label(): string{
      return match($this){
        self::ANY => 'ANY',
        self::GOOD => 'GOOD',
        self::VERY_GOOD => 'VERY_GOOD',
      };
    }
}

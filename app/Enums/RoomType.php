<?php

namespace App\Enums;

enum RoomType: string
{
    //
    case SINGLE = 'SINGLE';
    case DOUBLE = 'DOUBLE';
    case TRIPLE = 'TRIPLE';

    public function label(): string{
      return match($this){
        self::SINGLE => 'SINGLE',
        self::DOUBLE => 'DOUBLE',
        self::TRIPLE => 'TRIPLE',
      };
    }
}

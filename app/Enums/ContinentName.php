<?php

namespace App\Enums;

enum ContinentName: string
{
    //
    case EUROPE = 'EUROPE';
    case ASIA = 'ASIA';
    case NORTH_AMERICA_AND_CENTRAL_AMERICA_AND_CARIBBEAN = 'NORTH_AMERICA_AND_CENTRAL_AMERICA_AND_CARIBBEAN';
    case SOUTH_AMERICA = 'SOUTH_AMERICA';
    case OCEANIA = 'OCEANIA';
    case ANTARCTICA = 'ANTARCTICA';
    case AFRICA = 'AFRICA';

    public function label(): string{
      return match($this){
        self::EUROPE => 'EUROPE',
        self::ASIA => 'ASIA',
        self::NORTH_AMERICA_AND_CENTRAL_AMERICA_AND_CARIBBEAN => 'NORTH_AMERICA_AND_CENTRAL_AMERICA_AND_CARIBBEAN',
        self::SOUTH_AMERICA => 'SOUTH_AMERICA',
        self::OCEANIA => 'OCEANIA',
        self::ANTARCTICA => 'ANTARCTICA',
        self::AFRICA => 'AFRICA',
      };
    }
}

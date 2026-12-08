<?php

namespace App\Enums;

enum ActivityKind: string
{
    case BATTLE = 'battle';
    case TRAINING = 'training';
    case LOOT = 'loot';
}

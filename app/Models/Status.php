<?php

namespace App\Models;

enum Status: string
{
    case OPEN = "open";
    case CLOSE = "close";
    case ANALYZING = "analyzing";
}

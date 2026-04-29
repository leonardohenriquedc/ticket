<?php

namespace App\Models;

enum Status: string
{
    case OPEN = "open";
    case CLOSED = "closed";
    case ANALYZING = "analyzing";
}

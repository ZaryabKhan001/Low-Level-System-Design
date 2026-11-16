<?php

namespace Utils;

class TimeUtils
{
    public static function getCurrentTime(): string
    {
        return date('D M d H:i:s Y');
    }
}

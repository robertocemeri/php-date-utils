<?php

namespace RobertoCemeri\DateUtils;

function createDateUtils($timezone = 'local')
{
    return new DateUtils($timezone);
}

function currentDate($format = 'Y-m-d')
{
    return createDateUtils()->currentDate($format);
}

function currentYear()
{
    return createDateUtils()->currentYear();
}

function currentTime($format = 'H:i:s')
{
    return createDateUtils()->currentTime($format);
}

function currentDateTime($format = 'Y-m-d H:i:s')
{
    return createDateUtils()->currentDateTime($format);
}

function timestamp()
{
    return createDateUtils()->timestamp();
}
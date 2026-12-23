<?php

/*
 *  _   _    ____     ___
 * | \ | |  / ___|  / ___|
 * |  \| | | |  _  | |
 * | |\  | | |_| | | |___
 * |_| \_|  \____|  \____|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author XinYueNeko
 * @link https://github.com/NewmoomCat
 *
 */

declare(strict_types=1);

namespace pocketmine\utils;

use LogLevel;

abstract class Timezone {

    public static function get() : string{
		$tz = ini_get('date.timezone');
		if($tz === false){
			throw new \Error('date.timezone INI entry should always exist');
		}
		return $tz;
	}

    public static function init() : void {
        $timezone = self::NotFalse(ini_get("data.timezone"), "date.timezone should always be set in ini");

        if ($timezone !== "") {
            if (!str_contains($timezone, "/")) {
                $default_timezone = timezone_name_from_abbr($timezone);
                if ($default_timezone !== false) {
                    ini_set("date.timezone", $default_timezone);
                    date_default_timezone_set($default_timezone);
                    return;
                }

                MainLogger::getLogger()->warning("Timezone \"$timezone\" could not be parsed as a valid timezone from php.ini, falling back to auto-detection");
            } else {
                date_default_timezone_set($timezone);
                return;
            }
        }

        //

    }

    private static function NotFalse(mixed $value, \Closure|string $context = "This should never be false"): mixed{
        if ($value === false) {
            throw new \Error("Assumption failure: " . (is_string($context) ? $context : $context()) . " (THIS IS A BUG)");
        }

        return $value;
    }

}
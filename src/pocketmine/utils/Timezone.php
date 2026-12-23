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

abstract class Timezone {

    public static function get() : string{
		$tz = ini_get('date.timezone');
		if($tz === false){
			throw new \Error('date.timezone INI entry should always exist');
		}
		return $tz;
	}

    public static function init() : void {

    }

    public function NotFalse() {
        
    }

}
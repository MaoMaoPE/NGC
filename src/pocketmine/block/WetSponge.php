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

namespace pocketmine\block;

class WetSponge extends Solid{

	protected $id = self::WET_SPONGE;

	public function __construct(){
	}
	public function getResistance(){
		return 3;
	}
	public function getHardness(){
		return 0.6;
	}
	public function getName(){
		return "Wet Sponge";
	}
}

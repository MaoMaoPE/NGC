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

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;

class EndTag extends Tag{

	public function getType(){
		return NBT::TAG_End;
	}

	public function read(NBT $nbt, bool $network = false){

	}

	public function write(NBT $nbt, bool $network = false){

	}
}
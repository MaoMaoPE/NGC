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

class RedstoneLamp extends Solid{
	protected $id = self::REDSTONE_LAMP;
	
	public function __construct($meta = 0){
		$this->meta = $meta;
	}

	public function getLightLevel(){
		return 0;
	}

	public function getName() : string{
		return "Redstone Lamp";
	}

	public function turnOn(){
		$this->getLevel()->setBlock($this, new LitRedstoneLamp(), true, true);
		return true;
	}
}

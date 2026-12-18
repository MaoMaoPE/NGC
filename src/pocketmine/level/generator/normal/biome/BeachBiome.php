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

namespace pocketmine\level\generator\normal\biome;

use pocketmine\level\generator\populator\Cactus;
use pocketmine\level\generator\populator\DeadBush;

class BeachBiome extends SandyBiome{

	public function __construct(){
		parent::__construct();

		$this->removePopulator(Cactus::class);
		$this->removePopulator(DeadBush::class);
		
		$this->setElevation(62, 65);
	}

	public function getName() : string{
		return "Beach";
	}
} 
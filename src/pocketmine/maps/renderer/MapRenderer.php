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

namespace pocketmine\maps\renderer;

use pocketmine\maps\MapData;
use pocketmine\Player;

abstract class MapRenderer{

	public function initialize(MapData $mapData) : void{

	}

	/**
	 * Renders a map
	 */
	public abstract function render(MapData $mapData, Player $player) : void;

	public function onMapCreated(Player $player, MapData $mapData) : void{

	}
}

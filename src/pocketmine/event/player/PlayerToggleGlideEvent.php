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

namespace pocketmine\event\player;

use pocketmine\event\Cancellable;
use pocketmine\Player;

class PlayerToggleGlideEvent extends PlayerEvent implements Cancellable{

	public static $handlerList = null;
	/** @var bool */
	protected $isGliding;
	public function __construct(Player $player, $isGliding){
		$this->player = $player;
		$this->isGliding = (bool) $isGliding;
	}
	public function isGliding(){
		return $this->isGliding;
	}

	/**
	 * @return EventName|string
	 */
	public function getName(){
		return "PlayerToggleGlideEvent";
	}

}

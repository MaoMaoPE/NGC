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

use pocketmine\entity\Human;
use pocketmine\event\Cancellable;

class PlayerExperienceChangeEvent extends PlayerEvent implements Cancellable{
	public static $handlerList = null;

	public $progress;
	public $expLevel;

	public function __construct(Human $player, int $expLevel, float $progress){
		$this->progress = $progress;
		$this->expLevel = $expLevel;
		$this->player = $player;
	}

	public function getExpLevel(){
		return $this->expLevel;
	}

	public function setExpLevel($level){
		$this->expLevel = $level;
	}

	public function getProgress(): float{
		return $this->progress;
	}
	
	public function setProgress(float $progress){
		$this->progress = $progress;
	}

	public function getExp(){
		return Human::getLevelXpRequirement($this->expLevel) + $this->progress;
	}

	public function setExp($exp){
		$this->progress = $exp / Human::getLevelXpRequirement($this->expLevel);
	}
}

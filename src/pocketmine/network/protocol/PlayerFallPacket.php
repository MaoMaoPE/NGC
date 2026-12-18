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

namespace pocketmine\network\protocol;

#include <rules/DataPacket.h>


class PlayerFallPacket extends DataPacket{
	const NETWORK_ID = Info::PLAYER_FALL_PACKET;

	public $entityRuntimeId;
	public $fallDistance;
	public $bool1;


	public function decode($protocol){
		if ($protocol > 107) {
			$this->entityRuntimeId = $this->getEntityId();
			$this->fallDistance = $this->getLFloat();
			$this->bool1 = $this->getBool();
		} else {
			$this->fallDistance = $this->getLFloat();
		}
	}

	public function encode($protocol){
		if ($protocol > 107) {
			$this->reset($protocol);
			$this->putEntityId($this->entityRuntimeId);
			$this->putLFloat($this->fallDistance);
			$this->putBool($this->bool1);
		}
	}
}

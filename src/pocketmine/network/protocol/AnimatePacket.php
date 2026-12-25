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


class AnimatePacket extends DataPacket{
	const NETWORK_ID = Info::ANIMATE_PACKET;

	public $action;
	public $eid;
	public $float = 0.0;

	public function decode($protocol){
		if ($protocol > 107) {
			$this->action = $this->getVarInt();
			$this->eid = $this->getEntityUniqueId();
			if (($this->float & 0x80) != 0) {
				$this->float = $this->getLFloat();
			}
		} else {
			$this->action = $this->getVarInt();
			$this->eid = $this->getEntityUniqueId();
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if ($protocol > 107) {
			$this->putVarInt($this->action);
			$this->putEntityUniqueId($this->eid);
			if (($this->float & 0x80) != 0) {
				$this->putLFloat($this->float);
			}
		} else {
			$this->putVarInt($this->action);
			$this->putEntityUniqueId($this->eid);
		}
	}

}

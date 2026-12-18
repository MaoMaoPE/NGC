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

class ShowCreditsPacket extends DataPacket{

	const NETWORK_ID = Info::SHOW_CREDITS_PACKET;

	public $eid;
	public $type;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putEntityId($this->eid);
		$this->putVarInt($this->type);
	}

	/**
	 * @return PacketName|string
	 */
	public function getName(){
		return "ShowCreditsPacket";
	}

}
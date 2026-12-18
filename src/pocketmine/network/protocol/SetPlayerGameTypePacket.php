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


class SetPlayerGameTypePacket extends DataPacket{
	const NETWORK_ID = Info::SET_PLAYER_GAME_TYPE_PACKET;

	public $gamemode;

	public function decode($protocol){
		$this->gamemode = $this->getVarInt();
	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putVarInt($this->gamemode);
	}
}
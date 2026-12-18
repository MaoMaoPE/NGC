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


class PlaySoundPacket extends DataPacket{

	const NETWORK_ID = Info::PLAY_SOUND_PACKET;

	public $unknown;
	public $sound;
	public $x;
	public $y;
	public $z;
	public $unknown1;
	public $unknown2;
	public $volume;
	public $float;

	public function decode($protocol){
		if ($protocol > 107)
			$this->sound = $this->getString();
		else
			$this->unknown = $this->getString();
		$this->getBlockCoords($this->x, $this->y, $this->z); //Not sure if it's BlockCoords
		if ($protocol > 107) {
			$this->volume = $this->getFloat();
			$this->float = $this->getFloat();
		} else {
			$this->unknown1 = $this->getFloat();
			$this->unknown2 = $this->getFloat();
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if ($protocol > 107)
			$this->putString($this->sound);
		else
			$this->putString($this->unknown);
		$this->putBlockCoords($this->x, $this->y, $this->z); //Not sure if it's BlockCoords
		if ($protocol > 107) {
			$this->putFloat($this->volume);
			$this->putFloat($this->float);
		} else {
			$this->putFloat($this->unknown1);
			$this->putFloat($this->unknown2);
		}
	}

}
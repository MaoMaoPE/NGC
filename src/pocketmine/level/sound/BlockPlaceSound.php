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
 
namespace pocketmine\level\sound;

use pocketmine\block\Block;
use pocketmine\network\protocol\LevelSoundEventPacket;

class BlockPlaceSound extends GenericSound{
	protected $data;

	/**
	 * BlockPlaceSound constructor.
	 *
	 * @param Block $b
	 */
	public function __construct(Block $b){
		parent::__construct($b, LevelSoundEventPacket::SOUND_PLACE, 1, $b->getId());
		$this->data = $b->getId();
	}

	public function encode(){
		$pk = new LevelSoundEventPacket;
		$pk->sound = $this->id;
		$pk->pitch = 1;
		$pk->extraData = $this->data;
		list($pk->x, $pk->y, $pk->z) = [$this->x, $this->y, $this->z];

		return $pk;
	}
}
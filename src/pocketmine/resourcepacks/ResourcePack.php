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

namespace pocketmine\resourcepacks;

interface ResourcePack{

	public function getPackName() : string;

	public function getPackId() : string;

	public function getPackSize() : int;

	public function getPackVersion() : string;

	public function getSha256() : string;

	public function getPackChunk(int $start, int $length) : string;
}
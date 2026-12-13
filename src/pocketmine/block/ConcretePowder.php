<?php

/*
 *
 *  _____            _               _____           
 * / ____|          (_)             |  __ \          
 *| |  __  ___ _ __  _ ___ _   _ ___| |__) | __ ___  
 *| | |_ |/ _ \ '_ \| / __| | | / __|  ___/ '__/ _ \ 
 *| |__| |  __/ | | | \__ \ |_| \__ \ |   | | | (_) |
 * \_____|\___|_| |_|_|___/\__, |___/_|   |_|  \___/ 
 *                         __/ |                    
 *                        |___/                     
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author GenisysPro
 * @link https://github.com/GenisysPro/GenisysPro
 *
 *
*/

namespace pocketmine\block;

use pocketmine\item\Item;
use Override;
use pocketmine\item\Tool;
use pocketmine\level\Level;
use pocketmine\Player;

class ConcretePowder extends Fallable {

	protected $id = self::CONCRETE_POWDER;

	/**
	 * ConcretePowder constructor.
	 *
	 * @param int $meta
	 */
	public function __construct($meta = 0){
		$this->meta = $meta;
	}

	/**
	 * @return float
	 */
	public function getHardness(){
		return 0.5;
	}

	/**
	 * @return float
	 */
	public function getResistance(){
		return 2.5;
	}

	/**
	 * @return int
	 */
	public function getToolType(){
		return Tool::TYPE_SHOVEL;
	}

	/**
	 * @return mixed
	 */
	public function getName(){
		static $names = [
			0 => "White Concrete Powder",
			1 => "Orange Concrete Powder",
			2 => "Magenta Concrete Powder",
			3 => "Light Blue Concrete Powder",
			4 => "Yellow Concrete Powder",
			5 => "Lime Concrete Powder",
			6 => "Pink Concrete Powder",
			7 => "Gray Concrete Powder",
			8 => "Silver Concrete Powder",
			9 => "Cyan Concrete Powder",
			10 => "Purple Concrete Powder",
			11 => "Blue Concrete Powder",
			12 => "Brown Concrete Powder",
			13 => "Green Concrete Powder",
			14 => "Red Concrete Powder",
			15 => "Black Concrete Powder",
		];
		return $names[$this->meta & 0x0f];
	}

    public function onUpdate($type) {
        if ($type == Level::BLOCK_UPDATE_NORMAL) {
            parent::onUpdate(Level::BLOCK_UPDATE_NORMAL);

            for ((int) $side = 1; $side <= 5; $side++) {
                $block = $this->getSide($side);
                if ($block->getId() == Block::WATER || $block->getId() == Block::STILL_WATER) {
                    $this->level->setBlock($this, Block::get(Block::CONCRETE, $this->getDamage()), true, true);
                }
            }

            return Level::BLOCK_UPDATE_NORMAL;
        }
        return 0;
    }

    public function place(Item $item, Block $block, Block $target, $face, $fx, $fy, $fz, Player $player = null) {
        (bool) $concrete = false;
        
        for ((int) $side = 1; $side <= 5; $side++) {
            $block = $this->getSide($side);
            if ($block->getId() == Block::WATER || $block->getId() == Block::STILL_WATER) {
                $concrete = true;
                break;
            }
        }

        if ($concrete) {
            $this->level->setBlock($this, Block::get(Block::CONCRETE, $this->getDamage()), true, true);
        } else {
            $this->level->setBlock($this, $this, true, true);
        }

        return true;
    }

}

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

namespace pocketmine\event\inventory;

use pocketmine\event\Cancellable;
use pocketmine\inventory\AnvilInventory;
class AnvilProcessEvent extends InventoryEvent implements Cancellable{

	public static $handlerList = null;
	protected $inventory;
  
	public function __construct(AnvilInventory $inventory){
		parent::__construct($inventory);
    	$this->inventory = $inventory;
	}

   /**
    * @return EventName|string
    */
	public function getName(){
		return "AnvilProcessEvent";
	}
}

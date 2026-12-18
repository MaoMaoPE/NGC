<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____  
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \ 
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/ 
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_| 
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 * 
 *
*/

namespace pocketmine\utils;

abstract class Terminal{
	public static $FORMAT_BOLD = "";
	public static $FORMAT_OBFUSCATED = "";
	public static $FORMAT_ITALIC = "";
	public static $FORMAT_UNDERLINE = "";
	public static $FORMAT_STRIKETHROUGH = "";

	public static $FORMAT_RESET = "";

	public static $COLOR_BLACK = "";
	public static $COLOR_DARK_BLUE = "";
	public static $COLOR_DARK_GREEN = "";
	public static $COLOR_DARK_AQUA = "";
	public static $COLOR_DARK_RED = "";
	public static $COLOR_PURPLE = "";
	public static $COLOR_GOLD = "";
	public static $COLOR_GRAY = "";
	public static $COLOR_DARK_GRAY = "";
	public static $COLOR_BLUE = "";
	public static $COLOR_GREEN = "";
	public static $COLOR_AQUA = "";
	public static $COLOR_RED = "";
	public static $COLOR_LIGHT_PURPLE = "";
	public static $COLOR_YELLOW = "";
	public static $COLOR_WHITE = "";

	private static $formattingCodes = null;

	public static function hasFormattingCodes() {
		if(self::$formattingCodes === null){
			$opts = getopt("", ["enable-ansi", "disable-ansi"]);
			if(isset($opts["disable-ansi"])){
				self::$formattingCodes = false;
			}else{
				self::$formattingCodes = ((Utils::getOS() !== "win" and getenv("TERM") != "" and (!function_exists("posix_ttyname") or !defined("STDOUT") or posix_ttyname(STDOUT) !== false)) or isset($opts["enable-ansi"]));
			}
		}

		return self::$formattingCodes;
	}

	protected static function getFallbackEscapeCodes() {
		self::$FORMAT_BOLD = "\x1b[1m";
		self::$FORMAT_OBFUSCATED = "";
		self::$FORMAT_ITALIC = "\x1b[3m";
		self::$FORMAT_UNDERLINE = "\x1b[4m";
		self::$FORMAT_STRIKETHROUGH = "\x1b[9m";

		self::$FORMAT_RESET = "\x1b[m";

		self::$COLOR_BLACK = "\x1b[38;5;16m";
		self::$COLOR_DARK_BLUE = "\x1b[38;5;19m";
		self::$COLOR_DARK_GREEN = "\x1b[38;5;34m";
		self::$COLOR_DARK_AQUA = "\x1b[38;5;37m";
		self::$COLOR_DARK_RED = "\x1b[38;5;124m";
		self::$COLOR_PURPLE = "\x1b[38;5;127m";
		self::$COLOR_GOLD = "\x1b[38;5;214m";
		self::$COLOR_GRAY = "\x1b[38;5;145m";
		self::$COLOR_DARK_GRAY = "\x1b[38;5;59m";
		self::$COLOR_BLUE = "\x1b[38;5;63m";
		self::$COLOR_GREEN = "\x1b[38;5;83m";
		self::$COLOR_AQUA = "\x1b[38;5;87m";
		self::$COLOR_RED = "\x1b[38;5;203m";
		self::$COLOR_LIGHT_PURPLE = "\x1b[38;5;207m";
		self::$COLOR_YELLOW = "\x1b[38;5;227m";
		self::$COLOR_WHITE = "\x1b[38;5;231m";
	}

	protected static function getEscapeCodes() {
	    self::$FORMAT_BOLD          = "\x1b[1m";
	    self::$FORMAT_OBFUSCATED    = "\x1b[7m";
	    self::$FORMAT_ITALIC        = "\x1b[3m";
	    self::$FORMAT_UNDERLINE     = "\x1b[4m";
	    self::$FORMAT_STRIKETHROUGH = "\x1b[9m";
	    self::$FORMAT_RESET         = "\x1b[0m";

	    $colors = self::detectColorSupport();

    	if ($colors > 8) {
        	self::$COLOR_BLACK        = $colors >= 256 ? "\x1b[38;5;16m"  : "\x1b[30m";
        	self::$COLOR_DARK_BLUE    = $colors >= 256 ? "\x1b[38;5;19m"  : "\x1b[34m";
        	self::$COLOR_DARK_GREEN   = $colors >= 256 ? "\x1b[38;5;34m"  : "\x1b[32m";
        	self::$COLOR_DARK_AQUA    = $colors >= 256 ? "\x1b[38;5;37m"  : "\x1b[36m";
        	self::$COLOR_DARK_RED     = $colors >= 256 ? "\x1b[38;5;124m" : "\x1b[31m";
        	self::$COLOR_PURPLE       = $colors >= 256 ? "\x1b[38;5;127m" : "\x1b[35m";
        	self::$COLOR_GOLD         = $colors >= 256 ? "\x1b[38;5;214m" : "\x1b[33m";
        	self::$COLOR_GRAY         = $colors >= 256 ? "\x1b[38;5;145m" : "\x1b[37m";
        	self::$COLOR_DARK_GRAY    = $colors >= 256 ? "\x1b[38;5;59m"  : "\x1b[30m";
        	self::$COLOR_BLUE         = $colors >= 256 ? "\x1b[38;5;63m"  : "\x1b[94m";
        	self::$COLOR_GREEN        = $colors >= 256 ? "\x1b[38;5;83m"  : "\x1b[92m";
        	self::$COLOR_AQUA         = $colors >= 256 ? "\x1b[38;5;87m"  : "\x1b[96m";
        	self::$COLOR_RED          = $colors >= 256 ? "\x1b[38;5;203m" : "\x1b[91m";
        	self::$COLOR_LIGHT_PURPLE = $colors >= 256 ? "\x1b[38;5;207m" : "\x1b[95m";
        	self::$COLOR_YELLOW       = $colors >= 256 ? "\x1b[38;5;227m" : "\x1b[93m";
        	self::$COLOR_WHITE        = $colors >= 256 ? "\x1b[38;5;231m" : "\x1b[97m";
    	} else {
        	self::$COLOR_BLACK        = self::$COLOR_DARK_GRAY  = "\x1b[30m";
        	self::$COLOR_RED          = self::$COLOR_DARK_RED   = "\x1b[31m";
        	self::$COLOR_GREEN        = self::$COLOR_DARK_GREEN = "\x1b[32m";
        	self::$COLOR_YELLOW       = self::$COLOR_GOLD       = "\x1b[33m";
        	self::$COLOR_BLUE         = self::$COLOR_DARK_BLUE  = "\x1b[34m";
        	self::$COLOR_LIGHT_PURPLE = self::$COLOR_PURPLE     = "\x1b[35m";
        	self::$COLOR_AQUA         = self::$COLOR_DARK_AQUA  = "\x1b[36m";
        	self::$COLOR_GRAY         = self::$COLOR_WHITE      = "\x1b[37m";
    	}
	}

	private static function detectColorSupport() {
    	if (!defined('STDOUT')) {
    	    return 0;
	    }

    	if (function_exists('stream_isatty') && !@stream_isatty(STDOUT)) {
    	    return 0;
	    }

   		$term = (string) getenv('TERM');
   		if ($term === '' || $term === 'dumb') {
   	     	return 0;
 	   	}

    	$colorterm = (string) getenv('COLORTERM');
	    if ($colorterm !== '' || strpos($term, '256color') !== false) {
        	return 256;
    	}

    	// 4. 默认返回基础16色
    	return 16;
	}

	public static function init() {
		if(!self::hasFormattingCodes()){
			return;
		}

		switch(Utils::getOS()){
			case "linux":
			case "mac":
			case "bsd":
				self::getEscapeCodes();
				return;

			case "win":
			case "android":
				self::getFallbackEscapeCodes();
				return;
		}

		//TODO: iOS
	}

}
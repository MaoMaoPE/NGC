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
 */

interface AttachableLogger extends \Logger{

	/**
	 * @param LoggerAttachment $attachment
	 */
	public function addAttachment(\LoggerAttachment $attachment);

	/**
	 * @param LoggerAttachment $attachment
	 */
	public function removeAttachment(\LoggerAttachment $attachment);

	public function removeAttachments();

	/**
	 * @return \LoggerAttachment[]
	 */
	public function getAttachments();
}
#!/bin/sh

PHP_BINARY="php"

while getopts "p:" OPTION 2> /dev/null; do
	case ${OPTION} in
		p)
			PHP_BINARY="$OPTARG"
			;;
	esac
done

function buildGenisysPro() {
	echo -e "\nversion\nms\nstop\n" | "$PHP_BINARY" -dphar.readonly=0 src/pocketmine/PocketMine.php --no-wizard --disable-ansi --disable-readline --debug.level=2
	if ls plugins/GenisysPro/GenisysPro*.phar >/dev/null 2>&1; then
    	echo Server phar created successfully.
	else
    	echo No phar created!
    	exit 1
	fi
}

function buildPocketMine() {
	wgrt -O plugins/DevTools.phar https://github.com/XiGuaM/DevTools/releases/download/1.11.1/DevTools.phar

	echo -e "\nversion\nmakeserver\nstop\n" | "$PHP_BINARY" -dphar.readonly=0 src/pocketmine/PocketMine.php --no-wizard --disable-ansi --disable-readline --debug.level=2
	if ls plugins/DevTools/PocketMine*.phar >/dev/null 2>&1; then
		echo Server phar created successfully.
	else
		echo No phar created!
		exit 1
	fi
}

#buildGenisysPro 目前暂时想不好这个CI怎么改，如果不行就该回去

if [ -f "src/pocketmine/command/defaults/MakeServerCommand.php" ]; then
	buildGenisysPro
else
	buildPocketMine
fi
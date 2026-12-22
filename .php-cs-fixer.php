<?php

$finder = PhpCsFixer\Finder::create()
	->in(__DIR__ . '/src');

return (new PhpCsFixer\Config())
	->setRiskyAllowed(true)
	->setParallelConfig(PhpCsFixer\Runner\Parallel\ParallelConfigFactory::detect())
	->setRules([
		'header_comment' => [
			'comment_type' => 'comment',
			'header' => <<<'EOF'
 _   _    ____     ___ 
| \ | |  / ___|  / ___|
|  \| | | |  _  | |    
| |\  | | |_| | | |___ 
|_| \_|  \____|  \____|

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Lesser General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

@author XinYueNeko
@link https://github.com/NewmoomCat

EOF,
			'location' => 'after_open'
		],
	])
	->setFinder($finder)
	->setIndent("\t")
	->setLineEnding("\n")
	->setUnsupportedPhpVersionAllowed(true);

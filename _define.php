<?php
/**
 * @brief Freelancer, a theme for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Themes
 *
 * @author Philippe aka amalgame and contributors
 *
 * @copyright Philippe Hénaff philippe@dissitou.org
 * @copyright GPL-2.0
 */

if (!defined('DC_RC_PATH')) {
    return;
}

$this->registerModule(
    "Freelancer",                           		// Name
    "A Bootstrap 5 theme for Dotclear",               // Description
    "Philippe aka amalgame and contributors",       // Author
    '1.0',                                     		// Version
    [                                          		// Properties
        'requires'          => [['core', '2.19']], 	// Dependencies
        'standalone_config' => true,
        'type'              => 'theme',
        'tplset' 			=> 'mustek'
    ]
);

<?php
/**
 * @brief Freelancer, a theme for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Themes
 *
 * @author Philippe aka amalgame and contributors
 * @copyright GPL-2.0
 */
$this->registerModule(
    'Freelancer',
    'A Bootstrap 5 theme for Dotclear',
    'Philippe aka amalgame and contributors',
    '4.10',
    [
        'date'        => '2025-11-12T00:00:08+0100',
        'requires'    => [['core', '2.36']],
        'standalone_config' => true,
        'type'              => 'theme',
        'tplset'            => 'mustek',
        'overload'          => true,
    ]
);

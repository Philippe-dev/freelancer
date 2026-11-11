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
if (isset($this) && is_object($this) && method_exists($this, 'registerModule') && isset($this->id) && is_string($this->id)) {
    $this->registerModule(
        'Freelancer',
        'A Bootstrap 5 theme for Dotclear',
        'Philippe aka amalgame and contributors',
        '5.3',
        [
            'date'              => '2026-11-11T00:00:08+0100',
            'requires'          => [['core', '2.40']],
            'standalone_config' => true,
            'type'              => 'theme',
            'tplset'            => 'mustek',
            'overload'          => true,
        ]
    );
}

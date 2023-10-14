<?php
/**
 * @file
 * @brief 		The module backend helper resource
 * @ingroup 	freelancer
 *
 * @package 	Dotclear
 *
 * @copyright 	Olivier Meunier & Association Dotclear
 * @copyright 	GPL-2.0-only
 */

declare(strict_types=1);

namespace Dotclear\Theme\freelancer;

use Dotclear\App;

App::backend()->resources()->set('help', 'freelancer', __DIR__ . '/help/help.html');

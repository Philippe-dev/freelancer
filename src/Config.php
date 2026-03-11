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
declare(strict_types=1);

namespace Dotclear\Theme\freelancer;

use Dotclear\App;
use Dotclear\Helper\Process\TraitProcess;
use Dotclear\Helper\Html\Form\Button;
use Dotclear\Helper\Html\Form\Color;
use Dotclear\Helper\Html\Form\Fieldset;
use Dotclear\Helper\Html\Form\Form;
use Dotclear\Helper\Html\Form\Hidden;
use Dotclear\Helper\Html\Form\Img;
use Dotclear\Helper\Html\Form\Input;
use Dotclear\Helper\Html\Form\Label;
use Dotclear\Helper\Html\Form\Legend;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Submit;
use Dotclear\Helper\Html\Form\Text;
use Dotclear\Helper\Html\Html;
use Exception;

class Config
{
    use TraitProcess;

    public static function init(): bool
    {
        // limit to backend permissions
        if (!self::status(My::checkContext(My::CONFIG))) {
            return false;
        }

        My::l10n('admin');

        App::backend()->standalone_config = (bool) App::themes()->moduleInfo(App::blog()->settings->system->theme, 'standalone_config');

        // Load contextual help
        App::themes()->loadModuleL10Nresources(My::id(), App::lang()->getLang());

        App::backend()->default_image_url = My::fileURL('/img/home.png');

        $style = App::blog()->settings->themes->get(App::blog()->settings->system->theme . '_style');
        $style = $style ? (unserialize($style) ?: []) : [];

        if (!is_array($style)) {
            $style = [];
        }

        if (!isset($style['main_color'])) {
            $style['main_color'] = '#1abc9c';
        }

        if (!isset($style['user_image']) || empty($style['user_image'])) {
            $style['user_image'] = App::backend()->default_image_url;
        }

        App::backend()->style     = $style;
        App::backend()->theme_url = My::fileURL('');

        return self::status();
    }

    /**
     * Processes the request(s).
     */
    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        if (!empty($_POST)) {
            try {
                // HTML
                $style = [];
                if (!empty($_POST['user_image'])) {
                    $style['user_image'] = $_POST['user_image'];
                } else {
                    $style['user_image'] = App::backend()->default_image_url;
                }

                $style['main_color'] = $_POST['main_color'];

                App::backend()->style = $style;

                App::blog()->settings->themes->put(App::blog()->settings->system->theme . '_style', serialize(App::backend()->style));

                // Blog refresh
                App::blog()->triggerBlog();

                // Template cache reset
                App::cache()->emptyTemplatesCache();

                App::backend()->notices()->addSuccessNotice(__('Theme configuration upgraded.'));
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        return true;
    }

    /**
     * Renders the page.
     */
    public static function render(): void
    {
        if (!self::status()) {
            return;
        }

        echo
        (new Form('theme_presentation'))
        ->action(App::backend()->url()->get('admin.blog.theme', ['conf' => '1', 'conf_tab' => 'presentation']) . '#presentation')
        ->method('post')
        ->fields([
            (new Fieldset())
                ->class('fieldset')
                ->legend((new Legend(__('Profile image'))))
                ->fields([
                    (new Para())->items([
                        (new Img('user_image_src'))
                            ->id('user_image_src')
                            ->class('img-profile')
                            ->src(App::backend()->style['user_image'])
                            ->alt(__('Image URL:'))
                            ->title('')
                            ->width(240)
                            ->height(160),
                    ]),
                    (new Para())->items([
                        (new Button('user_image_selector', __('Change')))
                            ->type('button')
                            ->id('user_image_selector'),
                        (new Text('span', ' ')),
                        (new Button('user_image_reset', __('Reset')))
                            ->class('delete')
                            ->type('button')
                            ->id('user_image_reset'),
                    ]),
                    (new Hidden('user_image'))
                    ->value(App::backend()->style['user_image']),
                ]),

            (new Fieldset())->class('fieldset')
                ->legend((new Legend(__('Colors'))))
                ->fields([
                    (new Para())->class('classic')
                    ->items([
                        (new Label(__('Main color:'), Label::INSIDE_LABEL_BEFORE))->for('main_color'),
                        (new Color('main_color'))
                        ->size(30)
                        ->maxlength(255)
                        ->value(App::backend()->style['main_color']),
                    ]),
                ]),
            (new Para())->items([
                (new Input('base_url'))
                    ->type('hidden')
                    ->value(App::blog()->url()),
                (new Input('theme-url'))
                    ->type('hidden')
                    ->value(My::fileURL('')),
                (new Input('change-button-id'))
                    ->type('hidden')
                    ->value(''),
                (new Input('conf_tab'))
                    ->id('conf_tab_presentation')
                    ->type('hidden')
                    ->value('presentation'),
            ]),
            (new Para())->items([
                (new Submit(['presentation'], __('Save presentation'))),
                App::nonce()->formNonce(),

            ]),
        ])

        ->render();

        App::backend()->page()->helpBlock('freelancer');
    }
}

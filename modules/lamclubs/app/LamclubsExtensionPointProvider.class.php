<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 01 18
 */

class LamclubsExtensionPointProvider extends ItemsModuleExtensionPointProvider
{
    public function __construct()
    {
        parent::__construct('lamclubs');
    }

    public function home_page(): mixed
    {
        return new DefaultHomePageDisplay($this->get_id(), LamclubsHomeController::get_view());
    }

    public function url_mappings(): mixed
    {
        return new UrlMappings(array(new DispatcherUrlMapping('/lamclubs/index.php')));
    }

    public function user(): mixed
    {
        return false;
    }

    public function search(): mixed
    {
        return false;
    }
}
?>

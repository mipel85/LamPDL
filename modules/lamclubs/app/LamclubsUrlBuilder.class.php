<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 01 18
 */

class LamclubsUrlBuilder
{
    private static string $dispatcher = '/lamclubs';

    /**
     * @return Url
     */
    public static function configuration(): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/admin/config');
    }

    /**
     * @return Url
     */
    public static function add(): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/add/');
    }

    /**
     * @return Url
     */
    public static function edit(int $club_id): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $club_id . '/edit/');
    }

    /**
     * @return Url
     */
    public static function delete(int $club_id): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $club_id . '/delete/?token=' . AppContext::get_session()->get_token());
    }

    /**
     * @return Url
     */
    public static function visit_item(int $id): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/visit/' . $id);
    }

    /**
     * @return Url
     */
    public static function home(): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/');
    }
}
?>

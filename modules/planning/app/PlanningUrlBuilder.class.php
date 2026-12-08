<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2020 01 18
 */

class PlanningUrlBuilder
{
    const DEFAULT_SORT_FIELD = 'date';
    const DEFAULT_SORT_MODE = 'desc';

    private static string $dispatcher = '/planning';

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
    public static function manage_items(): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/manage/');
    }

    /**
     * @return Url
     */
    public static function display(int $id_category, string $rewrited_name_category, int $item_id, string $rewrited_link): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id_category . '-' . $rewrited_name_category . '/' . $item_id . '-' . $rewrited_link . '/');
    }

    /**
     * @return Url
     */
    public static function display_pending_items(int $page = 1): Url
    {
        $page = $page !== 1 ? $page . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/pending/' . $page);
    }

    public static function display_member_items(int $user_id, int $page = 1): Url
    {
        $page = $page !== 1 ? $page . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/member/' . $user_id . '/' . $page);
    }

    public static function add_item(?int $id_category = null): Url
    {
        $id_category = !empty($id_category) ? $id_category . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/add/' . $id_category);
    }

    /**
     * @return Url
     */
    public static function edit_item(int $id): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/edit/');
    }

    /**
     * @return Url
     */
    public static function delete_item(int $id): Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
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

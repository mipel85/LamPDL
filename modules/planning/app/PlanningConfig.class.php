<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2020 01 18
 */

class PlanningConfig extends AbstractConfigData
{
    const AUTHORIZATIONS = 'authorizations';

    public function is_googlemaps_available(): bool
    {
        return ModulesManager::is_module_installed('GoogleMaps') && ModulesManager::is_module_activated('GoogleMaps') && GoogleMapsConfig::load()->get_api_key();
    }

    /**
     * @method Get authorizations
     */
    public function get_authorizations(): array
    {
        return $this->get_property(self::AUTHORIZATIONS);
    }

    /**
     * @method Set authorizations
     * @params string[] $array Array of authorizations
     */
    public function set_authorizations(Array $authorizations): void
    {
        $this->set_property(self::AUTHORIZATIONS, $authorizations);
    }

    /**
     * @method Get default values.
     */
    public function get_default_values(): array
    {
        return array(
          self::AUTHORIZATIONS => array('r-1' => 1, 'r0' => 5, 'r1' => 15)
        );
    }

    /**
     * @method Load planning configuration.
     * @return PlanningConfig
     */
    public static function load(): self
    {
        return ConfigManager::load(__CLASS__, 'planning', 'config');
    }

    /**
     * @method Saves the planning configuration in the database. It becomes persistent.
     */
    public static function save(): void
    {
        ConfigManager::save('planning', self::load(), 'config');
    }
}
?>

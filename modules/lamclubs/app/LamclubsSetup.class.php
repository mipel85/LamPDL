<?php
/**
 * @copyright   &copy; 2005-2025 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 12 11
 */

class LamclubsSetup extends DefaultModuleSetup
{
    public static string $lamclubs_table;
    
    private static string $votre_club = 'Votre Club';

    public static function __static(): void
    {
        self::$lamclubs_table = PREFIX . 'lamclubs';
    }

    public function upgrade(string $installed_version): mixed
    {
        return '6.0.0';
    }

    public function install(): void
    {
        $this->drop_tables();
        $this->create_tables();
        $this->insert_data();
    }

    public function uninstall(): void
    {
        $this->drop_tables();
        ConfigManager::delete('lamclubs', 'config');
        CacheManager::invalidate('module', 'lamclubs');
    }

    private function drop_tables(): void
    {
        PersistenceContext::get_dbms_utils()->drop(array(self::$lamclubs_table));
    }

    private function create_tables(): void
    {
        $this->create_lamclubs_table();
    }

    private function create_lamclubs_table(): void
    {
        $fields = array(
            'club_id'     => array('type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1),
            'name'        => array('type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"),
            'ffam_nb'     => array('type' => 'string', 'length' => 4, 'notnull' => 1, 'default' => "''"),
            'department'  => array('type' => 'integer', 'length' => 3, 'notnull' => 1, 'default' => 0),
            'website_url' => array('type' => 'string', 'length' => 255, 'notnull' => 0, 'default' => "''")
        );
        $options = array(
            'primary' => array('club_id'),
            'indexes' => array(
              'name' => array('type' => 'fulltext', 'fields' => 'name')
            )
        );
        PersistenceContext::get_dbms_utils()->create_table(self::$lamclubs_table, $fields, $options);
    }

    private function insert_data(): void
    {
        $clubs_choices = array();
        $file = PATH_TO_ROOT . '/modules/lamclubs/data/lamclubs.csv';
        if (($handle = fopen($file, 'r')) !== FALSE)
        {
            while(($data = fgetcsv($handle, 1000, ';', '"', '\\')) !== FALSE)
            {
                PersistenceContext::get_querier()->insert(self::$lamclubs_table, array(
                    'club_id'     => $data[0],
                    'name'        => $data[1],
                    'ffam_nb'     => $data[2],
                    'department'  => $data[3],
                    'website_url' => $data[4]
                ));

                // Même format que les listes créées dans l'administration : "ffam_nb - département - nom"
                $title = $data[2] . ' - ' . $data[3] . ' - ' . $data[1];
                $clubs_choices[preg_replace('/\s+/u', '', $title)] = array('is_default' => false, 'title' => addslashes($title));
            }
            fclose($handle);
        }else
        {
            echo '<div class="message-helper bgc-full error">Erreur lors de l\'ouverture du fichier CSV.</div>';
        }

        $this->create_member_extended_field($clubs_choices);
    }

    private function create_member_extended_field(array $clubs_choices): void
    {
        $extended_field = new ExtendedField();
        $extended_field->set_name(self::$votre_club);
        $extended_field->set_field_name('f_votre_club');
        $extended_field->set_field_type('MemberSimpleSelectExtendedField');
        $extended_field->set_possible_values($clubs_choices);
        $extended_field->set_is_required(true);
        $extended_field->set_display(true);
        $extended_field->set_is_freeze(false);
        ExtendedFieldsService::add($extended_field);
    }
}
?>

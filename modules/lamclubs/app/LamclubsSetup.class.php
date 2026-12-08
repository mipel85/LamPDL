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
    public static string $lamclubs_recipient_email_table;
    
    private static string $votre_club = 'Votre Club';

    public static function __static(): void
    {
        self::$lamclubs_table = PREFIX . 'lamclubs';
        self::$lamclubs_recipient_email_table = PREFIX . 'lamclubs_recipient_email';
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
        PersistenceContext::get_dbms_utils()->drop(array(self::$lamclubs_table, self::$lamclubs_recipient_email_table));
    }

    private function create_tables(): void
    {
        $this->create_lamclubs_table();
        $this->create_recipient_email_table();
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

    // Destinataires des mails de planning et financial ; département 0 = destinataires de toutes les demandes
    private function create_recipient_email_table(): void
    {
        $fields = array(
            'id'              => array('type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1),
            'recipient_name'  => array('type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"),
            'recipient_email' => array('type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"),
            'recipient_dept'  => array('type' => 'integer', 'length' => 3, 'notnull' => 1, 'default' => 0),
            'recipient_role'  => array('type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''")
        );
        $options = array(
            'primary' => array('id')
        );
        PersistenceContext::get_dbms_utils()->create_table(self::$lamclubs_recipient_email_table, $fields, $options);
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

        $this->create_member_extended_fields($clubs_choices);
        $this->insert_recipient_email_data();
    }

    // Le CSV contient des adresses personnelles : il peut être absent, la table reste alors vide
    private function insert_recipient_email_data(): void
    {
        $file = PATH_TO_ROOT . '/modules/lamclubs/data/lamclubs_recipient_email.csv';
        if (is_file($file) && ($handle = fopen($file, 'r')) !== FALSE)
        {
            while(($data = fgetcsv($handle, 1000, ';', '"', '\\')) !== FALSE)
            {
                if (count($data) < 5)
                    continue; // ligne vide ou incomplète

                PersistenceContext::get_querier()->insert(self::$lamclubs_recipient_email_table, array(
                    'id'              => (int)$data[0],
                    'recipient_name'  => $data[1],
                    'recipient_email' => trim($data[2]),
                    'recipient_dept'  => (int)$data[3],
                    'recipient_role'  => $data[4]
                ));
            }
            fclose($handle);
        }
    }

    private function create_member_extended_fields(array $clubs_choices): void
    {
        $yes_no_choices = array(
            'Oui' => array('is_default' => false, 'title' => 'Oui'),
            'Non' => array('is_default' => false, 'title' => 'Non')
        );

        // L'ordre des appels donne l'ordre d'affichage des champs
        $this->add_member_extended_field(self::$votre_club, 'f_votre_club', 'MemberSimpleSelectExtendedField', array(
            'description' => 'Choisir votre Club dans la liste déroulante',
            'choices'     => $clubs_choices,
            'required'    => true
        ));
        $this->add_member_extended_field('Dirigeant de Club', 'f_dirigeant_de_club', 'MemberSimpleChoiceExtendedField', array(
            'description' => 'Cochez oui si vous êtes désigné comme dirigeant par votre Club. Cette option sera validée après vérification de votre licence par l\'administrateur.',
            'choices'     => $yes_no_choices,
            'required'    => true
        ));
        $this->add_member_extended_field('Votre nom', 'f_votre_nom', 'MemberShortTextExtendedField', array(
            'required'    => true
        ));
        $this->add_member_extended_field('Numéro de licence', 'f_numrodelicence', 'MemberShortTextExtendedField', array(
            'description' => 'Votre numéro de licence FFAM.',
            'required'    => true,
            'regex'       => '1' // chiffres uniquement
        ));
        // Champ du noyau : créé ici avant lui (les modules sont installés en premier), pour avoir notre description
        $this->add_member_extended_field('Site internet', 'user_website', 'MemberShortTextExtendedField', array(
            'description' => 'Vous pouvez renseigner l\'adresse du site de votre club si vous le souhaitez.',
            'regex'       => '5', // adresse web
            'freeze'      => true
        ));
    }

    private function add_member_extended_field(string $name, string $field_name, string $field_type, array $options = array()): void
    {
        $extended_field = new ExtendedField();
        $extended_field->set_name($name);
        $extended_field->set_field_name($field_name);
        $extended_field->set_field_type($field_type);
        $extended_field->set_description($options['description'] ?? '');
        $extended_field->set_possible_values($options['choices'] ?? array());
        $extended_field->set_regex($options['regex'] ?? '0');
        $extended_field->set_is_required($options['required'] ?? false);
        $extended_field->set_display(true);
        $extended_field->set_is_freeze($options['freeze'] ?? false);
        ExtendedFieldsService::add($extended_field);
    }
}
?>

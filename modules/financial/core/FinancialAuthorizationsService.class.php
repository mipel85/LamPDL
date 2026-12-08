<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 01 18
 */

class FinancialAuthorizationsService
{
    const READ_AUTHORIZATIONS = 1;
    const WRITE_AUTHORIZATIONS = 2;
    const CONTRIBUTION_AUTHORIZATIONS = 4;
    const MODERATION_AUTHORIZATIONS = 8;

    public static function check_authorizations(): self
    {
        $instance = new self();
        return $instance;
    }

    public function read(): bool
    {
        return $this->is_authorized(self::READ_AUTHORIZATIONS);
    }

    public function write(): bool
    {
        return $this->is_authorized(self::WRITE_AUTHORIZATIONS);
    }

    public function contribution(): bool
    {
        return $this->is_authorized(self::CONTRIBUTION_AUTHORIZATIONS);
    }

    public function moderation(): bool
    {
        return $this->is_authorized(self::MODERATION_AUTHORIZATIONS);
    }

    private function is_authorized(int $bit): bool
    {
        return AppContext::get_current_user()->check_auth(FinancialConfig::load()->get_authorizations(), $bit);
    }
}
?>

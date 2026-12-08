<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2024 01 18
 */

class LamclubsItem
{
    private ?int $club_id = null;
    private string $name = '';
    private string $ffam_nb = '';
    private int $department = 0;
    private ?Url $website_url = null;

    public function get_club_id(): ?int
    {
        return $this->club_id;
    }

    public function set_club_id(int $club_id): void
    {
        $this->club_id = $club_id;
    }

    public function get_name(): string
    {
        return $this->name;
    }

    public function set_name(string $name): void
    {
        $this->name = $name;
    }

    public function get_ffam_nb(): string
    {
        return $this->ffam_nb;
    }

    public function set_ffam_nb(string $ffam_nb): void
    {
        $this->ffam_nb = $ffam_nb;
    }

    public function get_department(): int
    {
        return $this->department;
    }

    public function set_department(int $department): void
    {
        $this->department = $department;
    }

    public function get_website_url(): Url
    {
        if (!$this->website_url instanceof Url) return new Url('');
        return $this->website_url;
    }

    public function set_website_url(Url $website_url): void
    {
        $this->website_url = $website_url;
    }

    public function is_authorized_to_add(): bool
    {
        return LamclubsAuthorizationsService::check_authorizations()->write();
    }

    public function is_authorized_to_edit(): bool
    {
        return LamclubsAuthorizationsService::check_authorizations()->moderation() || LamclubsAuthorizationsService::check_authorizations()->write();
    }

    public function is_authorized_to_delete(): bool
    {
        return LamclubsAuthorizationsService::check_authorizations()->moderation() || LamclubsAuthorizationsService::check_authorizations()->write();
    }

    public function get_properties(): array
    {
        return array(
            'club_id'     => $this->get_club_id(),
            'name'        => $this->get_name(),
            'ffam_nb'     => $this->get_ffam_nb(),
            'department'  => $this->get_department(),
            'website_url' => $this->get_website_url()->absolute()
        );
    }

    public function set_properties(array $properties): void
    {
        $this->club_id = (int)$properties['club_id'];
        $this->name = (string)$properties['name'];
        $this->ffam_nb = (string)$properties['ffam_nb'];
        $this->department = (int)$properties['department'];
        $this->website_url = new Url((string)$properties['website_url']);
    }

    public function get_item_url(): string
    {
        return LamclubsUrlBuilder::home()->rel();
    }
}
?>

<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2020 01 18
 */
class FinancialRequestItem
{
    private ?int $id = null;
    private int $budget_id = 0;
    private string $request_type = '';
    private string $rewrited_type = '';
    private ?User $author_user = null;
    private string $sender_name = '';
    private string $sender_email = '';
    private string $request_description = '';
    private ?int $lamclubs_id = null;
    private ?Date $event_date = null;
    private ?Date $creation_date = null;
    private ?int $estimate_amount = null;
    private ?Url $invoice_url = null;
    private ?float $amount_paid = null;
    private int $agreement = 0;
    private ?Date $agreement_date = null;
   
    const PENDING = 1;
    const ONGOING = 2;
    const REJECTED = 3;
    const ACCEPTED = 4;

    public function set_id(int $id): void
    {
        $this->id = $id;
    }

    public function get_id(): ?int
    {
        return $this->id;
    }

    public function set_budget_id(int $budget_id): void
    {
        $this->budget_id = $budget_id;
    }

    public function get_budget_id(): int
    {
        return $this->budget_id;
    }

    public function set_request_type(string $request_type): void
    {
        $this->request_type = $request_type;
    }

    public function get_request_type(): string
    {
        return $this->request_type;
    }

    public function set_rewrited_type(string $rewrited_type): void
    {
        $this->rewrited_type = $rewrited_type;
    }

    public function get_rewrited_type(): string
    {
        return $this->rewrited_type;
    }

    public function set_author_user(User $author): void
    {
        $this->author_user = $author;
    }

    public function get_author_user(): ?User
    {
        return $this->author_user;
    }

    public function set_sender_name(string $sender_name): void
    {
        $this->sender_name = $sender_name;
    }

    public function get_sender_name(): string
    {
        return $this->sender_name;
    }

    public function set_sender_email(string $sender_email): void
    {
        $this->sender_email = $sender_email;
    }

    public function get_sender_email(): string
    {
        return $this->sender_email;
    }

    public function set_request_description(string $request_description): void
    {
        $this->request_description = $request_description;
    }

    public function get_request_description(): string
    {
        return $this->request_description;
    }

    public function set_lamclubs_id(int $lamclubs_id): void
    {
        $this->lamclubs_id = $lamclubs_id;
    }

    public function get_lamclubs_id(): ?int
    {
        return $this->lamclubs_id;
    }

    public function get_estimate_amount(): ?int
    {
        return $this->estimate_amount;
    }

    public function set_estimate_amount(int $estimate_amount): void
    {
        $this->estimate_amount = $estimate_amount;
    }

    public function get_invoice_url(): Url
    {
        if (!$this->invoice_url instanceof Url) return new Url('');

        return $this->invoice_url;
    }

    public function set_invoice_url(Url $invoice_url): void
    {
        $this->invoice_url = $invoice_url;
    }

    public function set_event_date(Date $event_date): void
    {
        $this->event_date = $event_date;
    }

    public function get_event_date(): ?Date
    {
        return $this->event_date;
    }

    public function set_creation_date(Date $creation_date): void
    {
        $this->creation_date = $creation_date;
    }

    public function get_creation_date(): ?Date
    {
        return $this->creation_date;
    }

    public function set_amount_paid(float $amount_paid): void
    {
        $this->amount_paid = $amount_paid;
    }

    public function get_amount_paid(): ?float
    {
        return $this->amount_paid;
    }

    public function set_agreement_state(int $agreement): void
    {
        $this->agreement = $agreement;
    }

    public function get_agreement_state(): int
    {
        return $this->agreement;
    }

    public function set_agreement_date(Date $agreement_date): void
    {
        $this->agreement_date = $agreement_date;
    }

    public function get_agreement_date(): ?Date
    {
        return $this->agreement_date;
    }

    public function has_agreement_date(): bool
    {
        return $this->agreement_date !== null && $this->agreement_date > $this->creation_date;
    }

    public function get_status(): string
    {
        switch($this->agreement) {
            case self::PENDING:
                return LangLoader::get_message('financial.status.pending', 'common', 'financial');
                break;
            case self::ONGOING:
                return LangLoader::get_message('financial.status.ongoing', 'common', 'financial');
                break;
            case self::REJECTED:
                return LangLoader::get_message('financial.status.rejected', 'common', 'financial');
                break;
            case self::ACCEPTED:
                return LangLoader::get_message('financial.status.accepted', 'common', 'financial');
                break;
        } return '';
    }

    public function is_authorized_to_add(): bool
    {
        return FinancialAuthorizationsService::check_authorizations()->write() || FinancialAuthorizationsService::check_authorizations()->contribution();
    }

    public function is_authorized_to_edit(): bool
    {
        return FinancialAuthorizationsService::check_authorizations()->moderation() || ((FinancialAuthorizationsService::check_authorizations()->write() || (FinancialAuthorizationsService::check_authorizations()->contribution())) && $this->get_author_user()->get_id() == AppContext::get_current_user()->get_id() && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL));
    }

    public function is_authorized_to_delete(): bool
    {
        return FinancialAuthorizationsService::check_authorizations()->moderation() || ((FinancialAuthorizationsService::check_authorizations()->write() || (FinancialAuthorizationsService::check_authorizations()->contribution())) && $this->get_author_user()->get_id() == AppContext::get_current_user()->get_id() && AppContext::get_current_user()->check_level(User::MEMBER_LEVEL));
    }

    public function get_properties(): array
    {
        return array(
            'id'                  => $this->get_id(),
            'budget_id'           => $this->get_budget_id(),
            'request_type'        => $this->get_request_type(),
            'rewrited_type'       => $this->get_rewrited_type(),
            'author_user_id'      => $this->get_author_user()->get_id(),
            'sender_name'         => $this->get_sender_name(),
            'sender_email'        => $this->get_sender_email(),
            'request_description' => $this->get_request_description(),
            'lamclubs_id'         => $this->get_lamclubs_id(),
            'event_date'          => $this->get_event_date()->get_timestamp(),
            'creation_date'       => $this->get_creation_date()->get_timestamp(),
            'estimate_amount'     => $this->get_estimate_amount() ?? 0,
            'invoice_url'         => $this->get_invoice_url()->relative(),
            'amount_paid'         => $this->get_amount_paid(),
            'agreement'           => $this->get_agreement_state(),
            'agreement_date'      => $this->get_agreement_date() !== null ? $this->get_agreement_date()->get_timestamp() : 0
        );
    }

    public function set_properties(array $properties): void
    {
        $this->id = (int)$properties['id'];
        $this->budget_id = (int)$properties['budget_id'];
        $this->request_type = (string)$properties['request_type'];
        $this->rewrited_type = (string)$properties['rewrited_type'];
        $this->sender_email = (string)$properties['sender_email'];
        $this->sender_name = (string)$properties['sender_name'];
        $this->request_description = (string)$properties['request_description'];
        $this->lamclubs_id = (int)$properties['lamclubs_id'];
        $this->event_date = new Date($properties['event_date'], Timezone::SERVER_TIMEZONE);
        $this->creation_date = new Date($properties['creation_date'], Timezone::SERVER_TIMEZONE);
        $this->estimate_amount = (int)($properties['estimate_amount'] ?? 0);
        $this->invoice_url = new Url((string)$properties['invoice_url']);
        $this->amount_paid = $properties['amount_paid'] !== null ? (float)$properties['amount_paid'] : null;
        $this->agreement = (int)$properties['agreement'];
        $this->agreement_date = new Date($properties['agreement_date'], Timezone::SERVER_TIMEZONE);

        $user = new User();
        if (!empty($properties['user_id'])) $user->set_properties($properties);
        else $user->init_visitor_user();

        $this->set_author_user($user);
    }

    public function init_default_properties(): void
    {
        $user = AppContext::get_current_user();
        $this->lamclubs_id = $this->is_authorized_to_add() ? LamclubsService::get_user_club(AppContext::get_current_user()->get_id()) : null;
        $this->author_user = $user;
        $this->sender_name = $user->get_display_name();
        $this->sender_email = $user->get_email();
        $this->event_date = new Date();
        $this->creation_date = new Date();
    }

    public function get_item_url(): string
    {
        return FinancialUrlBuilder::display_pending_items()->rel();
    }
}
?>

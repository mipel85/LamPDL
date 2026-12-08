<?php
/**
 * @copyright   &copy; 2005-2023 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 08
 * @since       PHPBoost 6.0 - 2020 01 18
 */

class FinancialBudgetItem
{
    private ?int $id = null;
    private string $budget_domain = '';
    private string $budget_type = '';
    private string $budget_description = '';
    private ?int $fiscal_year = null;
    private ?int $annual_amount = null;
    private ?float $real_amount = null;
    private ?int $temp_amount = null;
    private string $unit_amount = '';
    private ?int $max_amount = null;
    private ?int $quantity = null;
    private ?int $temp_quantity = null;
    private ?int $real_quantity = null;
    private int $use_dl = 0;
    private int $bill_needed = 0;

    public function set_id(int $id): void
    {
        $this->id = $id;
    }

    public function get_id(): ?int
    {
        return $this->id;
    }

    public function set_budget_domain(string $budget_domain): void
    {
        $this->budget_domain = $budget_domain;
    }

    public function get_budget_domain(): string
    {
        return $this->budget_domain;
    }

    public function set_budget_type(string $budget_type): void
    {
        $this->budget_type = $budget_type;
    }

    public function get_budget_type(): string
    {
        return $this->budget_type;
    }

    public function get_budget_description(): string
    {
        return $this->budget_description;
    }

    public function set_budget_description(string $budget_description): void
    {
        $this->budget_description = $budget_description;
    }

    public function get_fiscal_year(): ?int
    {
        return $this->fiscal_year;
    }

    public function set_fiscal_year(int $fiscal_year): void
    {
        $this->fiscal_year = $fiscal_year;
    }

    public function get_annual_amount(): ?int
    {
        return $this->annual_amount;
    }

    public function set_annual_amount(int $annual_amount): void
    {
        $this->annual_amount = $annual_amount;
    }

    public function get_real_amount(): ?float
    {
        return $this->real_amount;
    }

    public function set_real_amount(float $real_amount): void
    {
        $this->real_amount = $real_amount;
    }

    public function get_temp_amount(): ?int
    {
        return $this->temp_amount;
    }

    public function set_temp_amount(int $temp_amount): void
    {
        $this->temp_amount = $temp_amount;
    }

    public function get_unit_amount(): string
    {
        return $this->unit_amount;
    }

    public function set_unit_amount(string $unit_amount): void
    {
        $this->unit_amount = $unit_amount;
    }

    public function get_max_amount(): ?int
    {
        return $this->max_amount;
    }

    public function set_max_amount(int $max_amount): void
    {
        $this->max_amount = $max_amount;
    }

    public function set_quantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function get_quantity(): ?int
    {
        return $this->quantity;
    }

    public function set_temp_quantity(int $temp_quantity): void
    {
        $this->temp_quantity = $temp_quantity;
    }

    public function get_temp_quantity(): ?int
    {
        return $this->temp_quantity;
    }

    public function set_real_quantity(int $real_quantity): void
    {
        $this->real_quantity = $real_quantity;
    }

    public function get_real_quantity(): ?int
    {
        return $this->real_quantity;
    }

    public function set_use_dl(int $use_dl): void
    {
        $this->use_dl = $use_dl;
    }

    public function get_use_dl(): int
    {
        return $this->use_dl;
    }

    public function set_bill_needed(int $bill_needed): void
    {
        $this->bill_needed = $bill_needed;
    }

    public function get_bill_needed(): int
    {
        return $this->bill_needed;
    }

    public function is_authorized_to_add(): bool
    {
        return FinancialAuthorizationsService::check_authorizations()->write();
    }

    public function is_authorized_to_edit(): bool
    {
        return FinancialAuthorizationsService::check_authorizations()->moderation();
    }

    public function is_authorized_to_delete(): bool
    {
        return FinancialAuthorizationsService::check_authorizations()->moderation();
    }

    public function get_budget_url(): string
    {
        return FinancialUrlBuilder::home()->rel();
    }

    public function get_properties(): array
    {
        return array(
            'id'                 => $this->get_id(),
            'budget_domain'      => $this->get_budget_domain(),
            'budget_type'        => $this->get_budget_type(),
            'budget_description' => $this->get_budget_description(),
            'fiscal_year'        => $this->get_fiscal_year(),
            'annual_amount'      => $this->get_annual_amount(),
            'real_amount'        => $this->get_real_amount(),
            'temp_amount'        => $this->get_temp_amount(),
            'unit_amount'        => $this->get_unit_amount(),
            'max_amount'         => $this->get_max_amount(),
            'quantity'           => $this->get_quantity(),
            'temp_quantity'      => $this->get_temp_quantity(),
            'real_quantity'      => $this->get_real_quantity(),
            'use_dl'             => $this->get_use_dl(),
            'bill_needed'        => $this->get_bill_needed()
        );
    }

    public function set_properties(array $properties): void
    {
        $this->id = $properties['id'] !== null ? (int)$properties['id'] : null;
        $this->budget_domain = (string)$properties['budget_domain'];
        $this->budget_type = (string)$properties['budget_type'];
        $this->budget_description = (string)$properties['budget_description'];
        $this->fiscal_year = $properties['fiscal_year'] !== null ? (int)$properties['fiscal_year'] : null;
        $this->annual_amount = $properties['annual_amount'] !== null ? (int)$properties['annual_amount'] : null;
        $this->real_amount = $properties['real_amount'] !== null ? (float)$properties['real_amount'] : null;
        $this->temp_amount = $properties['temp_amount'] !== null ? (int)$properties['temp_amount'] : null;
        $this->unit_amount = (string)$properties['unit_amount'];
        $this->max_amount = $properties['max_amount'] !== null ? (int)$properties['max_amount'] : null;
        $this->quantity = $properties['quantity'] !== null ? (int)$properties['quantity'] : null;
        $this->temp_quantity = $properties['temp_quantity'] !== null ? (int)$properties['temp_quantity'] : null;
        $this->real_quantity = $properties['real_quantity'] !== null ? (int)$properties['real_quantity'] : null;
        $this->use_dl = (int)$properties['use_dl'];
        $this->bill_needed = (int)$properties['bill_needed'];
    }
}
?>

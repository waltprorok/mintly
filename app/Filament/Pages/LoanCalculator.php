<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class LoanCalculator extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Loan Calculator';
    protected static ?string $title = 'Loan Calculator';
    protected string $view = 'filament.pages.loan-calculator';
    protected static ?int $navigationSort = 7;

    public ?array $data = [];

    public $loan_amount;
    public $interest_rate;
    public $loan_term;
    public string $loan_term_type = 'years';

    public $monthly_payment = 0;
    public $total_interest = 0;
    public $extra_payment = 0;
    public $total_paid = 0;

    public $months_saved = 0;
    public $interest_saved = 0;
    public $years_saved = 0;
    public $total_monthly_payment = 0;
    public $total_interest_without_extra = 0;

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make()
                ->columns(1)
                ->maxWidth('md')
                ->schema([
                    Forms\Components\TextInput::make('loan_amount')
                        ->label('Loan Amount')
                        ->numeric()
                        ->prefix('$')
                        ->minValue(1)
                        ->maxValue(100000000)
                        ->step(0.01)
                        ->required(),

                    Forms\Components\TextInput::make('interest_rate')
                        ->label('Interest Rate (%)')
                        ->numeric()
                        ->suffix('%')
                        ->minValue(0)
                        ->maxValue(100)
                        ->step(0.01)
                        ->required(),

                    Grid::make(3)
                        ->schema([
                            Forms\Components\TextInput::make('loan_term')
                                ->label('Loan Term')
                                ->numeric()
                                ->required()
                                ->minValue(fn (Get $get) =>
                                $get('loan_term_type') === 'years' ? 1 / 12 : 1
                                )
                                ->maxValue(fn (Get $get) =>
                                $get('loan_term_type') === 'years' ? 50 : 600
                                )
                                ->step(fn (Get $get) =>
                                $get('loan_term_type') === 'years' ? 'any' : 1
                                )
                                ->columnSpan(2),

                            Forms\Components\Select::make('loan_term_type')
                                ->label('Term Type')
                                ->options([
                                    'years' => 'Years',
                                    'months' => 'Months',
                                ])
                                ->default('years')
                                ->selectablePlaceholder(false)
                                ->native()
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (
                                    Get $get,
                                    Set $set,
                                    ?string $state,
                                    ?string $old
                                ): void {
                                    $term = $get('loan_term');

                                    if (! is_numeric($term) || $state === $old) {
                                        return;
                                    }

                                    if ($old === 'years' && $state === 'months') {
                                        $set('loan_term', round((float) $term * 12));
                                    }

                                    if ($old === 'months' && $state === 'years') {
                                        $set('loan_term', round((float) $term / 12, 10));
                                    }
                                })
                                ->columnSpan(1),
                        ]),

                    Forms\Components\TextInput::make('extra_payment')
                        ->label('Extra Towards Principal')
                        ->numeric()
                        ->prefix('$')
                        ->minValue(0)
                        ->maxValue(100000000)
                        ->step(0.01)
                        ->default(0)
                        ->helperText('Optional: pay extra toward principal each month'),

                    Actions::make([
                        Action::make('calculate')
                            ->label('Calculate')
                            ->action('calculate')
                            ->color('success'),

                        Action::make('clear')
                            ->label('Clear')
                            ->color('gray')
                            ->outlined()
                            ->action('clearForm'),
                    ])
                        ->columnSpanFull()
                        ->extraAttributes(['class' => 'mt-6 flex gap-2'])
                ]),
        ];
    }

    public function calculate(): void
    {
        // Validate Filament form inputs
        $this->form->getState();

        $balance = (float) $this->loan_amount;
        $rate = (float) $this->interest_rate;
        $term = (float) $this->loan_term;
        $extra = (float) ($this->extra_payment ?? 0);

        $months = $this->loan_term_type === 'years'
            ? (int) round($term * 12)
            : (int) round($term);

        if (
            $balance <= 0 ||
            $months <= 0 ||
            $months > 600 ||
            $rate < 0 ||
            $extra < 0
        ) {
            return;
        }

        $monthlyRate = ($rate / 100) / 12;

        // Base monthly payment
        if ($monthlyRate == 0) {
            $monthly = $balance / $months;
        } else {
            $monthly = $balance * $monthlyRate / (1 - pow(1 + $monthlyRate, -$months));
        }

        // =========================
        // SCENARIO 1: NORMAL LOAN
        // =========================
        $normalBalance = $balance;
        $normalInterest = 0;
        $normalMonths = 0;

        while ($normalBalance > 0.000001 && $normalMonths < $months) {

            $interest = $normalBalance * $monthlyRate;
            $principal = $monthly - $interest;

            if ($principal <= 0) {
                break;
            }

            $principal = min($principal, $normalBalance);

            $normalBalance -= $principal;
            $normalInterest += $interest;
            $normalMonths++;
        }

        // =========================
        // SCENARIO 2: EXTRA PAYMENT
        // =========================
        $totalInterest = 0;
        $totalPaid = 0;
        $actualMonths = 0;

        while ($balance > 0.000001 && $actualMonths < $months) {

            $interest = $balance * $monthlyRate;
            $principal = $monthly - $interest + $extra;

            if ($principal <= 0) {
                break;
            }

            $principal = min($principal, $balance);

            $balance -= $principal;
            $totalInterest += $interest;
            $totalPaid += $principal + $interest;

            $actualMonths++;
        }

        // =========================
        // FINAL RESULTS
        // =========================
        $this->monthly_payment = round($monthly, 2);
        $this->total_interest = round($totalInterest, 2);
        $this->total_paid = round($totalPaid, 2);

        $this->months_saved = max(0, $normalMonths - $actualMonths);
        $this->interest_saved = max(0, round($normalInterest - $totalInterest, 2));

        $this->years_saved = round($this->months_saved / 12, 1);
        $this->total_monthly_payment = round($monthly + $extra, 2);
        $this->total_interest_without_extra = round($normalInterest, 2);
    }

    public function clearForm(): void
    {
        // Reset inputs
        $this->loan_amount = null;
        $this->interest_rate = null;
        $this->loan_term = null;
        $this->loan_term_type = 'years';
        $this->extra_payment = 0;

        // Reset results
        $this->monthly_payment = 0;
        $this->total_interest = 0;
        $this->total_paid = 0;
        $this->months_saved = 0;
        $this->interest_saved = 0;
        $this->years_saved = 0;
        $this->total_monthly_payment = 0;
        $this->total_interest_without_extra = 0;

        // Reset form state
        $this->form->fill();
    }
}

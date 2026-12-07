@extends('layouts.marketing-feature')
@section('title', 'Free Loan Calculator with Extra Payments | Mintly Budget')
@section('description', 'Calculate monthly loan payments, total interest, and potential savings with extra principal payments. Use the free Mintly Loan Calculator to plan your loan payoff.')
@section('canonical', 'https://mintlybudget.com/loan-calculator')

@section('content')
    {{-- Hero --}}
    <section class="py-5 bg-white border-bottom">
        <div class="container text-center">

            <span class="badge bg-success mb-3">
                Free Financial Calculator
            </span>

            <h1 class="display-5 fw-bold mb-4">
                Free Loan Calculator.
                <span class="text-success">
                    Pay Off Your Debt Faster.
                </span>
            </h1>

            <p class="lead text-secondary mx-auto"
               style="max-width: 800px;">
                Calculate your monthly loan payments, understand how much
                interest you'll pay, and discover how making extra payments
                toward your principal could save you money.
            </p>

            <p class="text-secondary mb-0">
                Free to use. No account required.
            </p>
        </div>
    </section>
    {{-- Loan Calculator --}}
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4 justify-content-center">
                {{-- Calculator Form --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <h2 class="h4 fw-bold mb-2">
                            Loan Details
                        </h2>

                        <p class="small text-secondary mb-4">
                            Start with the example below or enter your own loan details
                            to calculate your potential savings.
                        </p>

                        <form id="loanCalculator">
                            {{-- Loan Amount --}}
                            <div class="mb-4">
                                <label for="loanAmount"
                                       class="form-label fw-semibold">
                                    Loan Amount
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">$</span>

                                    <input type="number"
                                           class="form-control form-control-lg"
                                           id="loanAmount"
                                           value="10000"
                                           min="1"
                                           max="100000000"
                                           step="0.01"
                                           required>
                                </div>
                            </div>
                            {{-- Interest Rate --}}
                            <div class="mb-4">
                                <label for="interestRate"
                                       class="form-label fw-semibold">
                                    Annual Interest Rate
                                </label>

                                <div class="input-group">

                                    <input type="number"
                                           class="form-control form-control-lg"
                                           id="interestRate"
                                           value="5"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           required>

                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            {{-- Loan Term --}}
                            <div class="mb-4">
                                <label for="loanTerm" class="form-label fw-semibold">
                                    Loan Term
                                </label>

                                <div class="input-group">

                                    <input type="number"
                                           class="form-control form-control-lg"
                                           id="loanTerm"
                                           value="5"
                                           min="1"
                                           max="50"
                                           step="1"
                                           required>

                                    <select id="loanTermType"
                                            class="form-select"
                                            style="max-width: 120px;"
                                            aria-label="Loan term unit">
                                        <option value="years" selected>Years</option>
                                        <option value="months">Months</option>
                                    </select>
                                </div>
                            </div>
                            {{-- Extra Payment --}}
                            <div class="mb-4">
                                <label for="extraPayment"
                                       class="form-label fw-semibold">
                                    Extra Towards Principal
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">$</span>

                                    <input type="number"
                                           class="form-control form-control-lg"
                                           id="extraPayment"
                                           value="25"
                                           min="0"
                                           max="100000000"
                                           step="0.01"
                                           aria-describedby="extraPaymentHelp">

                                </div>

                                <div id="extraPaymentHelp"
                                     class="form-text">
                                    Optional: Make an additional payment
                                    toward your principal each month.
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit"
                                        class="btn btn-success btn-lg">
                                    Calculate
                                </button>

                                <button type="button"
                                        id="clearCalculator"
                                        class="btn btn-outline-secondary btn-lg">
                                    Clear
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Calculator Results --}}
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100"
                         aria-live="polite"
                         aria-atomic="true">

                        <h2 class="h4 fw-bold mb-4">
                            Your Loan Summary
                        </h2>

                        <div class="bg-light rounded-3 p-4 text-center mb-4">
                            <div class="text-secondary mb-2">
                                Total Monthly Payment
                            </div>

                            <div id="totalMonthlyPayment"
                                 class="display-5 fw-bold text-success">
                                $0.00
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Monthly Payment</span>
                            <strong id="monthlyPayment">$0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Extra Payment</span>
                            <strong id="extraPaymentResult">$0.00</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Loan Amount</span>
                            <strong id="loanAmountResult">$0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Total Interest</span>
                            <strong id="totalInterest">$0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Total Paid</span>
                            <strong id="totalPaid">$0.00</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Payoff Time</span>
                            <strong id="payoffTime">—</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Months Saved</span>
                            <strong id="monthsSaved">0 months</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-secondary">Years Saved</span>
                            <strong id="yearsSaved">0 years</strong>
                        </div>

                        {{-- Interest Savings --}}
                        <div class="alert alert-success text-center mb-0 mt-3">

                            <div class="mb-1">
                                Potential Interest Savings
                            </div>

                            <div id="interestSaved"
                                 class="h2 fw-bold mb-0">
                                $0.00
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="small text-secondary text-center mt-4 mb-0">
                Results are estimates based on a fixed interest rate,
                monthly payments, and extra payments applied directly
                to principal. Taxes, insurance, fees, and prepayment
                penalties are not included.
            </p>
        </div>
    </section>
    {{-- Registration Call To Action --}}
    <section class="py-5 bg-white border-bottom">
        <div class="container text-center">

            <h2 class="fw-bold mb-3">
                Take the Next Step Toward Financial Freedom
            </h2>

            <p class="lead text-secondary mx-auto mb-4"
               style="max-width: 800px;">
                Knowing your monthly loan payment is a great start.
                With Mintly, you can track your loan payments,
                manage monthly bills, monitor spending, and see
                how much money you have remaining each week.
            </p>

            <a href="{{ route('register') }}"
               class="btn btn-primary btn-lg">
                Create Your Free Account
            </a>

            <p class="small text-secondary mt-3 mb-0">
                Free during early access. No credit card required.
            </p>
        </div>
    </section>
    {{-- Features --}}
    <section class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-4">
                Plan Your Loan Payments with Confidence
            </h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <h3 class="h5 fw-bold">
                            Calculate Monthly Payments
                        </h3>

                        <p class="text-secondary mb-0">
                            Estimate your monthly loan payment based
                            on your loan amount, annual interest rate,
                            and repayment term. Understand how a new
                            loan could fit into your monthly budget.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <h3 class="h5 fw-bold">
                            Save Money on Interest
                        </h3>

                        <p class="text-secondary mb-0">
                            Discover how additional payments toward
                            your loan principal can reduce the total
                            interest you pay over the life of your loan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4">
                        <h3 class="h5 fw-bold">
                            Pay Off Your Loan Faster
                        </h3>

                        <p class="text-secondary mb-0">
                            Compare your original repayment term
                            against a repayment plan with extra
                            monthly payments to see how much sooner
                            you could become debt-free.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Supported Loan Types --}}
    <section class="py-5 bg-white border-top">
        <div class="container">
            <h2 class="fw-bold mb-4">
                Calculate Payments for Different Types of Loans
            </h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <h3 class="h5 fw-bold">
                        Mortgage Loan Calculator
                    </h3>

                    <p class="text-secondary">
                        Estimate your monthly mortgage principal
                        and interest payments. Explore how additional
                        principal payments could shorten your mortgage term.
                    </p>
                </div>

                <div class="col-md-6">
                    <h3 class="h5 fw-bold">
                        Auto Loan Calculator
                    </h3>

                    <p class="text-secondary">
                        Calculate your estimated monthly car payment
                        and determine how a vehicle purchase could
                        affect your monthly budget.
                    </p>
                </div>

                <div class="col-md-6">
                    <h3 class="h5 fw-bold">
                        Personal Loan Calculator
                    </h3>

                    <p class="text-secondary">
                        Compare personal loan amounts, interest rates,
                        and repayment terms to better understand
                        your borrowing costs.
                    </p>
                </div>

                <div class="col-md-6">
                    <h3 class="h5 fw-bold">
                        Student Loan Calculator
                    </h3>

                    <p class="text-secondary">
                        Estimate payments for fixed-rate student loans
                        and explore how additional monthly payments
                        could reduce your repayment time.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Frequently Asked Questions --}}
    <section class="py-5 bg-light border-top">
        <div class="container">

            <h2 class="fw-bold mb-4">
                Frequently Asked Questions
            </h2>

            <div class="mb-4">
                <h3 class="h5 fw-bold">
                    How are monthly loan payments calculated?
                </h3>

                <p class="text-secondary">
                    Monthly loan payments are calculated using your
                    loan principal, annual interest rate, and the
                    number of monthly payments required to repay
                    the loan in full.
                </p>
            </div>

            <div class="mb-4">
                <h3 class="h5 fw-bold">
                    Do extra principal payments reduce interest?
                </h3>

                <p class="text-secondary">
                    Yes. When additional payments are applied directly
                    to your principal balance, you reduce the amount
                    on which future interest is calculated. This can
                    lower your total interest costs and shorten
                    your repayment period.
                </p>
            </div>

            <div class="mb-4">
                <h3 class="h5 fw-bold">
                    Can I use this calculator for an existing loan?
                </h3>

                <p class="text-secondary">
                    Yes. Enter your remaining loan balance, current
                    interest rate, and remaining repayment term to
                    estimate your future payments and potential savings.
                </p>
            </div>

            <div class="mb-4">
                <h3 class="h5 fw-bold">
                    Is the Mintly Loan Calculator free?
                </h3>

                <p class="text-secondary">
                    Yes. The Mintly Loan Calculator is completely
                    free to use. You do not need to create an account
                    or connect a bank account.
                </p>
            </div>

            <div>
                <h3 class="h5 fw-bold">
                    Does Mintly store my loan calculator information?
                </h3>

                <p class="text-secondary mb-0">
                    No. Loan calculations are performed directly
                    in your browser. The information you enter
                    is not submitted to our server by the calculator.
                </p>
            </div>
        </div>
    </section>

    {{-- Final Call To Action --}}
    <section class="py-5 text-center">
        <div class="container">
            <h2 class="fw-bold mb-3">
                Your Financial Goals Start with a Plan
            </h2>

            <p class="lead text-secondary mx-auto mb-4"
               style="max-width: 800px;">
                Mintly gives you the tools to manage your monthly
                budget, track upcoming bills, understand your cash flow,
                and build better financial habits.
            </p>

            <a href="{{ route('register') }}"
               class="btn btn-primary btn-lg">
                Get Started with Mintly
            </a>

            <p class="text-secondary small mt-3">
                Free during early access. No credit card required.
            </p>
        </div>
    </section>

    <script src="{{ asset('js/loan-calculator.js') }}" defer></script>

@endsection

document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('loanCalculator');

    if (! form) {
        return;
    }

    const currency = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    });

    const setResult = (id, value) => {
        document.getElementById(id).textContent = value;
    };

    /**
     * Calculate the standard monthly loan payment.
     */
    const calculateMonthlyPayment = (principal, rate, months) => {

        if (rate === 0) {
            return principal / months;
        }

        return principal * rate /
            (1 - Math.pow(1 + rate, -months));
    };

    /**
     * Calculate the loan amortization with or without
     * additional monthly principal payments.
     */
    const calculateAmortization = (
        principal,
        monthlyRate,
        monthlyPayment,
        maxMonths
    ) => {
        let balance = principal;
        let totalInterest = 0;
        let totalPaid = 0;
        let months = 0;

        while (balance > 0.000001 && months < maxMonths) {
            const interest = balance * monthlyRate;

            const payment = Math.min(
                monthlyPayment,
                balance + interest
            );

            const principalPayment = payment - interest;

            balance = Math.max(0, balance - principalPayment);

            totalInterest += interest;
            totalPaid += payment;
            months++;
        }

        return {
            months,
            totalInterest,
            totalPaid
        };
    };

    document.getElementById('loanTermType').value = 'years';

    const term = document.getElementById('loanTerm');

    term.min = '0.08333333333333333';
    term.max = '50';
    term.step = 'any';

    const loanTerm = document.getElementById('loanTerm');
    const loanTermType = document.getElementById('loanTermType');

    loanTermType.addEventListener('change', () => {
        const value = loanTerm.valueAsNumber;

        if (loanTermType.value === 'months') {

            loanTerm.min = '1';
            loanTerm.max = '600';
            loanTerm.step = '1';

            if (Number.isFinite(value)) {
                loanTerm.value = Math.round(value * 12);
            }
        } else {

            loanTerm.min = '0.08333333333333333';
            loanTerm.max = '50';
            loanTerm.step = 'any';

            if (Number.isFinite(value)) {
                loanTerm.value = Number((value / 12).toFixed(10));
            }
        }
    });

    /**
     * Format the repayment period.
     */
    const formatPayoffTime = (totalMonths) => {
        const years = Math.floor(totalMonths / 12);
        const months = totalMonths % 12;

        const parts = [];

        if (years > 0) {
            parts.push(`${years} ${years === 1 ? 'year' : 'years'}`);
        }

        if (months > 0) {
            parts.push(`${months} ${months === 1 ? 'month' : 'months'}`);
        }

        return parts.join(', ') || '0 months';
    };

    /**
     * Calculate and display loan results.
     */
    const calculate = () => {

        if (! form.reportValidity()) {
            return;
        }

        const principal = Number(
            document.getElementById('loanAmount').value
        );

        const annualRate = Number(
            document.getElementById('interestRate').value
        );

        const loanTerm = Number(
            document.getElementById('loanTerm').value
        );

        const loanTermType = document.getElementById('loanTermType').value;

        const totalMonths = loanTermType === 'years'
            ? Math.round(loanTerm * 12)
            : loanTerm;

        const extraPayment = Number(
            document.getElementById('extraPayment').value || 0
        );

        const monthlyRate = annualRate / 100 / 12;

        const monthlyPayment = calculateMonthlyPayment(
            principal,
            monthlyRate,
            totalMonths
        );

        const totalMonthlyPayment = monthlyPayment + extraPayment;

        // Original loan without extra payments.
        const originalLoan = calculateAmortization(
            principal,
            monthlyRate,
            monthlyPayment,
            totalMonths
        );

        // Loan with additional principal payments.
        const adjustedLoan = calculateAmortization(
            principal,
            monthlyRate,
            totalMonthlyPayment,
            totalMonths
        );

        const monthsSaved = Math.max(
            0,
            originalLoan.months - adjustedLoan.months
        );

        const interestSaved = Math.max(
            0,
            originalLoan.totalInterest - adjustedLoan.totalInterest
        );

        setResult(
            'monthlyPayment',
            currency.format(monthlyPayment)
        );

        setResult(
            'extraPaymentResult',
            currency.format(extraPayment)
        );

        setResult(
            'totalMonthlyPayment',
            currency.format(totalMonthlyPayment)
        );

        setResult(
            'loanAmountResult',
            currency.format(principal)
        );

        setResult(
            'totalInterest',
            currency.format(adjustedLoan.totalInterest)
        );

        setResult(
            'totalPaid',
            currency.format(adjustedLoan.totalPaid)
        );

        setResult(
            'payoffTime',
            formatPayoffTime(adjustedLoan.months)
        );

        setResult(
            'monthsSaved',
            `${monthsSaved} ${monthsSaved === 1 ? 'month' : 'months'}`
        );

        setResult(
            'yearsSaved',
            `${(monthsSaved / 12).toFixed(1)} years`
        );

        setResult(
            'interestSaved',
            currency.format(interestSaved)
        );
    };

    /**
     * Handle form submission.
     */
    form.addEventListener('submit', (event) => {

        event.preventDefault();

        calculate();
    });

    /**
     * Clear the calculator.
     */
    document.getElementById('clearCalculator')
        .addEventListener('click', () => {

            form.querySelectorAll('input').forEach(input => {
                input.value = '';
            });

            [
                'monthlyPayment',
                'extraPaymentResult',
                'totalMonthlyPayment',
                'loanAmountResult',
                'totalInterest',
                'totalPaid',
                'interestSaved'
            ].forEach(id => {
                setResult(id, currency.format(0));
            });

            setResult('payoffTime', '—');
            setResult('monthsSaved', '0 months');
            setResult('yearsSaved', '0 years');

            document.getElementById('loanAmount').focus();
        });

    // Calculate the default example when the page loads.
    calculate();

});

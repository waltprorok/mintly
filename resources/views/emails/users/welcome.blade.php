@component('mail::message')

# Welcome to {{ config('app.name') }}, {{ $user->name }}!

Thanks for signing up for **{{ config('app.name') }}** — your new personal budgeting companion.

We're excited to help you take control of your finances and build better money habits.

With Mintly you can:

* Easily import bank and credit card transactions with a CSV file.
* Organize your income and expenses into categories.
* Plan your monthly budget and track spending.
* Automatically carry recurring bills and income into future months.
* Track weekly cash flow and upcoming bills.
* Understand your spending habits and reach your financial goals.

## Next steps

* [Create your categories]({{ url('/dashboard/categories') }}) to get started.
* [Import your transactions]({{ url('/dashboard/transactions') }}) from a bank or credit card CSV, or add them manually.
* Review your imported transactions to set their categories and recurring frequency.
* Instantly see insights into your spending habits.

Click below to get started with your dashboard.

@component('mail::button', ['url' => url('/dashboard')])
    Go To My Dashboard
@endcomponent

Questions or feedback? We're here to help.

[Contact the Mintly Team](mailto:{{ config('support.email') }}).

Welcome aboard!

Thanks,

The {{ config('app.name') }} Team

@endcomponent

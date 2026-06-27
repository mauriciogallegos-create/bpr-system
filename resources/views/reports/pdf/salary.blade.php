<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Salary Report') }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>{{ __('Salary Report') }}</h1>
    @if(!empty($data))
    <p>{{ __('Year') }}: {{ $data['year'] ?? '' }}</p>
    <p>{{ __('Total Payroll') }}: {{ number_format($data['total_payroll'] ?? 0, 2) }}</p>
    <p>{{ __('Average Salary') }}: {{ number_format($data['average_salary'] ?? 0, 2) }}</p>
    @endif
</body>
</html>
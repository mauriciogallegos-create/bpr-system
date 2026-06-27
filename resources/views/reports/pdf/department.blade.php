<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Department Report') }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>{{ __('Department Report') }}</h1>
    @if(!empty($data))
    <h3>{{ $data['department']['name'] ?? __('Department') }}</h3>
    <p>{{ __('Year') }}: {{ $data['year'] ?? '' }}</p>
    <table>
        <tr><th>{{ __('Total Employees') }}</th><td>{{ $data['employees']['total_employees'] ?? 0 }}</td></tr>
        <tr><th>{{ __('Total Leaves') }}</th><td>{{ $data['total_leaves'] ?? 0 }}</td></tr>
        <tr><th>{{ __('Total Salary') }}</th><td>{{ number_format($data['salary_summary']['total'] ?? 0, 2) }}</td></tr>
        <tr><th>{{ __('Avg Salary') }}</th><td>{{ number_format($data['salary_summary']['average'] ?? 0, 2) }}</td></tr>
    </table>
    @else
    <p>{{ __('No data available.') }}</p>
    @endif
</body>
</html>
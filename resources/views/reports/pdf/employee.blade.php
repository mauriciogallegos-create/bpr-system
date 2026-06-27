<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Employee Report') }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>{{ __('Employee Report') }}</h1>
    @if(!empty($data))
    <table>
        <tr><th>{{ __('Code') }}</th><td>{{ $data['employee']['code'] ?? '' }}</td></tr>
        <tr><th>{{ __('Name') }}</th><td>{{ ($data['employee']['first_name'] ?? '') . ' ' . ($data['employee']['last_name'] ?? '') }}</td></tr>
        <tr><th>{{ __('Department') }}</th><td>{{ $data['employee']['department']['name'] ?? '' }}</td></tr>
        <tr><th>{{ __('Position') }}</th><td>{{ $data['employee']['position']['name'] ?? '' }}</td></tr>
        <tr><th>{{ __('Attendance Rate') }}</th><td>{{ $data['attendance_summary']['attendance_rate'] ?? 0 }}%</td></tr>
        <tr><th>{{ __('Avg Evaluation') }}</th><td>{{ $data['evaluation_summary']['average_score'] ?? __('N/A') }}</td></tr>
    </table>
    @else
    <p>{{ __('No data available.') }}</p>
    @endif
</body>
</html>
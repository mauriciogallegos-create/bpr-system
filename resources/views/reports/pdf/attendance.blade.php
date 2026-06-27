<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('Attendance Report') }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>{{ __('Attendance Report') }}</h1>
    @if(!empty($data))
    <p>{{ __('Period') }}: {{ $data['year'] ?? '' }}-{{ $data['month'] ?? '' }}</p>
    <p>{{ __('Attendance Rate') }}: {{ $data['attendance_rate'] ?? 0 }}%</p>
    <table>
        <thead>
            <tr><th>{{ __('Employee') }}</th><th>{{ __('Date') }}</th><th>{{ __('Status') }}</th></tr>
        </thead>
        <tbody>
            @foreach(($data['records'] ?? []) as $record)
            <tr>
                <td>{{ $record['employee']['first_name'] ?? '' }} {{ $record['employee']['last_name'] ?? '' }}</td>
                <td>{{ $record['date'] ?? '' }}</td>
                <td>{{ $record['status'] ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>{{ __('No data available.') }}</p>
    @endif
</body>
</html>
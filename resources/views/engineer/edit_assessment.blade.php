<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RASD Building Damage Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .ar { text-align: right; }
        .critical { background-color: #ffe6e6; font-weight: bold; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>RASD Smart Platform - Official Damage Assessment Report</h2>
        <p>Gaza Strip Residential Building Assessment (Weighted Structural Model)</p>
    </div>

    <h4>1. Building Information</h4>
    <table>
        <tr><th style="width: 35%;">Building Name</th><td class="ar">{{ $buildingName }}</td></tr>
        <tr><th>Building Number</th><td>{{ $assessment->building->building_number }}</td></tr>
        <tr><th>Floors</th><td>{{ $assessment->building->number_of_floors }}</td></tr>
        <tr><th>Location</th><td class="ar">{{ $location }}</td></tr>
        <tr><th>Weighted Damage Indicator</th><td><strong>{{ $assessment->damage_indicator }}%</strong></td></tr>
        <tr><th>Assessed By (Engineer)</th><td class="ar">{{ $engineerName }}</td></tr>
        <tr><th>Approved Date</th><td>{{ $assessment->reviewed_at }}</td></tr>
    </table>

    <h4>2. Structural Categories Assessment</h4>
    @php
        $weights = [
            'Columns'     => '35% (Critical Load-Bearing)',
            'Foundations' => '35% (Critical Base)',
            'Slabs'       => '15%',
            'Walls'       => '10%',
            'Stairs'      => '5%',
        ];
    @endphp
    <table>
        <thead>
            <tr>
                <th>Structural Category</th>
                <th>Engineering Weight</th>
                <th>Damage Level</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assessment->items as $item)
                <tr class="{{ in_array($item->structural_category, ['Columns', 'Foundations']) ? 'critical' : '' }}">
                    <td>{{ $item->structural_category }}</td>
                    <td>{{ $weights[$item->structural_category] ?? '-' }}</td>
                    <td>{{ $item->damage_level }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

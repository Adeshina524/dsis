<p>A student has been flagged by the DSIS rule engine.</p>

<ul>
    <li><strong>Student:</strong> {{ $riskScore->student->fullName() }} ({{ $riskScore->student->matric_no }})</li>
    <li><strong>Department:</strong> {{ $riskScore->student->department }}</li>
    <li><strong>Risk Tier:</strong> {{ ucfirst($riskScore->risk_tier) }}</li>
    <li><strong>Date:</strong> {{ $riskScore->score_date->format('d M Y') }}</li>
</ul>

<p>Please log into the DSIS counsellor portal to review and open a case if appropriate.</p>
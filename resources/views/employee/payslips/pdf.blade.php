<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        * { font-family: 'DejaVu Sans', Arial, sans-serif; direction: rtl; }
        body { margin: 20px; color: #1e293b; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #1e40af; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #1e40af; font-size: 18px; margin: 0 0 5px; }
        .header p { color: #64748b; margin: 2px 0; font-size: 11px; }
        .info-grid { display: table; width: 100%; margin-bottom: 20px; }
        .info-row { display: table-row; }
        .info-cell { display: table-cell; padding: 5px 10px; border: 1px solid #e2e8f0; background: #f8fafc; }
        .info-label { color: #64748b; font-size: 10px; }
        .info-value { font-weight: bold; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #1e40af; color: white; padding: 8px 12px; text-align: right; font-size: 11px; }
        td { padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        tr:nth-child(even) td { background: #f8fafc; }
        .net-row td { background: #dbeafe; font-weight: bold; font-size: 13px; }
        .footer { text-align: center; color: #94a3b8; font-size: 9px; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .stamp { border: 2px solid #1e40af; border-radius: 50%; width: 80px; height: 80px; display: inline-block; line-height: 80px; text-align: center; color: #1e40af; font-size: 10px; margin-top: 20px; }
    </style>
</head>
<body>
<div class="header">
    <h1>🏭 مصفاة حمص</h1>
    <p>كشف راتب — {{ $payslip->month->format('F Y') }}</p>
    <p>تاريخ الإصدار: {{ now()->format('d/m/Y') }}</p>
</div>

<table>
    <tr><th colspan="2">بيانات الموظف</th></tr>
    <tr><td>الاسم الكامل</td><td><strong>{{ $employee->full_name }}</strong></td></tr>
    <tr><td>الرقم الوظيفي</td><td>{{ $employee->employee_number }}</td></tr>
    <tr><td>القسم</td><td>{{ $employee->department }}</td></tr>
    <tr><td>المسمى الوظيفي</td><td>{{ $employee->job_title }}</td></tr>
</table>

<table>
    <tr><th>البند</th><th>المبلغ (ل.س)</th></tr>
    <tr><td>الراتب الأساسي</td><td>{{ number_format($payslip->basic_salary) }}</td></tr>
    <tr><td>التعويضات</td><td>+ {{ number_format($payslip->allowances) }}</td></tr>
    @if($payslip->overtime > 0)
    <tr><td>ساعات إضافية</td><td>+ {{ number_format($payslip->overtime) }}</td></tr>
    @endif
    <tr><td>الاستقطاعات</td><td>- {{ number_format($payslip->deductions) }}</td></tr>
    @if($payslip->loan_deduction > 0)
    <tr><td>استقطاع السلفة</td><td>- {{ number_format($payslip->loan_deduction) }}</td></tr>
    @endif
    <tr class="net-row"><td>الراتب الصافي</td><td>{{ number_format($payslip->net_salary) }} ل.س</td></tr>
</table>

@if($payslip->notes)
<p style="color:#64748b; font-size:10px;">ملاحظة: {{ $payslip->notes }}</p>
@endif

<div style="text-align:center; margin-top:30px;">
    <div class="stamp">توقيع<br>الموارد البشرية</div>
</div>

<div class="footer">
    هذا الكشف صادر إلكترونياً من بوابة موظفي مصفاة حمص — {{ now()->format('d/m/Y H:i') }}
</div>
</body>
</html>

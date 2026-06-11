<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payslip — <?= esc($employee['first_name'].' '.$employee['last_name']) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Inter',sans-serif; font-size:12px; color:#1e293b; background:#f8fafc; }
    .payslip { max-width:800px; margin:20px auto; background:#fff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); overflow:hidden; }
    .header { background:linear-gradient(135deg,#1e3a5f 0%,#2563eb 100%); color:#fff; padding:28px 32px; }
    .header h1 { font-size:20px; font-weight:700; }
    .header p  { font-size:11px; opacity:.8; margin-top:2px; }
    .header-row { display:flex; justify-content:space-between; align-items:flex-start; }
    .slip-label { text-align:right; }
    .slip-label h2 { font-size:22px; font-weight:700; letter-spacing:1px; }
    .slip-label .period { font-size:13px; background:rgba(255,255,255,.2); padding:3px 12px; border-radius:20px; display:inline-block; margin-top:4px; }
    .emp-section { background:#f1f5f9; padding:20px 32px; display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .emp-field dt { font-size:10px; text-transform:uppercase; letter-spacing:.5px; color:#64748b; margin-bottom:2px; }
    .emp-field dd { font-weight:600; color:#1e293b; }
    .body { padding:24px 32px; }
    .earn-ded { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
    .section-title { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:#64748b; border-bottom:2px solid #e2e8f0; padding-bottom:8px; margin-bottom:12px; }
    table.comp { width:100%; border-collapse:collapse; }
    table.comp td { padding:6px 0; border-bottom:1px dashed #e2e8f0; }
    table.comp td:last-child { text-align:right; font-weight:500; }
    .total-row { background:#f1f5f9; padding:12px 16px; border-radius:8px; margin-top:12px; display:flex; justify-content:space-between; font-weight:600; }
    .net-section { margin-top:24px; background:linear-gradient(135deg,#1e3a5f 0%,#2563eb 100%); color:#fff; border-radius:10px; padding:20px 24px; display:flex; justify-content:space-between; align-items:center; }
    .net-section .label { font-size:11px; opacity:.8; text-transform:uppercase; letter-spacing:.8px; }
    .net-section .amount { font-size:26px; font-weight:700; }
    .stats-row { display:grid; grid-template-columns:repeat(5,1fr); gap:12px; margin:24px 0; }
    .stat-box { text-align:center; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 8px; }
    .stat-box .val { font-size:18px; font-weight:700; color:#2563eb; }
    .stat-box .lbl { font-size:10px; color:#64748b; margin-top:2px; }
    .footer { padding:16px 32px; background:#f8fafc; display:flex; justify-content:space-between; font-size:10px; color:#94a3b8; border-top:1px solid #e2e8f0; }
    @media print { body{background:#fff;} .payslip{box-shadow:none; margin:0;} .print-btn{display:none;} }
    .print-btn { display:block; max-width:800px; margin:0 auto 16px; text-align:right; }
    .print-btn button { background:#2563eb; color:#fff; border:none; padding:8px 20px; border-radius:8px; font-family:inherit; font-size:12px; cursor:pointer; }
  </style>
</head>
<body>
<?php
$basic    = round($detail['gross_earnings'] * 0.5, 2);
$hra      = round($basic * 0.4, 2);
$ta       = round($basic * 0.1, 2);
$special  = max(0, round($detail['gross_earnings'] - $basic - $hra - $ta, 2));
$lopAmt   = ($detail['working_days'] > 0)
            ? round(($detail['gross_earnings'] / $detail['working_days']) * $detail['lop_days'], 2)
            : 0;
$absentDays = $detail['working_days'] - $detail['paid_days'];
$bankAcc  = $bank['account_number'] ?? 'N/A';
?>
  <div class="print-btn"><button onclick="window.print()">&#128424; Print / Save PDF</button></div>
  <div class="payslip">
    <!-- Header -->
    <div class="header">
      <div class="header-row">
        <div>
          <h1><?= esc($company['name']) ?></h1>
          <p><?= esc($company['address'] ?? '') ?> &bull; <?= esc($company['email'] ?? '') ?></p>
        </div>
        <div class="slip-label">
          <h2>PAYSLIP</h2>
          <?php $months=['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>
          <div class="period"><?= $months[$run['month']] ?> <?= $run['year'] ?></div>
        </div>
      </div>
    </div>

    <!-- Employee Info -->
    <div class="emp-section">
      <?php $fields = [
        'Employee Name'  => $employee['first_name'].' '.$employee['last_name'],
        'Employee Code'  => $employee['employee_code'],
        'Department'     => $employee['dept_name'],
        'Designation'    => $employee['designation_name'],
        'Date of Joining'=> date('d M Y', strtotime($employee['date_of_joining'])),
        'Bank A/C'       => $bankAcc,
      ]; ?>
      <?php foreach ($fields as $k=>$v): ?>
        <div class="emp-field"><dt><?= $k ?></dt><dd><?= esc($v) ?></dd></div>
      <?php endforeach; ?>
    </div>

    <div class="body">
      <!-- Attendance Stats -->
      <div class="stats-row">
        <div class="stat-box"><div class="val"><?= $detail['working_days'] ?></div><div class="lbl">Working Days</div></div>
        <div class="stat-box"><div class="val" style="color:#16a34a"><?= $detail['paid_days'] ?></div><div class="lbl">Paid Days</div></div>
        <div class="stat-box"><div class="val" style="color:#dc2626"><?= $absentDays ?></div><div class="lbl">Absent Days</div></div>
        <div class="stat-box"><div class="val" style="color:#2563eb"><?= $detail['lop_days'] ?></div><div class="lbl">LOP Days</div></div>
        <div class="stat-box"><div class="val" style="color:#d97706">&#8377;<?= number_format($lopAmt, 2) ?></div><div class="lbl">LOP Amount</div></div>
      </div>

      <!-- Earnings & Deductions -->
      <div class="earn-ded">
        <div>
          <div class="section-title">Earnings</div>
          <table class="comp">
            <tr><td>Basic Salary (50%)</td><td>&#8377;<?= number_format($basic, 2) ?></td></tr>
            <tr><td>HRA (40% of Basic)</td><td>&#8377;<?= number_format($hra, 2) ?></td></tr>
            <tr><td>Transport Allowance (10% of Basic)</td><td>&#8377;<?= number_format($ta, 2) ?></td></tr>
            <?php if ($special > 0): ?>
            <tr><td>Special Allowance</td><td>&#8377;<?= number_format($special, 2) ?></td></tr>
            <?php endif; ?>
          </table>
          <div class="total-row"><span>Total Earnings</span><span>&#8377;<?= number_format($detail['gross_earnings'], 2) ?></span></div>
        </div>
        <div>
          <div class="section-title">Deductions</div>
          <table class="comp">
            <?php if ($lopAmt > 0): ?>
              <tr><td>Loss of Pay (<?= $detail['lop_days'] ?> days)</td><td>&#8377;<?= number_format($lopAmt, 2) ?></td></tr>
            <?php endif; ?>
            <tr><td>PF (Employee 12%)</td><td>&#8377;<?= number_format($detail['pf_employee'], 2) ?></td></tr>
            <?php if ($detail['esi_employee'] > 0): ?>
              <tr><td>ESI (Employee 0.75%)</td><td>&#8377;<?= number_format($detail['esi_employee'], 2) ?></td></tr>
            <?php endif; ?>
          </table>
          <div class="total-row" style="color:#dc2626"><span>Total Deductions</span><span>&#8377;<?= number_format($detail['total_deductions'], 2) ?></span></div>
        </div>
      </div>

      <!-- Net Pay -->
      <div class="net-section">
        <div>
          <div class="label">Net Pay (Take Home)</div>
          <div style="font-size:11px; opacity:.7; margin-top:4px;">Gross &#8377;<?= number_format($detail['gross_earnings'], 2) ?> &minus; Deductions &#8377;<?= number_format($detail['total_deductions'], 2) ?></div>
        </div>
        <div class="amount">&#8377;<?= number_format($detail['net_pay'], 2) ?></div>
      </div>

      <!-- Employer Contributions -->
      <div style="margin-top:16px; padding:12px 16px; background:#fefce8; border:1px solid #fde68a; border-radius:8px; font-size:11px; color:#92400e;">
        <strong>Employer Contributions (not deducted from salary):</strong> &nbsp;
        PF Employer: &#8377;<?= number_format($detail['pf_employer'], 2) ?>
        <?php if ($detail['esi_employer'] > 0): ?> &nbsp;|&nbsp; ESI Employer: &#8377;<?= number_format($detail['esi_employer'], 2) ?><?php endif; ?>
      </div>
    </div>

    <div class="footer">
      <span>Generated on <?= date('d M Y H:i') ?> &bull; This is a computer-generated payslip</span>
      <span><?= esc($company['name']) ?> &mdash; Confidential</span>
    </div>
  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $receiptNumber }} - ACG Store Membership Receipt</title>
  <style>
    @media print {
      body { background: #fff !important; padding: 0 !important; }
      .receipt-card { box-shadow: none !important; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f7; padding: 24px; color: #222;">
  <div class="receipt-card" style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 10px; padding: 28px; box-shadow: 0 4px 16px rgba(0,0,0,.08);">
    @include('emails.partials.membership-receipt-body')

    <p style="font-size: 13px; color: #888; margin-top: 20px;">This receipt confirms the membership payment recorded by ACG Store.</p>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
      <button type="button" onclick="window.print()"
              style="background: #6d5dfc; color: #fff; border: 0; font-weight: bold; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 15px;">
        Print / Save as PDF
      </button>
      <p style="font-size: 12px; color: #888;">To save a PDF, choose "Save as PDF" as the printer.</p>
    </div>
  </div>

  <script>
    // Open the print dialog automatically when the page is opened from the email.
    window.addEventListener('load', function () { window.print(); });
  </script>
</body>
</html>

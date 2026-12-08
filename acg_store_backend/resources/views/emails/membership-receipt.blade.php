<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; background: #f4f4f7; padding: 24px; color: #222;">
  <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 10px; padding: 28px;">
    @include('emails.partials.membership-receipt-body')

    <div style="text-align: center; margin-top: 24px;">
      <a href="{{ $printUrl }}" target="_blank"
         style="display: inline-block; background: #6d5dfc; color: #ffffff; text-decoration: none; font-weight: bold; padding: 12px 24px; border-radius: 8px;">
        Print / Save as PDF
      </a>
    </div>

    <p style="font-size: 13px; color: #888; margin-top: 20px;">This email confirms the membership payment recorded by ACG Store. Please keep it for your records.</p>
  </div>
</body>
</html>

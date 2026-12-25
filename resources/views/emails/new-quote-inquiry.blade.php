<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Site Survey Inquiry — {{ $inquiry->reference_code }}</title>
</head>
<body style="margin:0;padding:24px;background:#f6f8fc;font-family:Arial,Helvetica,sans-serif;color:#0f1b2d;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;margin:0 auto;background:#ffffff;border:1px solid #dbe3ef;border-radius:12px;overflow:hidden;">
        <tr>
            <td style="background:#071326;color:#ffffff;padding:22px 26px;border-bottom:3px solid #e0b34c;">
                <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#e0b34c;font-weight:bold;">
                    SRV Operations Desk &middot; {{ $inquiry->reference_code }}
                </div>
                <h1 style="margin:8px 0 0;font-size:20px;line-height:1.3;color:#ffffff;">
                    New Facility &amp; Service Inquiry
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 26px;">
                <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                    <tr>
                        <td style="width:170px;color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Company / RWA</td>
                        <td style="border-bottom:1px solid #edf2f9;"><strong>{{ $inquiry->company_name }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Contact Person</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ $inquiry->full_name }}</td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Email</td>
                        <td style="border-bottom:1px solid #edf2f9;"><a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Phone</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ $inquiry->phone }}</td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">City / Location</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ $inquiry->city }}</td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Facility Type</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ $inquiry->facility_type }}</td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Area / Headcount</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ $inquiry->area_sqft ?: 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;border-bottom:1px solid #edf2f9;">Timeline</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ $inquiry->timeline }}</td>
                    </tr>
                    <tr>
                        <td style="color:#5a6a82;font-weight:bold;vertical-align:top;border-bottom:1px solid #edf2f9;">Requested Services</td>
                        <td style="border-bottom:1px solid #edf2f9;">{{ implode(', ', $inquiry->selected_services ?? []) }}</td>
                    </tr>
                </table>

                @if($inquiry->message)
                    <div style="margin-top:16px;padding:14px;background:#f6f8fc;border:1px solid #dbe3ef;border-radius:8px;font-size:14px;">
                        <strong style="color:#071326;">Client Notes:</strong><br>
                        <span style="color:#415168;">{{ $inquiry->message }}</span>
                    </div>
                @endif

                <div style="margin-top:22px;">
                    <a
                        href="{{ route('admin.inquiries.show', $inquiry) }}"
                        style="display:inline-block;background:#0c1f3d;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:11px 20px;border-radius:8px;"
                    >
                        Open in Operations Portal &rarr;
                    </a>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>

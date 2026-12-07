<?php
/**
 * Branded layout for internal lead / enquiry notification emails.
 * Table-based with inline styles so it renders in Outlook, Gmail and Apple Mail.
 * Images must use absolute URLs: mail clients fetch them from the live site.
 *
 * @var string                $title Heading shown under the logo (usually the subject).
 * @var array<string, string> $rows  Label => plain-text value. Values are escaped here; newlines are kept.
 */
$navy  = '#012169';
$logo  = base_url('assets/images/home-v2/logo-full.png');
$font  = "font-family:Arial,Helvetica,sans-serif;";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?></title>
</head>
<body style="margin:0;padding:0;background:#eef1f6;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef1f6;">
  <tr>
    <td align="center" style="padding:24px 12px;">
      <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:8px;overflow:hidden;">
        <tr>
          <td align="center" style="background:#f6f6f6;padding:24px 24px 20px;border-bottom:4px solid <?= $navy ?>;">
            <a href="<?= esc(base_url(), 'attr') ?>" target="_blank" style="text-decoration:none;">
              <img src="<?= esc($logo, 'attr') ?>" width="260" height="75" alt="Coldwell Banker India" style="display:block;width:260px;max-width:100%;height:auto;border:0;">
            </a>
          </td>
        </tr>
        <tr>
          <td style="padding:28px 32px 8px;<?= $font ?>">
            <h1 style="margin:0;font-size:20px;line-height:1.3;color:<?= $navy ?>;font-weight:bold;"><?= esc($title) ?></h1>
            <p style="margin:8px 0 0;font-size:13px;color:#6b7280;">Received <?= esc(date('d M Y, h:i A')) ?></p>
          </td>
        </tr>
        <tr>
          <td style="padding:16px 32px 28px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;<?= $font ?>font-size:14px;">
              <?php foreach ($rows as $label => $value): ?>
              <tr>
                <td valign="top" style="padding:10px 12px;width:150px;background:#f3f5f9;border:1px solid #e3e7ef;color:<?= $navy ?>;font-weight:bold;"><?= esc($label) ?></td>
                <td valign="top" style="padding:10px 12px;border:1px solid #e3e7ef;color:#1f2937;"><?= $value === '' ? '&ndash;' : nl2br(esc($value)) ?></td>
              </tr>
              <?php endforeach ?>
            </table>
          </td>
        </tr>
        <tr>
          <td align="center" style="background:<?= $navy ?>;padding:16px 24px;<?= $font ?>font-size:12px;line-height:1.5;color:#c9d2e6;">
            Sent automatically from <a href="<?= esc(base_url(), 'attr') ?>" style="color:#ffffff;text-decoration:underline;">coldwellbanker.in</a><br>
            &copy; <?= date('Y') ?> Coldwell Banker India
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>

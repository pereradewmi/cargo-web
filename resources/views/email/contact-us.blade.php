<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>EightD - New Contact Message</title>
	<style>
		body { font-family: Arial, Helvetica, sans-serif; color: #333; }
		.container { max-width: 700px; margin: 0 auto; padding: 20px; }
		h1 { font-size: 20px; margin-bottom: 8px; }
		table { width: 100%; border-collapse: collapse; }
		td { padding: 6px 0; vertical-align: top; }
		.label { color: #555; width: 140px; font-weight: bold; }
		.value { color: #111; }
		.footer { margin-top: 18px; color: #777; font-size: 13px; }
		pre { white-space: pre-wrap; word-wrap: break-word; background:#f8f8f8; padding:10px; border-radius:4px; }
	</style>
</head>
<body>
	<div class="container">
		<h1>EightD Web - New Contact Message</h1>

		<table>
			<tr>
				<td class="label">Name</td>
				<td class="value">{{ $name ?? '—' }}</td>
			</tr>
			<tr>
				<td class="label">Company</td>
				<td class="value">{{ $company ?? '—' }}</td>
			</tr>
			<tr>
				<td class="label">Phone</td>
				<td class="value">{{ $phone ?? '—' }}</td>
			</tr>
			<tr>
				<td class="label">Email</td>
				<td class="value">{{ $email ?? '—' }}</td>
			</tr>
			<tr>
				<td class="label">Type</td>
				<td class="value">{{ $type ?? '—' }}</td>
			</tr>
			<tr>
				<td class="label">Message</td>
				<td class="value"><pre>{{ $description ?? '—' }}</pre></td>
			</tr>
			<tr>
				<td class="label">Received</td>
				<td class="value">{{ $received_at ?? now()->toDateTimeString() }}</td>
			</tr>
		</table>

		<div class="footer">
			This email was generated from the contact form on your website.
		</div>
	</div>
</body>
</html>

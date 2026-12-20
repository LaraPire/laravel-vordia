# List of SMS API KEY Operators

Added this code to `.env`

### Sms.ir

```bash
VORDIA_SMS_DRIVER=smsir
SMSIR_API_KEY= Added API KEY
SMSIR_OTP_TEMPLATE_ID= Added OTP TEMPLATE ID
```

### Ghasedak.me

```bash
VORDIA_SMS_DRIVER=ghasedak
GHASEDAK_API_KEY= Added API KEY
GHASEDAK_OTP_TEMPLATE_ID= Added OTP TEMPLATE ID
```

### Melipayamak.com

```bash
VORDIA_SMS_DRIVER=melipayamak
MELIPAYAMAK_USERNAME=your_username
MELIPAYAMAK_PASSWORD=your_password
MELIPAYAMAK_PATTERN=your_pattern_code
```

### Faraz SMS

Official docs: [https://docs.farazsms.com](https://docs.farazsms.com)

The Faraz SMS pattern must define a `code` variable. OTP messages are sent with the pattern API.

```bash
VORDIA_SMS_DRIVER=farazsms
FARAZSMS_API_KEY=your_api_key
FARAZSMS_LINE_NUMBER=your_line_number
FARAZSMS_PATTERN_CODE=your_pattern_code
FARAZSMS_BASE_URL=https://api.iranpayamak.com
```

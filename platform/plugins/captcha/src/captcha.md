Captcha
In the Captcha section, you configure bot protection for forms across the site using reCAPTCHA or a math-based CAPTCHA.

reCAPTCHA Configuration:
- Enable Captcha — Enable or disable reCAPTCHA on supported forms.
- Captcha Type — Choose between reCAPTCHA v2 (checkbox challenge) or v3 (invisible score-based).
- Captcha Site Key — Your reCAPTCHA site key from the Google Console (max 120 characters).
- Captcha Secret — Your reCAPTCHA secret key from the Google Console (max 120 characters).

reCAPTCHA v3 Options (shown when v3 is selected):
- Hide Badge — Hide the reCAPTCHA badge icon from the frontend.
- Show Disclaimer — Display a privacy disclaimer text near protected forms.
- reCAPTCHA Score — The minimum risk score threshold required to pass (0.0 = allow all, 1.0 = block all non-human traffic).

Math Captcha:
- Enable Math Captcha — Enable a simple arithmetic challenge as an alternative to reCAPTCHA.

Per-Form Settings:
For each registered form in the system you can individually enable or disable:
- Enable reCAPTCHA for [Form] — Apply reCAPTCHA to this specific form.
- Enable Math Captcha for [Form] — Apply math CAPTCHA to this specific form.

Management:
You can switch between reCAPTCHA v2, v3, and math CAPTCHA at any time. Per-form toggles let you apply protection selectively without enabling it globally.

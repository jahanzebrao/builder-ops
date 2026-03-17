@component('mail::message')

# ✅ Audit Request Received!

Hi there,

We received your website audit request. Our team will scan **{{ $websiteUrl }}** and send you a full detailed report within **24 hours**.

---

## What happens next?

**Step 1 — We scan your site**
Our system checks 200+ technical points including speed, SEO, security, broken links, and UX issues.

**Step 2 — We prepare your report**
Every issue is documented with severity level and exact fix instructions.

**Step 3 — You receive the full report**
Delivered to **{{ $userEmail }}** with a video walkthrough included.

**Step 4 — We contact you with a fix plan**
Our team reaches out directly with a clear proposal to fix everything found.

---

@component('mail::button', ['url' => 'https://builderops.co', 'color' => 'primary'])
Visit Builder Ops
@endcomponent

If you have urgent questions, reply to this email or WhatsApp us directly.

Thanks,
**The Builder Ops Team**
jazzionfire5115@gmail.com | +92 306 092 7846

---
*You submitted **{{ $websiteUrl }}** for a free audit.*
*If this was not you, please ignore this email.*

@endcomponent
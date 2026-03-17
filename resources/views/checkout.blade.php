@extends('layouts.app')
@section('title', 'Checkout — ' . $planData['name'] . ' Plan — Builder Ops')
@section('content')

<style>
  .checkout-page {
    min-height: 100vh;
    background: #f7f9fc;
    padding-top: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .checkout-wrap {
    max-width: 960px;
    width: 100%;
    margin: 3rem auto;
    padding: 0 2rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    align-items: start;
  }
  .checkout-summary {
    background: white;
    border: 1px solid #e5eaf3;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 16px rgba(0,82,204,0.08);
  }
  .checkout-summary h2 {
    font-family: 'Syne', sans-serif;
    font-size: 1.4rem;
    font-weight: 800;
    color: #0a1628;
    margin-bottom: 0.25rem;
  }
  .checkout-summary .plan-badge {
    display: inline-block;
    background: #eff6ff;
    color: #0052cc;
    border: 1px solid #bfdbfe;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    margin-bottom: 1.5rem;
  }
  .checkout-price-row {
    display: flex;
    align-items: baseline;
    gap: 0.25rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e5eaf3;
  }
  .checkout-price-row .currency { font-size: 1.2rem; font-weight: 700; color: #0a1628; align-self: flex-start; margin-top: 6px; }
  .checkout-price-row .amount   { font-family: 'Syne', sans-serif; font-size: 3rem; font-weight: 800; color: #0a1628; line-height: 1; }
  .checkout-price-row .period   { font-size: 0.85rem; color: #6b7280; }
  .checkout-features { list-style: none; display: flex; flex-direction: column; gap: 0.6rem; }
  .checkout-features li {
    display: flex; align-items: center; gap: 0.65rem;
    font-size: 0.875rem; color: #374151;
  }
  .checkout-features li::before {
    content: '✓';
    width: 18px; height: 18px;
    background: #0052cc; color: white;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.55rem; font-weight: 800;
    flex-shrink: 0;
  }
  .checkout-guarantee {
    margin-top: 1.5rem;
    padding: 1rem;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    border-radius: 10px;
    display: flex; align-items: flex-start; gap: 0.75rem;
  }
  .checkout-guarantee p { font-size: 0.8rem; color: #065f46; line-height: 1.6; }

  /* Form side */
  .checkout-form-card {
    background: white;
    border: 1px solid #e5eaf3;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 16px rgba(0,82,204,0.08);
  }
  .checkout-form-card h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.2rem; font-weight: 700;
    color: #0a1628; margin-bottom: 1.5rem;
  }
  .form-group { margin-bottom: 1.25rem; }
  .form-group label {
    display: block;
    font-size: 0.82rem; font-weight: 600;
    color: #374151; margin-bottom: 0.4rem;
  }
  .form-group input,
  .form-group select,
  .form-group textarea {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1.5px solid #e5eaf3;
    border-radius: 10px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.9rem;
    color: #0a1628;
    outline: none;
    transition: border-color 0.2s;
    background: #f7f9fc;
  }
  .form-group input:focus,
  .form-group select:focus,
  .form-group textarea:focus {
    border-color: #0052cc;
    background: white;
  }
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }
  .form-divider {
    display: flex; align-items: center; gap: 1rem;
    margin: 1.5rem 0;
    font-size: 0.78rem; color: #9ca3af;
  }
  .form-divider::before,
  .form-divider::after {
    content: ''; flex: 1; height: 1px; background: #e5eaf3;
  }
  .payment-icons {
    display: flex; gap: 0.5rem; margin-bottom: 1.25rem;
  }
  .pay-icon {
    background: #f7f9fc; border: 1px solid #e5eaf3;
    border-radius: 6px; padding: 0.3rem 0.6rem;
    font-size: 0.72rem; font-weight: 700; color: #6b7280;
  }
  .btn-checkout {
    width: 100%;
    padding: 1rem;
    background: #0052cc;
    color: white;
    border: none;
    border-radius: 10px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 1rem; font-weight: 700;
    cursor: pointer;
    transition: all 0.22s;
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    box-shadow: 0 4px 14px rgba(0,82,204,0.35);
  }
  .btn-checkout:hover { background: #0041a8; transform: translateY(-2px); }
  .btn-checkout:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
  .secure-note {
    display: flex; align-items: center; justify-content: center; gap: 0.4rem;
    margin-top: 0.875rem;
    font-size: 0.75rem; color: #9ca3af;
  }
  .back-link {
    display: inline-flex; align-items: center; gap: 0.4rem;
    font-size: 0.82rem; color: #6b7280;
    text-decoration: none; margin-bottom: 1.5rem;
    transition: color 0.2s;
  }
  .back-link:hover { color: #0052cc; }

  @media (max-width: 768px) {
    .checkout-wrap { grid-template-columns: 1fr; }
  }
</style>

{{-- NAV --}}
<header>
  <nav id="navbar" style="position:fixed;top:0;left:0;right:0;z-index:1000;height:70px;display:flex;align-items:center;padding:0 2rem;background:rgba(255,255,255,0.95);backdrop-filter:blur(20px);border-bottom:1px solid #e5eaf3;">
    <div style="max-width:1200px;width:100%;margin:0 auto;display:flex;align-items:center;justify-content:space-between;">
      <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:0.6rem;text-decoration:none;">
        <div style="width:36px;height:36px;background:#0052cc;border-radius:6px;display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:800;color:white;">BO</div>
        <span style="font-family:'Syne',sans-serif;font-weight:800;font-size:1.2rem;color:#0a1628;">Builder<span style="color:#0052cc;">Ops</span></span>
      </a>
      <a href="{{ route('home') }}" style="font-size:0.85rem;color:#6b7280;text-decoration:none;">← Back to Home</a>
    </div>
  </nav>
</header>

<div class="checkout-page">
  <div class="checkout-wrap">

    {{-- LEFT — Plan Summary --}}
    <div class="checkout-summary">
      <a href="{{ route('home') }}#pricing" class="back-link">← Change plan</a>
      <h2>{{ $planData['name'] }} Plan</h2>
      <div class="plan-badge">Selected Plan</div>
      <div class="checkout-price-row">
        <span class="currency">$</span>
        <span class="amount">{{ number_format($planData['price']) }}</span>
        @if(isset($planData['billing']) && $planData['billing'] === 'monthly')
          <span class="period">/month</span>
        @else
          <span class="period">one-time</span>
        @endif
      </div>
      <ul class="checkout-features">
        @foreach($planData['features'] as $feature)
          <li>{{ $feature }}</li>
        @endforeach
      </ul>
      <div class="checkout-guarantee">
        <span style="font-size:1.2rem;">🛡️</span>
        <p><strong>100% Satisfaction Guarantee.</strong> If we don't deliver what's promised, you get a full refund — no questions asked.</p>
      </div>
    </div>

    {{-- RIGHT — Contact & Payment Form --}}
    <div class="checkout-form-card">
      <h3>Complete Your Order</h3>

      @if(session('order_success'))
        <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;padding:1rem;margin-bottom:1.5rem;color:#065f46;font-size:0.875rem;">
          ✓ {{ session('order_success') }}
        </div>
      @endif

      <form id="checkout-form" action="{{ route('checkout.order') }}" method="POST">
        @csrf
        <input type="hidden" name="plan" value="{{ $plan }}">
        <input type="hidden" name="amount" value="{{ $planData['price'] }}">

        <div class="form-row">
          <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name"
              value="{{ old('first_name') }}" required placeholder="Hassan">
            @error('first_name')<span style="color:#ef4444;font-size:0.75rem;">{{ $message }}</span>@enderror
          </div>
          <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name"
              value="{{ old('last_name') }}" required placeholder="Irshad">
            @error('last_name')<span style="color:#ef4444;font-size:0.75rem;">{{ $message }}</span>@enderror
          </div>
        </div>

        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email"
            value="{{ old('email') }}" required placeholder="hassanirshad@yourbusiness.com">
          @error('email')<span style="color:#ef4444;font-size:0.75rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label for="website">Your Website URL *</label>
          <input type="url" id="website" name="website"
            value="{{ old('website') }}" required placeholder="https://yourbusiness.com">
          @error('website')<span style="color:#ef4444;font-size:0.75rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label for="phone">WhatsApp / Phone</label>
          <input type="text" id="phone" name="phone"
            value="{{ old('phone') }}" placeholder="+92 306 0927846">
        </div>

        <div class="form-group">
          <label for="message">Anything specific you want us to focus on?</label>
          <textarea id="message" name="message" rows="3"
            placeholder="e.g. Our contact form is broken, site is very slow on mobile...">{{ old('message') }}</textarea>
        </div>

        <div class="form-divider">Payment Method</div>

        <div class="payment-icons">
          <span class="pay-icon">💳 Card</span>
          <span class="pay-icon">🏦 Bank</span>
          <span class="pay-icon">📱 JazzCash</span>
          <span class="pay-icon">💚 EasyPaisa</span>
        </div>

        <div class="form-group">
          <label for="payment_method">How would you like to pay? *</label>
          <select id="payment_method" name="payment_method" required>
            <option value="">Select payment method</option>
            <option value="bank_transfer">Bank Transfer (Pakistan)</option>
            <option value="jazzcash">JazzCash</option>
            <option value="easypaisa">EasyPaisa</option>
            <option value="paypal">PayPal (International)</option>
            <option value="card">Credit / Debit Card</option>
          </select>
          @error('payment_method')<span style="color:#ef4444;font-size:0.75rem;">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="btn-checkout" id="checkout-btn">
          <span id="btn-text">Confirm Order — ${{ number_format($planData['price']) }}</span>
        </button>

        <p class="secure-note">🔒 Your information is 100% secure and confidential</p>
      </form>
    </div>

  </div>
</div>

<script>
  document.getElementById('checkout-form').addEventListener('submit', function() {
    const btn = document.getElementById('checkout-btn');
    const txt = document.getElementById('btn-text');
    btn.disabled = true;
    txt.textContent = 'Processing...';
  });
</script>

@endsection
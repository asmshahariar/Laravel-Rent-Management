# Payment Gateway Setup Guide

## bKash Integration

### 1. Get bKash Credentials
- Register at [bKash Developer Portal](https://developer.bka.sh/)
- Get your App Key, App Secret, Username, and Password
- Get your Merchant ID

### 2. Environment Variables
Add these to your `.env` file:

```env
# bKash Configuration
BKASH_SANDBOX=true
BKASH_APP_KEY=your_bkash_app_key_here
BKASH_APP_SECRET=your_bkash_app_secret_here
BKASH_USERNAME=your_bkash_username_here
BKASH_PASSWORD=your_bkash_password_here
BKASH_MERCHANT_ID=your_bkash_merchant_id_here
```

### 3. Production Setup
For production, set:
```env
BKASH_SANDBOX=false
```

### 4. API Request Format
The bKash API expects credentials in the request body:
```json
{
    "app_key": "your_app_key",
    "app_secret": "your_app_secret", 
    "username": "your_username",
    "password": "your_password"
}
```

### 5. Fallback to Manual Payment
If bKash credentials are not configured or API fails, the system automatically falls back to manual payment processing.

## Nagad Integration

### 1. Get Nagad Credentials
- Register at [Nagad Developer Portal](https://developer.nagad.com.bd/)
- Get your Merchant ID and Private Key
- Get Nagad's Public Key

### 2. Environment Variables
Add these to your `.env` file:

```env
# Nagad Configuration
NAGAD_SANDBOX=true
NAGAD_MERCHANT_ID=your_nagad_merchant_id_here
NAGAD_MERCHANT_PRIVATE_KEY="-----BEGIN PRIVATE KEY-----\nYour private key here\n-----END PRIVATE KEY-----"
NAGAD_PUBLIC_KEY="-----BEGIN PUBLIC KEY-----\nNagad public key here\n-----END PUBLIC KEY-----"
NAGAD_MERCHANT_NUMBER=01783632543
```

### 3. Production Setup
For production, set:
```env
NAGAD_SANDBOX=false
```

## Features Implemented

### Automatic Payment Processing
- ✅ bKash API integration
- ✅ Nagad API integration
- ✅ Automatic payment verification
- ✅ Real-time payment status updates
- ✅ Automatic subscription activation

### Payment Flow
1. User selects payment method (bKash/Nagad)
2. System creates payment with gateway
3. User redirected to gateway payment page
4. User completes payment
5. Gateway redirects back with payment status
6. System verifies payment and activates subscription

### Security Features
- ✅ Signature verification for Nagad
- ✅ Token-based authentication for bKash
- ✅ Secure callback handling
- ✅ Payment status validation
- ✅ Error logging and handling

## Testing

### Sandbox Mode
Both gateways support sandbox mode for testing:
- Use test credentials provided by the gateways
- Test payments won't charge real money
- Full payment flow testing available

### Production Mode
- Use live credentials from the gateways
- Real money transactions
- Full production features

## Support

For issues with payment integration:
1. Check the logs in `storage/logs/laravel.log`
2. Verify your credentials are correct
3. Ensure callback URLs are accessible
4. Contact gateway support for API issues

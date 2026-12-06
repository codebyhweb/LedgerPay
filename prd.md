Now we're designing the actual **LedgerPay financial services platform**, not just an airtime and wallet application.

With products such as Social Boost, Virtual Cards, Virtual Phone Numbers and future digital services, I recommend building LedgerPay as a **multi-product fintech super-app**.

The most important architectural decision is that LedgerPay should have a central dashboard and a modular product ecosystem. Every new product we introduce should fit into the existing application without requiring us to redesign the entire platform.

I would create three separate products:

1. **LedgerPay Public Website** – marketing, company information and customer acquisition.
2. **LedgerPay Web App** – complete browser-based customer platform.
3. **LedgerPay Mobile App** – Android and iOS customer application.

Below is the full page and screen structure for the Web App and Mobile App.

# 1. LedgerPay Web App

The web app will be the complete customer platform, accessible through a browser.

## A. Authentication and account access

(Core functionality)

| No. | Page                        | What it contains                                                  |
| --- | --------------------------- | ----------------------------------------------------------------- |
| 1   | Welcome / Get Started       | Introduction, login and registration options.                     |
| 2   | Sign Up                     | Full name, email, phone number, password and acceptance of terms. |
| 3   | Login                       | Email/phone, password and remember-me option.                     |
| 4   | OTP Verification            | Phone/email verification and resend OTP.                          |
| 5   | Forgot Password             | Account recovery request.                                         |
| 6   | Reset Password              | New password and confirmation.                                    |
| 7   | Complete Profile            | Date of birth, address and personal details.                      |
| 8   | Identity Verification (KYC) | BVN, NIN, identity checks and verification status.                |
| 9   | Verification Result         | Approved, pending, rejected and resubmission states.              |
| 10  | Two-Factor Authentication   | Additional account security and verification settings.            |
| 11  | Active Sessions             | Devices, browsers and login activity.                             |

## B. Main dashboard

(Core functionality)

| No. | Page              | What it contains                                                                           |
| --- | ----------------- | ------------------------------------------------------------------------------------------ |
| 12  | Main Dashboard    | Welcome message, wallet balance, quick actions, recent transactions and product shortcuts. |
| 13  | Wallet Overview   | Available balance, pending balance, account information and wallet activity.               |
| 14  | Notifications     | Transaction alerts, security notifications, promotions and announcements.                  |
| 15  | Global Search     | Search transactions, products, services and help articles.                                 |
| 16  | Activity Overview | Recent activity, spending summaries and transaction statistics.                            |

## C. Wallet and banking

| No. | Page                        | What it contains                                                       |
| --- | --------------------------- | ---------------------------------------------------------------------- |
| 17  | Wallet                      | Main wallet balance and available actions.                             |
| 18  | Add Money                   | Funding methods and payment instructions.                              |
| 19  | Bank Transfer Funding       | Customer's assigned virtual account details and transfer instructions. |
| 20  | Card Funding                | Add money through supported debit/credit cards.                        |
| 21  | Withdraw Money              | Withdrawal amount and destination account.                             |
| 22  | Bank Account Management     | Add, verify, edit and remove beneficiary accounts.                     |
| 23  | Transfer Money              | Transfer funds to another bank account.                                |
| 24  | LedgerPay-to-LedgerPay Transfer | Send money to another LedgerPay user, if enabled.                        |
| 25  | Beneficiaries               | Saved transfer recipients.                                             |
| 26  | Transaction Confirmation    | Review transaction details before authorization.                       |
| 27  | Transaction Receipt         | Successful, failed and pending transaction receipts.                   |
| 28  | Wallet Statements           | Downloadable wallet statements and transaction history.                |
| 29  | Transaction Limits          | Applicable daily, monthly and per-transaction limits.                  |

## D. Airtime and data

| No. | Page                      | What it contains                            |
| --- | ------------------------- | ------------------------------------------- |
| 30  | Airtime Dashboard         | Network selection and recharge options.     |
| 31  | Buy Airtime               | Network, phone number and amount.           |
| 32  | Data Dashboard            | Available networks and data plans.          |
| 33  | Buy Data                  | Network, phone number and bundle selection. |
| 34  | Data Plan Details         | Plan validity, price and data allowance.    |
| 35  | Airtime/Data Confirmation | Review purchase before payment.             |
| 36  | Airtime/Data Receipt      | Transaction result and reference.           |
| 37  | Saved Phone Numbers       | Manage frequently used phone numbers.       |

## E. Electricity and cable TV

| No. | Page                  | What it contains                                      |
| --- | --------------------- | ----------------------------------------------------- |
| 38  | Electricity Dashboard | Supported electricity distribution companies.         |
| 39  | Electricity Payment   | Select provider, meter type, meter number and amount. |
| 40  | Meter Verification    | Validate meter details and customer information.      |
| 41  | Electricity Receipt   | Payment status, token and transaction details.        |
| 42  | Cable TV Dashboard    | Supported television providers.                       |
| 43  | TV Subscription       | Smartcard/IUC number, package and duration.           |
| 44  | Decoder Verification  | Customer and subscription verification.               |
| 45  | Cable TV Confirmation | Review subscription details.                          |
| 46  | Cable TV Receipt      | Subscription result and transaction reference.        |

## F. Social Boost

(Additional product)

Social Boost should be a dedicated product section rather than just another bill-payment option.

| No. | Page                        | What it contains                                                    |
| --- | --------------------------- | ------------------------------------------------------------------- |
| 47  | Social Boost Dashboard      | Overview of available social media services.                        |
| 48  | Social Platforms            | Instagram, Facebook, TikTok, YouTube and other supported platforms. |
| 49  | Service Catalogue           | Available promotion services and packages.                          |
| 50  | Service Details             | Description, delivery method, quantity, pricing and requirements.   |
| 51  | Create Boost Order          | Enter post/profile/video URL, quantity and order requirements.      |
| 52  | Order Confirmation          | Review service and payment details.                                 |
| 53  | Boost Order Tracking        | Pending, processing, completed, partial and failed statuses.        |
| 54  | Boost Order History         | Previous campaigns and purchases.                                   |
| 55  | Social Boost Wallet/Balance | Product-specific credit, only if we decide to introduce it.         |
| 56  | Social Boost Support        | Report failed, delayed or incomplete orders.                        |

Important: Build this around legitimate promotional services and platform-compliant marketing. Don't promise fake engagement or guaranteed results.

## G. Virtual Cards

(Future phase)

| No. | Page                    | What it contains                                             |
| --- | ----------------------- | ------------------------------------------------------------ |
| 57  | Virtual Cards Dashboard | Card overview and available card actions.                    |
| 58  | Create Virtual Card     | Select supported card type and currency.                     |
| 59  | Card Details            | Cardholder information and issuance details.                 |
| 60  | Card Management         | Active, frozen, blocked and expired cards.                   |
| 61  | View Card Details       | Securely reveal card number, expiry and CVV where permitted. |
| 62  | Fund Virtual Card       | Add funds from an eligible LedgerPay balance.                  |
| 63  | Withdraw Card Balance   | Supported card-to-wallet withdrawals, if permitted.          |
| 64  | Freeze / Unfreeze Card  | Temporarily disable and reactivate a card.                   |
| 65  | Card Transactions       | View card spending and merchant information.                 |
| 66  | Card Settings           | Limits, notifications and security controls.                 |
| 67  | Card Termination        | Permanently close a card.                                    |

Card issuing, currencies, funding and withdrawal functionality will depend on the selected issuer and applicable regulations.

## H. Virtual Phone Numbers

(Future phase)

| No. | Page                      | What it contains                                      |
| --- | ------------------------- | ----------------------------------------------------- |
| 68  | Virtual Numbers Dashboard | Active numbers, available numbers and usage overview. |
| 69  | Browse Numbers            | Available countries and number types.                 |
| 70  | Select Country            | Choose supported country.                             |
| 71  | Select Number / Service   | Choose available number and supported use case.       |
| 72  | Number Details            | Price, validity, capabilities and limitations.        |
| 73  | Purchase Number           | Confirm number purchase.                              |
| 74  | SMS Inbox                 | Receive and view supported incoming messages.         |
| 75  | Active Numbers            | Manage currently active numbers.                      |
| 76  | Number Renewal            | Extend number validity where supported.               |
| 77  | Number History            | Previous purchases and expired numbers.               |
| 78  | Number Management         | Release, cancel or manage numbers.                    |

The platform must enforce provider restrictions and applicable laws. We should not market these numbers as a way to bypass identity verification or service restrictions.

## I. Future digital products

Rather than building a new section for every product, create a reusable product framework.

| No. | Page                          | What it contains                                                      |
| --- | ----------------------------- | --------------------------------------------------------------------- |
| 79  | Explore Products              | Central catalogue of all LedgerPay products.                            |
| 80  | Product Categories            | Group products by financial services, digital services and lifestyle. |
| 81  | Product Details               | Reusable details page for individual products.                        |
| 82  | Coming Soon                   | Upcoming LedgerPay services and availability notifications.             |
| 83  | Product Purchase Confirmation | Standardized checkout and confirmation.                               |
| 84  | Product Order History         | Unified history of non-wallet product purchases.                      |

This is important for future products such as gift cards, subscriptions, digital vouchers and other services.

## J. Transaction management

Every LedgerPay product should have a unified transaction system.

| No. | Page                  | What it contains                                      |
| --- | --------------------- | ----------------------------------------------------- |
| 85  | All Transactions      | Every wallet, transfer and product transaction.       |
| 86  | Transaction Details   | Amount, reference, date, provider and status.         |
| 87  | Transaction Filters   | Filter by date, product, status and transaction type. |
| 88  | Pending Transactions  | Transactions awaiting provider confirmation.          |
| 89  | Failed Transactions   | Failed purchases and available resolution actions.    |
| 90  | Refunds and Reversals | Refund history, reversal status and explanations.     |
| 91  | Download Transactions | Export transaction records and statements.            |

## K. Rewards and promotions

| No. | Page               | What it contains                              |
| --- | ------------------ | --------------------------------------------- |
| 92  | Rewards Dashboard  | Available rewards and promotional benefits.   |
| 93  | Referral Programme | Referral code, sharing and referral status.   |
| 94  | Referral History   | Invited users and eligible referral activity. |
| 95  | Promo Codes        | Redeem available promotional codes.           |
| 96  | Offers             | Active discounts and special offers.          |
| 97  | Rewards History    | Earned, redeemed and expired rewards.         |

## L. Profile and account settings

| No. | Page                     | What it contains                                     |
| --- | ------------------------ | ---------------------------------------------------- |
| 98  | My Profile               | Personal information and account details.            |
| 99  | Edit Profile             | Update permitted profile information.                |
| 100 | Personal Verification    | KYC details and verification status.                 |
| 101 | Security Settings        | Password, PIN, 2FA and authentication settings.      |
| 102 | Change Password          | Update account password.                             |
| 103 | Transaction PIN          | Create and change transaction PIN.                   |
| 104 | Biometric Settings       | Configure supported biometric authentication.        |
| 105 | Notification Preferences | Manage email, SMS and push notifications.            |
| 106 | Privacy Settings         | Manage consent and privacy preferences.              |
| 107 | Language and Region      | Language, currency display and regional preferences. |
| 108 | Linked Accounts          | Manage linked bank accounts and payment methods.     |
| 109 | Account Limits           | View applicable account restrictions.                |
| 110 | Account Deactivation     | Temporarily deactivate account or request closure.   |

## M. Help and customer support

| No. | Page                       | What it contains                                    |
| --- | -------------------------- | --------------------------------------------------- |
| 111 | Help Center                | Searchable customer knowledge base.                 |
| 112 | FAQs                       | Common product and account questions.               |
| 113 | Contact Support            | Submit a support request.                           |
| 114 | Create Support Ticket      | Report a specific issue.                            |
| 115 | My Support Tickets         | View previous complaints and replies.               |
| 116 | Ticket Details             | Conversation and resolution status.                 |
| 117 | Report Transaction Problem | Submit transaction-related complaints.              |
| 118 | Security Report            | Report suspicious activity or compromised accounts. |
| 119 | Service Status             | Service availability and reported incidents.        |

## Web App total

# 119 pages

A comprehensive functional sitemap, including future product modules. Some pages will share reusable templates and not require 119 separately designed layouts.

---

# 2. LedgerPay Mobile App

The mobile app should provide almost all the same customer capabilities as the web app, but the navigation and experience should be designed specifically for phones.

I recommend a five-item bottom navigation:

**Home**

Products

Activity

Rewards

Profile

---

Proposed LedgerPay mobile bottom navigation

## A. Authentication and onboarding

| No. | Screen                 | What it contains                           |
| --- | ---------------------- | ------------------------------------------ |
| 1   | Splash Screen          | LedgerPay logo and loading animation.        |
| 2   | Onboarding             | Introduction to LedgerPay's capabilities.    |
| 3   | Welcome                | Sign up and login.                         |
| 4   | Registration           | Create a new account.                      |
| 5   | Login                  | Account access.                            |
| 6   | OTP Verification       | Verify email or phone number.              |
| 7   | Forgot Password        | Account recovery.                          |
| 8   | Reset Password         | Set new password.                          |
| 9   | Profile Setup          | Complete personal details.                 |
| 10  | KYC Verification       | Identity verification.                     |
| 11  | Verification Status    | Show verification progress.                |
| 12  | Create Transaction PIN | Set transaction authorization PIN.         |
| 13  | Biometric Setup        | Enable fingerprint or face authentication. |

## B. Home and navigation

| No. | Screen              | What it contains                                              |
| --- | ------------------- | ------------------------------------------------------------- |
| 14  | Home Dashboard      | Balance, shortcuts, products, promotions and recent activity. |
| 15  | Wallet Overview     | Balance and wallet actions.                                   |
| 16  | Product Marketplace | Browse all LedgerPay services.                                  |
| 17  | Product Categories  | Browse service categories.                                    |
| 18  | Global Search       | Find products and transactions.                               |
| 19  | Notifications       | All notifications.                                            |
| 20  | Quick Actions       | Frequently used operations.                                   |

## C. Wallet and transfers

| No. | Screen                  | What it contains                                 |
| --- | ----------------------- | ------------------------------------------------ |
| 21  | Wallet                  | Available and pending balance.                   |
| 22  | Add Money               | Wallet funding options.                          |
| 23  | Virtual Account Details | Assigned bank account and transfer instructions. |
| 24  | Card Funding            | Fund wallet using supported cards.               |
| 25  | Withdraw                | Withdraw money to a bank account.                |
| 26  | Bank Transfer           | Send money to another bank.                      |
| 27  | Select Bank             | Bank list and search.                            |
| 28  | Verify Account          | Validate recipient details.                      |
| 29  | Transfer Confirmation   | Confirm transaction.                             |
| 30  | Transfer Receipt        | Transaction result.                              |
| 31  | Beneficiaries           | Manage saved recipients.                         |
| 32  | Wallet History          | Wallet transactions.                             |
| 33  | Wallet Statement        | View and download statements.                    |

## D. Airtime, data and bills

| No. | Screen               | What it contains                          |
| --- | -------------------- | ----------------------------------------- |
| 34  | Airtime              | Select network and amount.                |
| 35  | Buy Airtime          | Enter number and purchase.                |
| 36  | Data                 | Browse network data bundles.              |
| 37  | Buy Data             | Select plan and phone number.             |
| 38  | Data Plan Details    | Validity and pricing.                     |
| 39  | Electricity          | Select distribution company.              |
| 40  | Electricity Payment  | Meter information and amount.             |
| 41  | Meter Verification   | Confirm meter information.                |
| 42  | Electricity Receipt  | Payment token and status.                 |
| 43  | Cable TV             | Select television provider.               |
| 44  | TV Subscription      | Enter decoder details and select package. |
| 45  | Decoder Verification | Confirm subscriber information.           |
| 46  | TV Receipt           | Subscription confirmation.                |

## E. Social Boost

| No. | Screen               | What it contains                       |
| --- | -------------------- | -------------------------------------- |
| 47  | Social Boost Home    | Overview of social promotion services. |
| 48  | Select Platform      | Choose social network.                 |
| 49  | Service Catalogue    | Available promotion services.          |
| 50  | Service Details      | Service requirements and pricing.      |
| 51  | Create Order         | Submit content URL and quantity.       |
| 52  | Order Confirmation   | Review order.                          |
| 53  | Order Tracking       | Monitor delivery.                      |
| 54  | Order History        | Previous purchases.                    |
| 55  | Social Boost Support | Report order problems.                 |

## F. Virtual Cards

| No. | Screen             | What it contains                   |
| --- | ------------------ | ---------------------------------- |
| 56  | Virtual Cards Home | Overview of cards.                 |
| 57  | Create Card        | Card creation process.             |
| 58  | Card Details       | Card issuance details.             |
| 59  | My Cards           | List of active and inactive cards. |
| 60  | View Card          | Secure card details.               |
| 61  | Fund Card          | Add card funds.                    |
| 62  | Freeze Card        | Temporarily disable card.          |
| 63  | Card Transactions  | Spending history.                  |
| 64  | Card Settings      | Limits and security.               |
| 65  | Close Card         | Terminate card.                    |

## G. Virtual Phone Numbers

| No. | Screen               | What it contains           |
| --- | -------------------- | -------------------------- |
| 66  | Virtual Numbers Home | Overview of numbers.       |
| 67  | Browse Numbers       | Available countries.       |
| 68  | Select Country       | Country selection.         |
| 69  | Select Service       | Choose permitted use case. |
| 70  | Number Details       | Pricing and validity.      |
| 71  | Purchase Number      | Confirm purchase.          |
| 72  | SMS Inbox            | View incoming messages.    |
| 73  | Active Numbers       | Manage active numbers.     |
| 74  | Renew Number         | Extend validity.           |
| 75  | Number History       | Previous numbers.          |
| 76  | Release Number       | Release or cancel number.  |

## H. Other digital products

| No. | Screen                | What it contains                      |
| --- | --------------------- | ------------------------------------- |
| 77  | Explore Products      | Complete LedgerPay product marketplace. |
| 78  | Product Details       | Individual product information.       |
| 79  | Product Checkout      | Review and pay for purchases.         |
| 80  | Purchase Result       | Successful, failed or pending result. |
| 81  | Coming Soon           | Upcoming products.                    |
| 82  | Product Order History | Digital product purchases.            |

## I. Transactions and activity

| No. | Screen                | What it contains              |
| --- | --------------------- | ----------------------------- |
| 83  | All Activity          | Unified activity timeline.    |
| 84  | Transaction History   | All financial transactions.   |
| 85  | Transaction Details   | Full transaction information. |
| 86  | Transaction Filters   | Search and filter.            |
| 87  | Pending Transactions  | Awaiting confirmation.        |
| 88  | Failed Transactions   | Failed payments.              |
| 89  | Refunds and Reversals | Refund tracking.              |
| 90  | Transaction Receipt   | Share and save receipt.       |

## J. Rewards and referrals

| No. | Screen             | What it contains        |
| --- | ------------------ | ----------------------- |
| 91  | Rewards Home       | Rewards overview.       |
| 92  | Referral Programme | Referral link and code. |
| 93  | Referral History   | Referral status.        |
| 94  | Promo Codes        | Redeem promo codes.     |
| 95  | Offers             | Available promotions.   |
| 96  | Rewards History    | Previous rewards.       |

## K. Profile, security and support

| No. | Screen                   | What it contains                     |
| --- | ------------------------ | ------------------------------------ |
| 97  | My Profile               | Customer details.                    |
| 98  | Edit Profile             | Update information.                  |
| 99  | Verification Details     | KYC status.                          |
| 100 | Security Settings        | Account security.                    |
| 101 | Change Password          | Update password.                     |
| 102 | Change PIN               | Update transaction PIN.              |
| 103 | Biometric Settings       | Fingerprint/face settings.           |
| 104 | Notification Settings    | Manage notifications.                |
| 105 | Privacy Settings         | Privacy controls.                    |
| 106 | Linked Accounts          | Bank accounts and cards.             |
| 107 | Account Limits           | Applicable limits.                   |
| 108 | Help Center              | Search help articles.                |
| 109 | FAQs                     | Common questions.                    |
| 110 | Contact Support          | Customer support.                    |
| 111 | Create Support Ticket    | Submit complaint.                    |
| 112 | My Tickets               | Support history.                     |
| 113 | Ticket Details           | Support conversation.                |
| 114 | Report Transaction Issue | Transaction complaint.               |
| 115 | Security Report          | Report suspicious activity.          |
| 116 | Service Status           | Product availability.                |
| 117 | Account Deactivation     | Account closure request.             |
| 118 | About LedgerPay            | Company information and app version. |

## Mobile App total

# 118 screens

Includes current and future product modules. Several screens will be reusable components rather than completely independent designs.

# 3. Additional systems that both apps need

Beyond the customer-facing pages, LedgerPay needs some common application-wide functionality.

| Feature                  | Web App               | Mobile App                |
| ------------------------ | --------------------- | ------------------------- |
| Dark/light theme         | Yes                   | Yes                       |
| Push notifications       | Browser notifications | Native push notifications |
| Transaction PIN          | Yes                   | Yes                       |
| Biometric login          | Where supported       | Yes                       |
| Receipt sharing          | Download / share      | Native sharing            |
| Deep links               | Yes                   | Yes                       |
| Offline access           | Limited               | Cached information        |
| Session management       | Yes                   | Yes                       |
| Multi-language readiness | Yes                   | Yes                       |
| Responsive interface     | Yes                   | Mobile-first              |

## 4. Recommended product architecture

I strongly recommend organizing LedgerPay around these modules:

# ledgerpay

One platform. Multiple services.

**Customer Application**

Web App · Android · iOS

**Financial Services**

Wallet · Transfers · Bills

**Social Services**

Social Boost · Promotions

**Digital Products**

Virtual Cards · Phone Numbers

**Future Products**

Gift Cards · Subscriptions

**Shared LedgerPay Backend**

Accounts · Wallet Ledger · Orders · Payments · Notifications · Provider Integrations

### The most important architectural rule

Each product should have its own module, but all products should use shared infrastructure.

For example:

- One customer account across all products.
- One central wallet, subject to the regulated wallet arrangement.
- One transaction PIN and authentication system.
- One unified transaction history.
- One notification system.
- One customer support system.
- One payment and checkout engine.
- Separate product-specific order records.

This means a customer can buy data, order a social boost, purchase a virtual phone number and eventually create a virtual card using the same LedgerPay account.

Do not create separate customer accounts for each product.

# 5. Development priorities

Although we have listed 119 web pages and 118 mobile screens, I wouldn't develop everything simultaneously.

My recommended rollout:

| Phase   | Products and functionality                                                                                       |
| ------- | ---------------------------------------------------------------------------------------------------------------- |
| Phase 1 | Authentication, KYC, wallet, funding, transfers, airtime, data, electricity, cable TV, transactions and support. |
| Phase 2 | Social Boost, product marketplace, unified orders and rewards.                                                   |
| Phase 3 | Virtual Cards, issuer integration and card management.                                                           |
| Phase 4 | Virtual Phone Numbers, SMS inbox and number management.                                                          |
| Phase 5 | Gift cards, subscriptions and additional digital products.                                                       |

The underlying architecture should support all five phases from the beginning, even when some products are not yet available.

# 6. One more thing: LedgerPay Admin Panel

We should build a separate internal administration application. It is not part of the 119 customer web pages.

It will need its own modules for:

1. Admin dashboard.
2. Customer management.
3. KYC management.
4. Wallet and ledger management.
5. Deposits and withdrawals.
6. Bank transfers.
7. Airtime and data management.
8. Electricity and cable TV.
9. Social Boost providers and orders.
10. Virtual card management.
11. Virtual phone number management.
12. Product and service catalogue.
13. API provider management.
14. Provider routing and failover.
15. Transaction monitoring.
16. Reconciliation.
17. Refunds and reversals.
18. Pricing and profit-margin management.
19. Rewards and referrals.
20. Support tickets.
21. Notifications and announcements.
22. Reports and analytics.
23. Staff accounts and permissions.
24. Audit logs.
25. System configuration.

For LedgerPay, the **API provider management and profit-margin management modules are particularly important**. You should be able to change a bill provider, configure customer selling prices and see the gross profit per service without changing application code.

---

## 7. My final recommendation

(Recommended direction)

Build LedgerPay as one multi-product fintech ecosystem with:

- A responsive web application.
- A dedicated Android and iOS application.
- A separate administration panel.
- A shared backend and database.
- A modular product and provider integration architecture.

Don't make the mistake of designing each product as an independent application. LedgerPay should feel like one ecosystem with multiple services.

The next useful deliverable is a complete screen-by-screen PRD covering the customer web app, mobile app, admin panel, navigation, interactions, permissions and empty/loading/error states.

I can prepare that as the master implementation specification for Claude Code, keeping all five product phases in scope.

Prepare LedgerPay master app PRD
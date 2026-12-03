<p align="center"></p>

<p align="center">
   <a href="https://themeselection.com/item/sneat-dashboard-free-laravel/" target="_blank">
      <img src="https://cdn.themeselection.com/ts-assets/sneat/logo/logo.png" alt="sneat-logo" width="60px" height="auto">
   </a>
</p>

<h1 align="center">
   <a href="https://themeselection.com/item/sneat-dashboard-free-laravel/" target="_blank" align="center">
      Sneat - Free Bootstrap 5 HTML Laravel Admin Template
   </a>
</h1>

<p align="center">Most Powerful & Comprehensive Free Bootstrap 5 HTML Laravel Admin Dashboard Template built for developers!</p>

<p align="center">
  <a href="https://github.com/themeselection/sneat-bootstrap-html-laravel-admin-template-free/blob/main/LICENSE">
    <img src="https://img.shields.io/github/license/themeselection/sneat-html-laravel-admin-template-free" alt="license">
  </a>
  <a href="https://github.com/themeselection/sneat-bootstrap-html-laravel-admin-template-free/releases/">
    <img src="https://img.shields.io/github/release/themeselection/sneat-bootstrap-html-laravel-admin-template-free.svg" alt="GitHub release">
  </a>
  <a href="https://github.com/themeselection/sneat-bootstrap-html-laravel-admin-template-free/issues">
    <img src="https://img.shields.io/github/issues/themeselection/sneat-bootstrap-html-laravel-admin-template-free.svg" alt="GitHub issues">
  </a>
  <a href="https://github.com/themeselection/sneat-bootstrap-html-laravel-admin-template-free/issues">
    <img src="https://img.shields.io/github/issues-closed/themeselection/sneat-bootstrap-html-laravel-admin-template-free.svg" alt="GitHub closed issues">
  </a>
  <a href="https://twitter.com/Theme_Selection" target="_blank">
    <img alt="Twitter Follow" src="https://img.shields.io/twitter/follow/Theme_Selection">
  </a>
</p>

<kbd>[![Sneat - Bootstrap 5 HTML Laravel Admin Template Demo Screenshot](https://cdn.themeselection.com/ts-assets/sneat/sneat-bootstrap-laravel-admin-template-free/marketing/sneat-bootstrap-laravel-admin-template-free-github.png)](https://themeselection.com/item/sneat-free-bootstrap-html-laravel-admin-template/)</kbd>

## Introduction 🚀

If you’re a developer looking for the most Powerful & comprehensive [**Free Bootstrap 5 HTML Laravel Admin Template**](https://themeselection.com/item/sneat-dashboard-free-laravel/) built for developers, rich with features, and highly customizable look no further than Sneat. We’ve followed the highest industry standards to bring you the very best admin template that is not only fast and easy to use but highly scalable. Offering ultimate convenience and flexibility, you’ll be able to build whatever application you want with very little hassle.

Build premium quality applications with ease. Use our innovative **[Laravel admin template](https://themeselection.com/item/category/laravel-admin-templates/)** to create eye-catching, high-quality WebApps. Your apps will be completely responsive, ensuring they’ll look stunning and function flawlessly on desktops, tablets, and mobile devices.

[View Demo](https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/)

## Installation ⚒️

Installing and running Sneat is super easy, please Follow below steps and you will be ready to rock 🤘

1. Open the terminal in your root directory of Sneat Laravel.
2. Use the following command to install the composer

```bash
composer install
```

3. Run the following command to generate the key

```bash
php artisan key:generate
```

4. By running the following command, you will be able to get all the dependencies in your **node_modules** folder:

```bash
yarn
```

5. To run the project, you need to run the following command in the project directory. It will compile JavaScript and Styles.

```bash
yarn dev
```

6. To serve the application, you need to run the following command in the project directory

```bash
php artisan serve
```

7. Now navigate to the given address, and you will see your application is running.🥳

## Running the project locally

### One-time setup

Run these commands from the project root in PowerShell. Create `.env` from `.env.example` only if you do not already have a local `.env`, and set the database and Firebase values before migrating.

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
npm install
php artisan migrate
php artisan config:clear
```

Run `php artisan key:generate` only if `APP_KEY` is empty in `.env`; do not regenerate an existing key. Run `php artisan migrate` again after pulling changes that add migrations.

### Start the services

Keep each process running in its own terminal window:

**Terminal 1 — Laravel web server**

```powershell
php artisan serve
```

**Terminal 2 — queued jobs, including dashboard Firebase pushes**

```powershell
php artisan queue:work
```

**Terminal 3 — scheduled charging simulation and reservation reminders**

```powershell
php artisan schedule:work
```

**Terminal 4 — frontend assets during development**

```powershell
npm run dev
```

For local Stripe webhook testing, use an additional terminal:

```powershell
stripe listen --events "payment_intent.succeeded,payment_intent.payment_failed,payment_intent.canceled" --forward-to "http://127.0.0.1:8000/api/stripe/webhook"
```

## Stripe mobile payments

Set `STRIPE_PUBLIC` and `STRIPE_SECRET` in `.env` to your Stripe test-mode keys. Run the migrations and start the API:

```bash
php artisan migrate
php artisan config:clear
php artisan serve
```

The signed-in mobile user requests a PaymentIntent from `POST /api/stripe/payment-intent` with an `amount` in USD, using their API bearer token. The API returns a `client_secret`, the Stripe `payment_intent_id`, the publishable key, and `amount_cents`. Use those with Stripe's native mobile SDK (for example, PaymentSheet) to collect and confirm the card payment in the app; the API does not redirect to Stripe Checkout. Query `GET /api/stripe/payments/{payment_id}` to check the payment status and `payment_intent_id`, or `GET /api/wallet` to get the authenticated user's wallet balance in cents.

Forward webhook events in another terminal. Copy the `whsec_...` secret it prints into `.env` as `STRIPE_WEBHOOK_SECRET`, then run `php artisan config:clear`:

```bash
stripe login
stripe listen --events payment_intent.succeeded,payment_intent.payment_failed,payment_intent.canceled --forward-to http://127.0.0.1:8000/api/stripe/webhook
```

Use Stripe's test card `4242 4242 4242 4242`, any future expiry date, and any CVC in the mobile payment UI. The wallet is credited only after the signed `payment_intent.succeeded` event is received.

## Notifications

Configure `FIREBASE_CREDENTIALS` to point to a Firebase Admin SDK service-account file for project `ev-reservation-f40ef`, then copy that project's Firebase Web App settings and Web Push certificate key into the `FIREBASE_WEB_*` variables in `.env`. The service worker loads the same public config from the application, so it does not contain a second project configuration. Keep the service-account JSON file private and out of Git.

Authenticated dashboard users with the `support staff`, `station manager`, or `Super Admin` role can register their browser for Firebase push notifications. The app persists mobile-user notifications for reservation confirmation/cancellation/reminders, charging start/completion, and successful/failed payments. Reservation reminders default to 30 minutes before the reservation and can be changed with `RESERVATION_REMINDER_MINUTES`. When a simulated session reaches its target SOC, a Firebase push is queued for dashboard staff to stop charging manually.

Mobile clients can list notifications with `GET /api/notifications`, list unread notifications only with `GET /api/notifications/unread`, mark one read with `PATCH /api/notifications/{notification_id}/read`, and mark all read with `PATCH /api/notifications/read-all`. These routes require the user's API bearer token. List endpoints return paginated notifications with only `id`, `event`, `title`, `body`, `data`, `read_at`, and `created_at`; `data` contains event-specific details. Ticket status and reply changes do not currently send notifications.

### Use notification routes in Postman

Set `baseUrl` to `http://127.0.0.1:8000`. All notification routes require the user's API bearer token. In Postman, select **Authorization → Bearer Token** and paste the token returned by login.

#### Get a token

Create a request:

- **Method:** `POST`
- **URL:** `{{baseUrl}}/api/login`
- **Body:** raw JSON

```json
{
  "phone_number": "YOUR_VERIFIED_PHONE_NUMBER",
  "password": "YOUR_PASSWORD"
}
```

Copy the `token` from the successful response. Use that token for each request below.

#### List all notifications

- **Method:** `GET`
- **URL:** `{{baseUrl}}/api/notifications`
- **Body:** none

Returns a paginated response. Each notification contains only `id`, `event`, `title`, `body`, `data`, `read_at`, and `created_at`. Use its `id` to mark it read.

#### List unread notifications only

- **Method:** `GET`
- **URL:** `{{baseUrl}}/api/notifications/unread`
- **Body:** none

Returns the same compact, paginated shape as the all-notifications route, filtered to unread notifications.

#### Mark one notification as read

- **Method:** `PATCH`
- **URL:** `{{baseUrl}}/api/notifications/{notificationId}/read`
- Replace `{notificationId}` with the notification `id` from either list response.
- **Body:** none

The response contains `status`, `notification_id`, and `read_at`. A notification belonging to another user is not accessible through this route.

#### Mark all notifications as read

- **Method:** `PATCH`
- **URL:** `{{baseUrl}}/api/notifications/read-all`
- **Body:** none

The response contains `status` and `updated`, the number of unread notifications marked as read.

#### Generate a real notification

There is no dedicated Postman route for creating a fake notification. To generate a mobile notification, successfully create a reservation with `POST {{baseUrl}}/api/reservations` using the request body required by that API. Then call either list route above with the same user's bearer token.

To see a real dashboard push, configure Firebase, sign into the dashboard in a browser as `support staff`, `station manager`, or `Super Admin`, and allow browser notifications so its FCM token registers. Keep `php artisan queue:work` running. Start a charging session close enough to its target SOC that the next simulation tick reaches it, then run `php artisan charging:simulate` or wait for `php artisan schedule:work`. The `TargetSocReached` push is queued for staff and should appear in that dashboard browser. There is currently no Postman route to send an artificial dashboard push.

## Dashboard roles and permissions

Dashboard pages enforce permissions on the server. An authenticated user must have a recognized staff role or at least one assigned permission to enter the admin area, and each page or action then requires its specific permission. This supports custom roles: for example, a custom station role with `stations.view` can view stations, but station creation, editing, and deletion require `stations.create`, `stations.update`, and `stations.delete`. The same CRUD naming applies to users, chargers, sessions, and roles. The dashboard uses `reports.view`; starting a session requires `sessions.create`, cancelling a reservation requires `reservations.update`, and recording a car departure/payment requires `sessions.update` and `payments.create`.

Assign permissions to roles from **Roles & Permissions**, then assign users to those roles from **Users**; users inherit their role's permissions. Permission names are case-sensitive and use plural resource names such as `stations.view`. Connector actions use the related charger permissions. On an existing database, add `reports.view` to the Super Admin role if the dashboard redirects to another permitted page; fresh seeding grants it to the seeded Super Admin. API routes are unchanged by these dashboard permission checks.

## Support tickets and favorites

Run `php artisan migrate` to create ticket, ticket-reply, station-assignment, and favorite tables. Run `php artisan db:seed` to grant the existing `support staff` role ticket view/update access and the `station manager` role read-only ticket access. In **Users**, assign a station to each station manager. Station managers can then read tickets linked to that station; support staff and Super Admin can manage all tickets.

All routes below require the user's API bearer token.

### Support tickets

- `POST /api/support-tickets` creates a ticket. Send `category` (`charger_problem`, `payment_problem`, `reservation_problem`, `account_problem`, or `other`), `description`, and optionally `station_name` and/or `charging_session_id`. Station names must uniquely identify one station. A supplied session must belong to the authenticated user; its station and charger are attached automatically. If both are supplied, the station name must match the session's station.
- `GET /api/support-tickets` lists the authenticated user's tickets.
- `GET /api/support-tickets/{ticket_id}` retrieves one of their tickets.
- `POST /api/support-tickets/{ticket_id}/replies` adds a reply to one of their tickets; closed tickets cannot receive further replies.
- Support staff and Super Admin use **Support Tickets** in the dashboard to assign tickets to support staff, reply, and set status to Open, In Progress, Resolved, or Closed. Station managers can view tickets linked to their assigned station but cannot update them.

### Favorite stations and chargers

- `GET /api/favorites` lists the user's favorite stations and chargers.
- `POST /api/favorites/stations` and `DELETE /api/favorites/stations` accept `station_name`.
- `POST /api/favorites/chargers` and `DELETE /api/favorites/chargers` accept `station_name` and `charger_name`; `charger_name` is the charger's serial number, matched within the named station.

The API resolves names to database records; clients do not send database IDs for favorites. Station names must uniquely identify one station. If a name is missing or ambiguous, the API responds with a validation error rather than favoriting the wrong record.

## Charging session settlement

Authenticated mobile users can cancel their own confirmed reservation with `POST /api/reservations/{reservation_id}/cancel`. A reservation cannot be cancelled after its charging session has started. Cancelling after the cancellation deadline is allowed but increments the user's no-show count.

When station staff records that a car has left, they choose either **Wallet (Stripe top-up)** or **Cash**. Wallet settlement deducts the finalized session cost from the user's wallet; cash records that staff received the amount and does not change the wallet balance. Each successful settlement is stored once with its payment method and staff recorder. If the wallet balance is too low, the departure is still recorded, the session remains unpaid, and staff can retry with the wallet after a top-up or record cash if it was received.

## Available Tasks 🧑‍💻

**Building for Production:** If you want to run the project and make the build in the production mode then run the following command in the root directory, by default The project will continue to run in the development mode:

```bash
yarn prod
```

## What's Included 📦

- Dashboard
- Layouts
  - Without menu
  - Without Navbar
  - Container
  - Fluid
  - Blank
- Pages
  - Account Settings
  - Login
  - Register
  - Forgot Password
  - Error
  - Under Maintenance
- Cards
- User Interface
  - **All Bootstrap Components**
- Extended UI
  - Perfect Scrollbar
  - Text Divider
- Boxicon
- Form Elements
  - Basic Inputs
  - Input Groups
- Form Layout
  - Vertical Form
  - Horizontal Form
- Tables

## What's in Premium Version 💎

| Sneat Free Version                                                                              | Sneat Premium Version                                                                                                                                                                         |
| ----------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| [Demo](https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/) | [Demo](https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template/demo-1/)                                                                                                  |
| [Download](https://themeselection.com/item/sneat-free-bootstrap-html-laravel-admin-template/)   | [Purchase](https://themeselection.com/item/sneat-bootstrap-laravel-admin-template/)                                                                                                           |
| Single vertical Menu                                                                            | Vertical Menu + Horizontal Menu                                                                                                                                                               |
| Simple Light Style                                                                              | Light, Dark & System Style                                                                                                                                                                    |
| Default Theme                                                                                   | Default, Semi Dark & Bordered Themes                                                                                                                                                          |
| Fixed Layout(Menu)                                                                              | Fixed & Static Layout(Menu)                                                                                                                                                                   |
| 1 Simple Dashboard                                                                              | 5 Niche Dashboards                                                                                                                                                                            |
| -                                                                                               | Multiple Ready to use Application like **Laravel CRUD Application**, Email, Chat, Calendar, Kanban, eCommerce, Academy, Logistics, Invoice, Users List, Users View, Roles and Permission etc. |
| Simple From Elements                                                                            | Advance form elements, validation & form wizard                                                                                                                                               |
| Basic Cards                                                                                     | Basic, Advance , Statistics, Analytics, Gamifications and Actions Cards                                                                                                                       |
| Basic User Interface(Components)                                                                | Advance and Custom User Interfaces(Components)                                                                                                                                                |
| Two Extended Components                                                                         | Twelve Ready to use Extended Components                                                                                                                                                       |
| -                                                                                               | Quick Search - Quickly navigate between pages (w/ hotkey support)                                                                                                                             |
| Basic Pages                                                                                     | Authentication Pages in 2 Variants + Ready to use pages like User Profile, Account Settings,FAQ, Help Center, Pricing, Misc etc.                                                              |
| -                                                                                               | 3D Characters + Illustrations                                                                                                                                                                 |
| Basic tables                                                                                    | Advanced & Data tables                                                                                                                                                                        |
| -                                                                                               | Quick customization using theme config file                                                                                                                                                   |
| -                                                                                               | Leaflet Maps                                                                                                                                                                                  |
| 1 Chart Library                                                                                 | 2 Chart Libraries                                                                                                                                                                             |
| -                                                                                               | Multiple Navbar & Menu Options                                                                                                                                                                |
| -                                                                                               | Starter-kit                                                                                                                                                                                   |
| -                                                                                               | **Localization support**                                                                                                                                                                      |
| -                                                                                               | RTL Support                                                                                                                                                                                   |
| Regular Support                                                                                 | Priority Support                                                                                                                                                                              |
| Detailed Documentation                                                                          | Detailed Documentation                                                                                                                                                                        |

## Documentation 📜

<!-- If you have docs in wiki then use below line -->

Check GitHub [Wiki](https://github.com/themeselection/sneat-bootstrap-html-laravel-admin-template-free/wiki) of this repo

<!-- If you have live docs then use below line -->

Check out our live [Documentation](https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/laravel-introduction.html)

## Browser Support 🖥️

![chrome](https://github.com/nuxt/nuxt/assets/47495003/bbb6d7b0-2db6-4af4-abdc-a73de71dd287)
&nbsp;&nbsp;![firefox](https://github.com/nuxt/nuxt/assets/47495003/bca1f2d0-d597-453b-8525-5c94e36bfc33)
&nbsp;&nbsp;![safari](https://github.com/nuxt/nuxt/assets/47495003/8ecbb395-78fb-40fb-bb59-7301bf8a7e5d)
&nbsp;&nbsp;![Microsoft Edge](https://github.com/nuxt/nuxt/assets/47495003/f945821b-0cbd-464d-8103-824d4d5c4e9a)

## Contributing 🦸

Contribution are always welcome and recommended! Here is how:

- Fork the repository ([here is the guide](https://docs.github.com/en/get-started/quickstart/fork-a-repo)).
- Clone to your machine `git clone https://github.com/themeselection/sneat-bootstrap-html-laravel-admin-template-free.git` Make your changes
- Create a pull request

### Contribution Requirements 🧰

- When you contribute, you agree to give a non-exclusive license to ThemeSelection to use that contribution in any context as we (ThemeSelection) see appropriate.
- If you use content provided by another party, it must be appropriately licensed using an open source license.
- Contributions are only accepted through Github pull requests.
- Finally, contributed code must work in all supported browsers (see above for browser support).

## Changelog 📆

Please refer to the [CHANGELOG](CHANGELOG.md) file. We will add a detailed release notes to each new release.

## Support 🧑🏻‍💻

For free products, enjoy community support via GitHub issues. Upgrade to Premium for dedicated support from our expert team.

## License &copy;

- Copyright © [ThemeSelection](https://themeselection.com/)
- Licensed under [MIT](LICENSE)
- All our free items are Open Source and licensed under MIT. You can use our free items for personal as well as commercial purposes. We just need an attribution from your end. Copy the below link and paste it at the footer of your web application or project.

  ```html
  <a href="https://themeselection.com/">ThemeSelection</a>
  ```

## Also Available In

<p>
   <!-- Figma -->
   <a href="https://themeselection.com/item/sneat-figma-admin-dashboard-builder-ui-kit/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/0318a6c8-4f9b-4cf6-af5e-d357f909ea2b"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/47f21dfe-c1fc-4a7d-859e-4d98f8cdded1"><img width="auto" height="74px" alt="html" src="https://github.com/microsoft/vscode/assets/47495003/47f21dfe-c1fc-4a7d-859e-4d98f8cdded1"></picture></img></a>&nbsp;&nbsp;
   <!-- HTML -->
   <a href="https://themeselection.com/item/sneat-bootstrap-html-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/5fe77c46-2e4c-475a-8dec-e30e2badddee"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/3f5decd8-cd99-4ed3-aa76-528ca061385b"><img width="auto" height="74px" alt="html" src="https://github.com/microsoft/vscode/assets/47495003/3f5decd8-cd99-4ed3-aa76-528ca061385b"></picture></img></a>&nbsp;&nbsp;
   <!-- HTML + Laravel -->
   <a href="https://themeselection.com/item/sneat-bootstrap-laravel-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/efe420e4-9863-41b7-9eda-47ea94f21a62"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/be3b86e0-4d5e-4736-bf89-4267fb4d6710"><img width="auto" height="74px" alt="html_laravel" src="https://github.com/microsoft/vscode/assets/47495003/be3b86e0-4d5e-4736-bf89-4267fb4d6710"></picture></img></a>&nbsp;&nbsp;
   <!-- HTML + Django -->
   <a href="https://themeselection.com/item/sneat-bootstrap-django-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/3c87d33b-1223-4aaa-a652-388dcb714c98"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/51db1947-eac1-466f-87fd-5a209010fe9c"><img width="auto" height="74px" alt="html_django" src="https://github.com/microsoft/vscode/assets/47495003/51db1947-eac1-466f-87fd-5a209010fe9c"></picture></img></a>&nbsp;&nbsp;
   <!-- .Net Core -->
   <a href="https://themeselection.com/item/sneat-aspnet-core-mvc-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/6327fd7b-9c54-4189-a852-28551ad0e002"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/9856e9d5-021f-4573-902a-702e80dd0102"><img width="auto" height="74px" alt="net_core" src="https://github.com/microsoft/vscode/assets/47495003/9856e9d5-021f-4573-902a-702e80dd0102"></picture></img></a>&nbsp;&nbsp;
   <!-- NextJS -->
   <a href="https://themeselection.com/item/sneat-mui-react-nextjs-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/66344629-6d21-4f92-9078-f479b39cb34e"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/e1daf4e1-3fa5-4a44-969a-6143ddd67310"><img width="auto" height="74px" alt="next.js" src="https://github.com/microsoft/vscode/assets/47495003/e1daf4e1-3fa5-4a44-969a-6143ddd67310"></picture></img></a>&nbsp;&nbsp;
   <!-- React -->
   <a href="https://themeselection.com/item/sneat-mui-react-nextjs-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/3877046e-c652-4b3d-99e9-2e134da1d6cf"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/8c8c940e-d8f9-4213-a7f7-f8bc4968f169"><img width="auto" height="74px" alt="react" src="https://github.com/microsoft/vscode/assets/47495003/8c8c940e-d8f9-4213-a7f7-f8bc4968f169"></picture></img></a>&nbsp;&nbsp;
   <!-- Vue -->
   <a href="https://themeselection.com/item/sneat-vuetify-vuejs-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/881bbbb8-d1c9-421c-9bce-4ea43dfa9e6e"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/b02d6473-0345-42c2-be58-e648806104fa"><img width="auto" height="74px" alt="vue" src="https://github.com/microsoft/vscode/assets/47495003/b02d6473-0345-42c2-be58-e648806104fa"></picture></img></a>&nbsp;&nbsp;
   <!-- Vue + Laravel -->
   <a href="https://themeselection.com/item/sneat-vuetify-vuejs-laravel-admin-template/" target="_blank"><picture><source width="auto" height="74px" media="(prefers-color-scheme: dark)" srcset="https://github.com/microsoft/vscode/assets/47495003/20b6428e-3fa5-4f80-a389-9e4cd732c2de"><source width="auto" height="74px" media="(prefers-color-scheme: light)" srcset="https://github.com/microsoft/vscode/assets/47495003/3008d3eb-7b5b-4d9c-8563-837744a901da"><img width="auto" height="74px" alt="vue_laravel" src="https://github.com/microsoft/vscode/assets/47495003/3008d3eb-7b5b-4d9c-8563-837744a901da"></picture></img></a>&nbsp;&nbsp;
</p>

<!-- Add other pro variants here. You can get the logo URL from here: https://icones.js.org/collection/logos -->

## Looking For Premium Admin Templates ?? 👀

**[ThemeSelection](https://themeselection.com/)** provides Selected high quality, modern design, professional and easy-to-use **Fully Coded Dashboard Templates & UI Kits** to create your applications faster!

- [Bootstrap Admin Templates](https://themeselection.com/item/category/bootstrap-admin-template/)
- [VueJS Admin Templates](https://themeselection.com/item/category/vuejs-admin-templates/)
- [Laravel Admin Templates](https://themeselection.com/item/category/laravel-admin-templates/)
- [Django Admin Templates](https://themeselection.com/item/category/django-admin-template/)
- [React (NextJS) Admin Templates](https://themeselection.com/item/category/next-js-admin-template/)
- [ASP.Net Core Admin Templates](https://themeselection.com/item/category/asp-net-dashboard/)
- [Free UI Kits](https://themeselection.com/item/category/free-ui-kits/)

If you want to [Free Admin Templates](https://themeselection.com/item/category/free-admin-templates/) like Materio then do visit [ThemeSelection](https://themeselection.com/).

## Useful Links 🎁

- [Vue CheatSheet](https://vue-cheatsheet.themeselection.com/)
- [Freebies](https://themeselection.com/item/category/freebies/)
- [Free Admin Templates](https://themeselection.com/item/category/free-admin-templates/)
- [Bootstrap 5 CheatSheet](https://bootstrap-cheatsheet.themeselection.com/)
- [FlyonUI](https://flyonui.com/)
- [JetShip](https://demos.themeselection.com/jetship-laravel-starter-kit/)

## Social Media :earth_africa:

- [X](https://x.com/Theme_Selection)
- [Facebook](https://www.facebook.com/ThemeSelections/)
- [Pinterest](https://www.pinterest.com/themeselection/)
- [Instagram](https://www.instagram.com/themeselection/)
- [Discord](https://discord.com/invite/kBHkY7DekX)
- [YouTube](https://www.youtube.com/channel/UCuryo5s0CW4aP83itLjIdZg)

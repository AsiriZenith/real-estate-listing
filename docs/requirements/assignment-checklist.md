# Assignment checklist — EEI3347 Mini Project 2026

Source: "EEI3347 - Mini Project 2026" PDF (Real Estate Listing Management Website Using Laravel).
Agents: when you verify an item, change `[ ]` to `[x]` and keep the "Where" column accurate.

## 2. Functional requirements
| ✓ | ID | Requirement | Where |
|---|---|---|---|
| [x] | 2.1 | Registration page: full name, email, password, confirm password; validate; unique email; hashed password (Laravel hashing) | Breeze `RegisteredUserController`, `register.blade.php` (label "Full Name") |
| [x] | 2.2 | Login with email + password; error on invalid credentials; protected pages need auth | Breeze `AuthenticatedSessionController`, `LoginRequest`, `auth` middleware |
| [x] | 2.3 | Logout terminates session; protected pages blocked afterwards | Breeze `destroy()` (invalidate + regenerateToken) |
| [x] | 2.4 | Create listing: title, image, description, location/address, price, contact number, listing date; auto-linked to logged-in user; validation | `PropertyController@create/store`, `properties/create.blade.php` |
| [x] | 2.5 | All listings page: all users' listings, owner name shown, clear layout | `PropertyController@index`, `properties/index.blade.php`, `partials/card.blade.php` |
| [x] | 2.6 | "My Listings" page: only current user's listings | `PropertyController@mine`, `properties/mine.blade.php` |
| [x] | 2.7 | Edit own listings only; form prefilled; validated; others blocked | `PropertyController@edit/update`, `PropertyPolicy@update` |
| [x] | 2.8 | Delete own listings only; confirmation before delete; others blocked | `PropertyController@destroy`, `PropertyPolicy@delete`, `confirm()` in card |

## 3. Database
| ✓ | Requirement | Where |
|---|---|---|
| [x] | users table (id, name, email unique, password, timestamps) | Laravel default migration |
| [x] | properties table (id, user_id FK, title, property_image, description, location, price, contact_number, timestamps) + listing_date | `2026_12_04_000000_create_properties_table.php` |
| [x] | One-to-many via migrations + Eloquent relationships | `User::properties()`, `Property::user()` |

## 4. Security (all 12) — see BRAIN.md section 4 for implementation
- [ ] Password hashing  - [ ] Input validation  - [ ] Authentication  - [ ] Authorization
- [ ] Session management  - [ ] CSRF  - [ ] SQL injection prevention  - [ ] Mass assignment protection
- [ ] XSS prevention  - [ ] Sensitive information protection  - [ ] Error handling  - [ ] Access control

## 5. Report sections required (written later in the planning chat)
1 Introduction · 2 System Requirements · 3 System Design (architecture diagram, use case diagram, ER diagram, tables, functionalities) · 4 Implementation (screenshots + code snippets) · 5 Testing (test cases: input, expected, actual; success + failure) · 6 Security Implementation · 7 Challenges & Solutions · 8 Conclusion · 9 References

## 6. Submission
- [ ] Dropbox 1: ZIP named `<RegistrationNumber>.zip` containing the Laravel project (WITHOUT `vendor` and `node_modules`) + exported database `.sql`
- [ ] Dropbox 2: report PDF named `<RegistrationNumber>.pdf`
- [ ] Viva: be able to demo and explain the code

# Lesson 04: Views, Forms සහ CRUD, User දකින කොටස 🎨 ⏱️ ~40 min

> **මේ lesson එක ඉවර වුණාම ඔයා දන්නවා:**
> - **Blade** templates: `{{ }}`, `@if`, `@foreach`, `@include`, components
> - Layout + partials වලින් code එක reuse කරන හැටි
> - **Form** එකක් server එකට data යවන හැටි (`@csrf`, `@method`, file upload)
> - **Validation** errors පේන හැටි, `old()` එකෙන් values නැති නොවී තියාගන්න හැටි
> - Create → Edit → Delete සම්පූර්ණ flow එක

MVC flow එකේ **V (View)** කොටස තමයි අද. ඒ වගේම Lesson 02 + 03 + 04 එකට එකතු කරලා **සම්පූර්ණ CRUD ගමන** බලනවා.

---

## 1. Blade: HTML + පොඩි PHP magic එකක් ✨ (විනාඩි 8)

Views තියෙන්නේ `resources/views/` එකේ, `.blade.php` files විදියට. Blade කියන්නේ **HTML එකක් ඇතුළේ data පෙන්නන්න පුළුවන් template language එකක්.** Server එක මේක **සාමාන්‍ය HTML** එකකට convert කරලා browser එකට යවනවා.

| Blade syntax | තේරුම | Project එකේ උදාහරණය |
|---|---|---|
| `{{ $x }}` | Variable එකක් **පෙන්නන්න** (auto escape කරනවා 🔒) | `{{ $property->title }}` |
| `{{-- ... --}}` | Comment එකක් (browser එකට යන්නේ නැහැ) | |
| `@if / @else / @endif` | Condition එකක් | Listings නැත්නම් "No listings yet." |
| `@foreach / @endforeach` | Loop එකක් | හැම listing එකකටම card එකක් |
| `@include('file')` | වෙන view එකක් මෙතනට දාන්න | `@include('properties.partials.card')` |
| `@can / @endcan` | User ට අවසර තියෙනවා නම් විතරක් පෙන්නන්න | Edit/Delete buttons |
| `@csrf` | Form එකට security token එකක් | හැම form එකකම |
| `<x-app-layout>` | **Component** එකක් (Breeze දුන්න reusable UI කොටස්) | Page layout එක, nav bar |

**View name → file path:** `view('properties.index')` → `resources/views/properties/index.blade.php` (තිත් `.` = folder `/`)

### 📂 Open කරන්න: `resources/views/properties/index.blade.php`
```blade
<x-app-layout>                                   {{-- nav bar එක්ක සම්පූර්ණ layout එක --}}
    <x-slot name="header"> All Property Listings </x-slot>   {{-- page title එක --}}

    @include('properties.partials.flash')         {{-- green success message එක --}}

    @if ($properties->isEmpty())                  {{-- listings නැත්නම් --}}
        No listings yet.
    @else
        @foreach ($properties as $property)       {{-- හැම listing එකකටම --}}
            @include('properties.partials.card')  {{--   card එකක් --}}
        @endforeach
        {{ $properties->links() }}                {{-- page numbers (1, 2, 3...) --}}
    @endif
</x-app-layout>
```
(පැහැදිලි වෙන්න HTML/CSS classes අයින් කරලා තියෙන්නේ.)
👉 `$properties` ආවේ **controller එකෙන්**: `view('properties.index', compact('properties'))`. Lesson 02 මතකද? 🙂

### Code reuse: Partials 🧩
`resources/views/properties/partials/` folder එකේ කොටස් 3ක් තියෙනවා:
| Partial | Use කරන තැන් | ඇයි වෙනම? |
|---|---|---|
| `card.blade.php` | `index` + `mine` | Card design එක **එක තැනක** විතරයි. වෙනස් කළොත් pages දෙකේම වෙනස් වෙනවා |
| `form.blade.php` | `create` + `edit` | Form fields **එකම** නිසා |
| `flash.blade.php` | pages 2ම | Success message එක |

**DRY principle** එක (Don't Repeat Yourself) ආයෙත් 🙂

---

## 2. Card එක: Data පෙන්නන හැටි (විනාඩි 5)

### 📂 Open කරන්න: `resources/views/properties/partials/card.blade.php`
```blade
<img src="{{ asset('storage/'.$property->property_image) }}">            {{-- line 3 --}}
<h3>{{ $property->title }}</h3>                                            {{-- line 7 --}}
<p>LKR {{ number_format($property->price, 2) }}</p>                        {{-- line 8: 32,500,000.00 --}}
<p>📅 {{ $property->listing_date->format('d M Y') }}</p>                   {{-- line 12: 01 Dec 2026 --}}
<p>Published by {{ $property->user->name }}</p>                            {{-- line 17: relationship! --}}
```
- **Image URL:** DB එකේ `properties/abc.jpg` → `asset('storage/...')` → `http://127.0.0.1:8000/storage/properties/abc.jpg`. මේක වැඩ කරන්නේ `php artisan storage:link` නිසා (`public/storage` → `storage/app/public` shortcut එකක්)
- **`listing_date->format()`**: Model එකේ `casts` එකෙන් date object එකක් කරපු නිසා (Lesson 03)
- **`$property->user->name`**: `belongsTo` relationship එක (Lesson 03)

### Owner ට විතරක් buttons: lines 19–33
```blade
@can('update', $property)
    <a href="{{ route('properties.edit', $property) }}">Edit</a>

    <form method="POST" action="{{ route('properties.destroy', $property) }}"
          onsubmit="return confirm('Are you sure you want to delete this listing?');">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endcan
```
- `@can('update', $property)`: **PropertyPolicy** එකෙන් "මේ user owner ද?" කියලා අහනවා. නැත්නම් buttons **පේන්නේවත් නැහැ**
- `onsubmit="return confirm(...)"`: **JavaScript** confirm dialog එක. **Cancel** ඔබුවොත් `false` return වෙලා form එක submit වෙන්නේ නැහැ ✅ (Requirement 2.8)
- ⚠️ **Buttons හංගන එක විතරක් ආරක්ෂාව නෙවෙයි!** Hacker කෙනෙක්ට request එක අතින් යවන්න පුළුවන්. ඒ නිසා **controller එකේත්** `Gate::authorize()` තියෙනවා (TC14 test එකෙන් ඔප්පු කළේ ඒක). Lesson 05 එකේ බලමු.

### `@method('DELETE')` ඇයි? 🤔
HTML forms වලට පුළුවන් **GET සහ POST විතරයි.** ඒ නිසා Laravel එකේ trick එකක් තියෙනවා: form එක POST එකක් විදියට යවලා, `@method('DELETE')` එකෙන් hidden field එකක් (`_method=DELETE`) දානවා. Laravel එක ඒක **DELETE request** එකක් විදියට handle කරනවා. ඒ නිසා `destroy()` route එකට යනවා. Edit form එකේ `@method('PUT')` එකත් ඒ වගේමයි.

---

## 3. Forms සහ Validation 📝 (විනාඩි 12)

### 📂 Open කරන්න: `resources/views/properties/create.blade.php`
```blade
<form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
    @csrf
    @include('properties.partials.form')
    <x-primary-button>Publish Listing</x-primary-button>
</form>
```
| කොටස | ඇයි? |
|---|---|
| `method="POST"` + `route('properties.store')` | Submit කළාම **`store()`** method එකට යනවා |
| `enctype="multipart/form-data"` | **File upload** කරන්න **අනිවාර්යයි.** නැත්නම් image එක server එකට යන්නේ නැහැ! |
| `@csrf` | Hidden security token එකක් (`_token`). නැත්නම් **419 Page Expired** (Lesson 05) |

**Edit form එකේ** (`edit.blade.php`) වෙනස්කම් 2යි: `route('properties.update', $property)` සහ `@method('PUT')`.

### 📂 Open කරන්න: `resources/views/properties/partials/form.blade.php`
එක field එකක් බලමු (Title, lines 5–10):
```blade
<x-input-label for="title" value="Property Title" />
<x-text-input id="title" name="title" type="text"
              :value="old('title', $property?->title)" required maxlength="255" />
<x-input-error :messages="$errors->get('title')" />
```
| කොටස | තේරුම |
|---|---|
| `name="title"` | Server එකට යන field name එක. Controller එකේ `'title' => [...]` rule එකට ගැලපෙනවා |
| `old('title', ...)` | Validation fail වුණාම **user type කරපු value එක** ආයේ form එකට දානවා. ආයේ type කරන්න ඕනේ නැහැ 👍 |
| `$property?->title` | **Edit** page එකේ දැනට තියෙන value එක (pre-fill). Create page එකේ `$property` = `null` නිසා `?->` එකෙන් error එකක් එන්නේ නැහැ |
| `<x-input-error ...>` | මේ field එකට error එකක් තියෙනවා නම් **රතු පාටින්** පෙන්නනවා |

> 💡 **Line 2 එක:** `@php($property = $property ?? null)`, "`$property` නැත්නම් `null` කරන්න". එක form partial එකක් **create සහ edit දෙකටම** වැඩ කරන්නේ මේ trick එකෙන්.

### Validation flow එක (TC08 tests වල දැක්කේ මේක) 🔄
```
1. User form එක submit කරනවා (e.g. contact number = "12ab")
2. Controller: $request->validate($this->rules(...))       ← PropertyController line 52
3. Rule එක: 'contact_number' => ['required', 'regex:/^\+?[0-9]{9,15}$/']   ← fail ❌
4. Laravel automatically:
     → form එකට redirect කරනවා (controller එකේ ඉතුරු code එක run වෙන්නේ නැහැ)
     → $errors එකට error messages දානවා
     → old() values save කරනවා
5. Form එකේ <x-input-error> එකෙන් පෙන්නනවා: "The contact number field format is invalid."
```

### Validation rules ටික (PropertyController `rules()` method එක)
| Rule | තේරුම |
|---|---|
| `required` | හිස් වෙන්න බැහැ |
| `string`, `max:255` | Text, characters 255 ට අඩු |
| `numeric`, `min:0` | Number එකක්, 0 හෝ වැඩි (price) |
| `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` | Image file එකක්, මේ types විතරයි, **2MB** (2048 KB) ට අඩු |
| `nullable` | හිස් වෙන්න පුළුවන් (edit එකේ image එක) |
| `regex:/^\+?[0-9]{9,15}$/` | Phone: `+` එකක් තියෙන්නත් පුළුවන්, ඊට පස්සේ ඉලක්කම් 9–15 විතරයි |
| `date` | Valid date එකක් |

### Validation layers 2යි 🎯 (viva point)
| Layer | කොහෙද | ආරක්ෂාවක්ද? |
|---|---|---|
| **Client-side**: HTML `required`, `type="number"`, `accept="image/*"` | Browser එකේ | ❌ **නැහැ.** User ට DevTools එකෙන් අයින් කරන්න පුළුවන් (TC08a එකේ කළේ ඒක!) |
| **Server-side**: `$request->validate()` | Laravel එකේ | ✅ **ඔව්.** Bypass කරන්න බැහැ |

Client-side එක **user experience** එකට (ඉක්මන් feedback). Server-side එක **security** එකට.

---

## 4. සම්පූර්ණ CRUD ගමන 🗺️ (විනාඩි 5)

Lessons 02–04 එකට එකතු කළාම:

| User කරන දේ | Request | Route → Controller | Model / DB | Response |
|---|---|---|---|---|
| **+ Add Listing** click | GET `/properties/create` | `create()` | — | `create.blade.php` form |
| **Publish** click | POST `/properties` | `store()` → validate → image save | `properties()->create()` → INSERT | Redirect → My Listings + ✅ message |
| **All Listings** | GET `/properties` | `index()` | `with('user')->paginate()` → SELECT | `index.blade.php` |
| **My Listings** | GET `/my-listings` | `mine()` | `user()->properties()` → SELECT WHERE user_id | `mine.blade.php` |
| **Edit** click | GET `/properties/2/edit` | `edit()` → 🔒 owner check | Route model binding → SELECT | `edit.blade.php` (pre-filled) |
| **Save Changes** | PUT `/properties/2` | `update()` → 🔒 → validate | `->update()` → UPDATE | Redirect + ✅ message |
| **Delete → OK** | DELETE `/properties/2` | `destroy()` → 🔒 | image delete + `->delete()` → DELETE | Redirect + ✅ message |

**මේ table එක තේරුණා නම් project එකෙන් 70%ක් තේරුණා** 💪

---

## 5. 🔍 Hands-on (විනාඩි 10)

### ① Blade → HTML බලන්න
All Listings page එකේ right-click → **View Page Source**. Blade code එකක් පේන්නේ නැහැ, **සාමාන්‍ය HTML** විතරයි. Card එකක `<form ... action=".../properties/1">` සහ `<input type="hidden" name="_token" ...>` (CSRF) සහ `name="_method" value="DELETE"` හොයන්න.

### ② Validation errors බලන්න
1. **+ Add Listing** යන්න. **F12 → Console** එකේ මේක run කරන්න (browser validation අයින් කරන්න):
   ```js
   document.querySelectorAll('[required]').forEach(e => e.removeAttribute('required'))
   ```
2. Title එකට `Test` දාලා, අනිත් fields හිස්ව තියලා, Contact එකට `abc` දාලා **Publish** කරන්න.
3. බලන්න: ① errors රතු පාටින් පේනවා, ② **Title එකේ `Test` තාම තියෙනවා** (`old()` 👍), ③ listing එකක් save වුණේ නැහැ.

### ③ Edit: pre-fill සහ image
Kamal ගේ listing එකක් **Edit** කරන්න. Values දැනටමත් පුරවලා තියෙන්නේ `$property?->title` නිසා. Image එක select නොකර price එක විතරක් වෙනස් කරලා save කරන්න. **පරණ image එකම තියෙනවා** (controller එකේ `unset` එක, Lesson 02).

### ④ Delete confirm
Delete ඔබලා dialog එකේ **Cancel** කරන්න. Listing එක delete වෙන්නේ නැහැ.

### ✏️ අභ්‍යාස
1. `card.blade.php` එකේ `{{ $property->location }}` line එකට උඩින් `<p>ID: {{ $property->id }}</p>` add කරලා page එක refresh කරන්න. (බලලා අයින් කරන්න)
2. `create.blade.php` එකේ `enctype="multipart/form-data"` අයින් කළොත් මොකද වෙන්නේ? (Hint: image validation එක fail වෙයි. Try කරන්න එපා, හිතලා answer කරන්න 🙂)
3. Nimali විදියට login වෙලා All Listings බලන්න. Kamal ගේ cards වල Edit/Delete buttons පේනවද? ඇයි?

---

## ✅ Lesson 04 Summary
- **Blade:** `{{ }}` (escape කරලා print කරනවා), `@if`, `@foreach`, `@include`, `@can`, components (`<x-...>`)
- **Partials** (`card`, `form`, `flash`) → code reuse (DRY)
- **Forms:** `@csrf` (අනිවාර්යයි), `@method('PUT'/'DELETE')`, `enctype="multipart/form-data"` (file upload)
- **Validation:** Server-side `validate()` → fail වුණොත් auto redirect + `$errors` + `old()`
- **Client-side validation ≠ security.** Server-side validation තමයි ඇත්ත ආරක්ෂාව
- **Delete confirm** = JavaScript `confirm()`. **Buttons හංගන එක UI එකට විතරයි**, ඇත්ත security එක server එකේ

## 🎯 Viva Practice Questions
1. **What is Blade?**
   → Laravel එකේ templating engine එක. HTML එක ඇතුළේ `{{ }}`, `@if`, `@foreach` වගේ syntax use කරලා dynamic content පෙන්නන්න පුළුවන්. Server එකේදී plain HTML/PHP වලට compile වෙනවා.
2. **How does the edit form show existing values?**
   → `old('title', $property?->title)`. Validation fail වුණොත් user type කරපු value එක, නැත්නම් database එකේ දැනට තියෙන value එක.
3. **How do you show validation errors?**
   → Controller එකේ `$request->validate()` fail වුණොත් Laravel එක errors එක්ක form එකට redirect කරනවා. View එකේ `<x-input-error :messages="$errors->get('field')">` එකෙන් ඒවා පෙන්නනවා.
4. **HTML forms support only GET and POST. How does your delete work?**
   → Form එක POST එකක් විදියට යවලා `@method('DELETE')` එකෙන් `_method` hidden field එකක් දානවා. Laravel එක ඒක DELETE request එකක් විදියට route කරනවා.
5. **How is the delete confirmation implemented?**
   → Form එකේ `onsubmit="return confirm('Are you sure...')"`. Cancel කළොත් form එක submit වෙන්නේ නැහැ.
6. **Why is `enctype="multipart/form-data"` needed?**
   → Form එකෙන් file upload කරන්න. නැත්නම් file එක request එකට යන්නේ නැහැ.
7. **Edit/Delete buttons are hidden for other users. Is that enough?**
   → නැහැ. ඒක UI එකට විතරයි. Controller එකේ `Gate::authorize()` එකෙන් server-side owner check එක කරනවා. ඒ නිසා request එක forge කළත් 403.

---
➡️ **ඊළඟ lesson එක:** Lesson 05, Authentication සහ Security (Login ඇතුළේ වෙන්නේ මොකක්ද, Policy, CSRF, XSS, security points 12)

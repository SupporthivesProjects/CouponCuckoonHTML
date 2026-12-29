# CouponCuckoon

TimeLine full day<br>
Start Date : 29/12/2026<br>
End Date : 20/12/2026 (EOD)<br>

# Developer Team
Developer Team:Vijay,Rahul,Dhiraj,Saakshi-C,Saakshi-K,Tirthak,Diksha<br>
Project Report : Jeet <br>
Team Lead : Vijay <br>
Co-Team Lead : Rahul<br>

# QA Team
QA - Parth/Shailesh<br>

# Project CouponCuckoon Task Allocation

| Team Member | Assigned Pages / Responsibilities | Email Template | No of Page |
|---|---|---|---|
| Vijay | Header, Footer, Terms, Privacy, Error,cookies,cookies Modal, ,All modal & Popup |  | 4 |
| Dhiraj | home,about,All modal & Popup |  | 2 |
| Rahul | Store,gift card individual,filter side bar,All modal & Popup | | 2 |
| Tirthak | Contact,sell, FAQ,Contact Pop ,All modal & Popup |  | 3 |
| Saakshi K | Bag/Cart, Checkout, Checkout Success/Failed, All modal & Popup. |  |  4 |
| Sakshi C | Dashboard, Dashboard pop , All modal & Popup | Email Templates | 2 |
| Diksha | Login, Register, Reset, Forgot, login pop , All modal & Popup. |  | 4 |


## Common Project CouponCuckoon Responsibilities

- Link Optimization – Ensure all internal and external links work correctly.
- Responsive Design – Ensure all pages are fully responsive across desktop, tablet, and mobile devices.
- Cross-Browser Compatibility – Verify compatibility across major browsers.
- UI Consistency – Maintain consistent layouts, typography, colors, and spacing.
- Modal & Popup Functionality – Ensure all modals and popups work correctly.
- Navigation – Verify all navigation menus, buttons, and redirects.
- Testing & Bug Fixing – Test assigned pages and fix UI and functional issues.


# Email Template

Sakshi C: Invoice / Email Templates.

# Figma
figma copy-version:- https://www.figma.com/design/2l0yHQSeCGrhTiyVrZfG5J/AD608---RD-GiftCards---CouponCuckoon.Co--Copy-?t=RBg0e1nSLqOwqO9L-0

live figma :- https://www.figma.com/design/CVt6UcznxGpxgupcK6Ffk7/AD608---RD-GiftCards---CouponCuckoon.Co?node-id=3357-851&p=f&t=atiZahVccv25Ul5j-0<br>

prototype figma:- https://ad608-couponcuckoon-site.netlify.app/

## Motion

One curve for anything large, `--easy` cubic-bezier(.5,0,.25,1): slow away, slow to arrive. Reveals use `--expo` cubic-bezier(.19,1,.22,1), fades `--soft` cubic-bezier(.22,.61,.36,1). All easing runs on elapsed time, never per frame, so a 60Hz and a 120Hz screen move at the same speed. Mouse wheels are smoothed; trackpads and touch stay native. Reduced motion is completely still.

Site wide:
- Headlines rise as masked lines; everything else fades in order. Images fade in once loaded. Pictures drift inside their frames as the page scrolls.
- Buttons: an oxblood fill rises from below. No hover moves the layout.
- The nav never scrolls away: white over dark pictures, a white blurred bar over light sections, a dark one over dark sections.
- Menu and currency: one white sheet dropped from the top, links arriving in turn. The currency sheet closes on a pick.
- Add to bag: a small copy of the card flies to the bag on an arc and the count bumps.
- Popups open over the live page behind an overlay, trap focus, and close on the cross, Escape or a click outside.
- Page changes crossfade over 0.6 seconds (view transitions where the browser has them, opted in from each page’s head so every change fades; a fade out and in elsewhere, Firefox and pages opened from the disk included).
- White buttons fill with deep oxblood (#561521) on hover, label white, so they hold their contrast on oxblood grounds (Ash, 17 December). Black buttons fill with oxblood.
- Cookie banner: the oxblood piece rises, then the brass slice.

Homepage:
- Hero: a gift card shape fades up and grows in one move over 2.6 seconds until the film fills the screen. The still is the film's own first frame, so it hands over without a fade. On scroll the film insets and rises at a third of the scroll speed; scrolling during the opening blends.
- Below face value: the two pictures open from opposite edges; the figures count to the Ralph Lauren example, always in dollars.
- Featured gift cards: adidas $200, IKEA €200 and H&M £60 in a pinned carousel driven by the scroll or the arrows, adidas first in the middle. The pointer tilts the middle card and carries the highlight across it, the figures roll, and a side card comes to the middle on a click. On mobile the cards swipe.
- More from the shop: pictures open from the top and settle.
- Shop by category: the picture changes as the pointer moves down the list.
- Buy the card first: the picture opens from the left; the errand rows draw their rules.
- Sell: the counter opens from an inset to the full width.

Inner pages:
- Store: picking an amount changes the art, the price and the saving together, and the figures roll. Categories filter in place; on mobile they swipe and the picked one moves next to All. The filter drawer slides in from the right. Search filters as you type.
- Gift card page: the card settles onto the photo over about 2.2 seconds, then follows the pointer lightly and carries the highlight; the panel fades in after it. Picking an amount changes the card, the price, the card value and the saving together, and nothing else moves. The photo drifts a little as the page scrolls. The preview repeats the name, message and amount as they are typed.
- Sell: the hero picture opens from an inset to the full width over about 2.2 seconds. On the two cards a rule lights up under the place being filled in, and the brand shows its logo, or its name where there is none.
- About: the three pieces of How it works (you pick, you pay, you spend) arrive one after the other from the left, and the price counts as its piece comes in. You pay follows the nav; the two card values never do.
- FAQ: the white drawer slides across to the picked topic over about a second and the answers swap with no reload.
- Payment complete: the two cards drop in one after the other and the tick draws. Payment failed: the cross draws. Success popups draw their tick.
- Orders: the newest invoice reads Invoice being prepared, then turns into Download invoice after a few seconds without changing size.

## Gift card page

- The photo follows the brand's category in the catalogue. One per category, `assets/img/gift-card-*.webp`, and only the one the page needs is loaded. The place of each (`object-position`, desktop and phone) sits in the `PHOTOS` table in `gift-card.html`. They are not the homepage category photos (`cat-*.webp`).
- Amounts: up to five in one row; six or more in two rows, half of them, rounded up, in the first.
- A title too wide for its space on desktop steps down one size, then wraps. On a phone it wraps and the photo grows with it.
- Where a card can be spent: "{Brand} shops and website", with other words for Costa, Starbucks, Redbubble, Amazon and Charlotte Tilbury. They live in the `SPEND` table, used under the title and in the preview.
- The preview shows "On its way" where the code goes. How and when the code is sent is the client's process, so the page promises nothing about it.

## Sell form

Two gift cards: the card they have (brand, currency, current balance) and the price they ask. The brand and currency are real selects laid over what the card shows; the amounts are typed in place, with a number keypad on phones, and tidy themselves to two decimals on the way out. Errors sit under the card. A long figure or a long brand name steps down until it fits.

## Stand ins

- Payment: the demo skips the provider and lands on payment complete. The site never sees card or bank details.
- reCAPTCHA: a drawn stand in on sell, sign up and contact.
- Emails: none are sent. The seven in Figma (section `emails`, 14169:8656) and what sends each:
  1. Verify email: sign up.
  2. Welcome: once the email is verified.
  3. Order confirmation: a paid order.
  4. Gift card: the code itself, to the recipient of a gift or to the buyer for a card for themselves, once paid.
  5. Reset password: the forgot password form. Its link opens `reset-password.html`.
  6. Enquiry received: the contact form.
  7. Sell request received: the sell form. The offer that follows is a second email, written by the team.
- Invoices: `invoice.html?order=` draws one from the order on desktop; the live site makes the PDF. On a phone Download invoice shows "Saves as a PDF in the live site" instead, because the live site downloads the PDF to the device (Ash, 17 December).
- Logos: 22 brands carry a real logo, drawn as one colour vectors in `assets/logos.js`. 17 come from simple-icons. 5 are the brands’ own wordmarks taken from Wikimedia Commons and Wikipedia (John Lewis, M&S, Costa, Next, Charlotte Tilbury); swap in the client’s files when they arrive. Every other brand shows its name until the client supplies a logo.
- Address (20 Example Street, London, EC1A 1BB) and hello@couponcuckoon.co until the client confirms them. There is no phone number.
- Exchange rates: fixed demo rates.

Rules used by the prototype in place of a server:
- Forms start empty, with example values as placeholders. Checkout and the account pages fill in from the signed in account.
- Log in: a real email shape and any password logs you in (Ash, 17 December). The password field says "Test site: any password works" when it takes focus. `log-in.html?wrong` shows the wrong password state.
- Saving account details shows the popup; nothing is stored.
- Sell requests: a new request is numbered after the highest (SR2165) and dated 15 December 2026, in the currency picked on the form.
- `orders.html?empty` shows the empty orders state.

Copy written for the prototype where Figma has none (approved, to be added to Figma):
- Errors: "Tell us your full name." "Add your email." "Add your password." "Tick this one to carry on." (consent and reCAPTCHA) "Fill this in to carry on." (checkout) "Add how much is still on the card." "Add the price you would take." "Ask for no more than what is still on it." "Add your email. Our offer goes there." "Add the first line of your address." "Add your city." "Add your postcode." "Add your current password." "Write the email you want the answer sent to." "Pick what it is about." "Add the order number. It starts with CC." "Order numbers look like CC20517." "Write your message here." "Add their name so we know who it is for." "Add their email so the card has somewhere to go." "This email does not look right. It should look like john@example.com."
- Filter drawer: "The currency on the card sets its region. Pick one or several." No results with a region picked: "Nothing here for {regions}. Try another region, or start again with every gift card."
- Bag, signed in: "Check your details next, then pay."
- Payment complete, for the bag shapes Figma does not draw: "The card is on its way to {name} by email." "Your card is coming to you by email." "Your cards are coming to you by email." "Each card is on its way by email, to you or to the person you named."
- Gift card page: "Update bag" when changing a bag line.
- Details: a Password updated popup after changing the password.
- Contact subjects: A gift card, An order, A card I am selling, Something else.
- Invoice: Print, Back to my orders.

## Photos and film

Stock photos are from Pexels or Unsplash; the rest are our own renders.

Pexels: menu 4813853, sell hero 4009020, what happens next 6918484, food shop 9475233, payment failed 10499011, log in 7120130, sign up 11555845, reset password 33388008, account 7319071, contact 7820689, FAQ 6550462, 404 29221015.

Pexels, gift card page by category: fashion 16299076, food and drink 3186254, restaurants and bars 36389525, health and beauty 5209473, home and garden 34455132, sport and outdoors 6705215, kids and toys 4102557, gifts 6832993, more 5269699.

Where each photo is used:
- Homepage: the hero still is the first frame of the film; food shop is Pexels 9475233; the coat pair, the studio, the four shop photos, the seven category photos and the sell counter come from the Figma file and the earlier homepage, and their sources sit with the Figma file.
- Menu: Pexels 4813853. Store hero: our render. Gift card page: one photo per category, listed above.
- Sell hero: Pexels 4009020. What happens next: Pexels 6918484.
- Log in and its states: Pexels 7120130. Sign up: Pexels 11555845. Reset password: Pexels 33388008, exported again from the original and graded to match.
- Account pages (details, orders, sell requests): Pexels 7319071. Contact: Pexels 7820689. FAQ: Pexels 6550462, from the original, graded. 404: Pexels 29221015. Payment failed: Pexels 10499011.
- About: our renders.

Film: `assets/film/hero.mp4`, 6.9 seconds, 2560 x 1440, H.264, 10.7 MB, muted, straight cuts, real speed, graded down. `assets/film/hero-phone.mp4` is the same cut at 1440 x 1410, 3.8 MB, framed so it lines up with the hero still and keeps the gift in view on a phone. Three shots from two Pexels clips, in this order: 6127126 (a note handed over beside the gift on the counter), 4865908 (string tied on a parcel), 6127126 again (the customer carries the gift off). The gift box is recoloured to the brand oxblood. The first frame is `assets/img/hero-still.webp`.

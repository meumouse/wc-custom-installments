=== Custom Installments for WooCommerce ===
Contributors: meumouse
Tags: woocommerce, installments, parcelamento, pix, discount
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 6.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show installment plans, upfront-payment discounts and the payment methods you accept on your WooCommerce products.

== Description ==

Custom Installments for WooCommerce answers the question every shopper asks before buying: how much is it per month, and what do I save by paying it all at once?

It renders the instalment plan under the product price, on the shop loop and on the product page, using the interest rate your payment processor actually charges. It shows the discounted price for paying upfront, carries that discount through to the cart and the checkout, and displays the card brands and payment methods your store accepts.

Built for Brazilian stores, where a price is quoted in monthly instalments and a Pix or bank-slip discount is what closes the sale. On a Portuguese site the plugin reads as "Parcelas Customizadas para WooCommerce", with every text in Brazilian Portuguese.

= Installments =

* Maximum number of instalments, interest-free instalments and a minimum instalment value
* A monthly interest rate applied beyond the interest-free instalments
* The best instalment shown under the price, with or without interest, or both
* The full instalment table in a popup, in an accordion or on the page
* The discounted price shown in the cart totals

= Discounts =

* A discount on the displayed price for paying upfront, as a percentage or a fixed amount
* The discount applied to the cart and checkout totals, with or without shipping
* A per-product option to leave the discount out

= Payment methods =

* Blocks for Pix, bank slip (boleto), credit card and debit card
* Badges for the major card brands and payment processors

= Everywhere else on the site =

* Fifteen shortcodes, one per element, which work in any page builder
* Elementor widgets for the price group and the instalment table
* Style controls inside the product widgets of Elementor Pro, Woodmart and XStore
* Compatible with Astra, Woodmart, XStore, Shoptimizer, Machic and Ricky
* Works alongside Tiered Pricing Table, Dynamic Pricing & Discounts, Role Based Pricing for Woo and Rank Math
* Respects stores that hide prices: with Role Based Pricing for Woo hiding the price from visitors who are not logged in, no element of this plugin gives that price back
* An Integrations tab in the settings, drawn as a grid: one card per integrated plugin, saying whether it was found, with a switch to turn the integration on or off and a panel for what you decide about it
* A setup wizard that gets a new store showing instalments in about a minute
* Per-product settings, in the product panel and in quick edit

= Languages =

The plugin ships in English and is translated into Brazilian Portuguese. Other languages come from translate.wordpress.org, where you are welcome to contribute one.

= Credits =

The storefront icons use Font Awesome Free 6.7.2 by Fonticons, Inc. (https://fontawesome.com), bundled with the plugin and served from your own site, with no external request. Icons under CC BY 4.0, fonts under SIL OFL 1.1 and code under MIT — https://fontawesome.com/license/free

== External services ==

This plugin makes a single external request, and only when you ask it to.

The setup wizard offers a free trial of the Pro add-on. If — and only if — you fill that form in and submit it, your name, email address and phone number are sent to MeuMouse's licensing service at https://cloud.meumouse.com to issue the trial key, which is then emailed to you. Nothing is sent before you submit the form, and skipping the step sends nothing at all.
Terms: https://meumouse.com/termos-condicionais/ — Privacy: https://meumouse.com/politica-de-privacidade/

== Installation ==

1. Upload the plugin to `/wp-content/plugins/`, or install it from Plugins > Add New.
2. Activate the plugin.
3. The setup wizard opens on its own. After that, the settings live under the Custom Installments menu.

== Frequently Asked Questions ==

= Does this change the price the customer pays? =

Displaying the instalments does not. The upfront discount does: it is applied to the cart and checkout totals, and that is the whole point of it.

= Does it work with variable products? =

Yes. The instalment plan is calculated from the price of the selected variation.

= Is the plugin available in Portuguese? =

Yes. On a site set to Brazilian Portuguese the plugin appears as "Parcelas Customizadas para WooCommerce", with every text in Portuguese.

= Does it need a paid add-on? =

No. The features listed above are free. Some further ones — campaigns, a choice of which shop pages the elements appear on, and the design panel for every element — are shown in the settings, visibly locked, and unlock with the Pro add-on. What an element ships with never gets locked away: a lapsed licence returns it to its default appearance rather than breaking it.

== Screenshots ==

1. The instalment plan and the discounted upfront price, under the product price.
2. The full instalment table, shown in a popup on the product page.
3. The payment methods and card brands the store accepts.
4. The settings screen, with the instalments and the discounts.
5. The design panel for each element, with a live preview.
6. The setup wizard, which opens when the plugin is activated.

== Changelog ==

= 6.2.0 =

* The plugin is distributed and updated by WordPress.org. Updates arrive through your dashboard, like any other plugin from the directory.
* The "Check for updates" link is gone from the plugin row under Plugins: WordPress itself now looks for updates.
* MeuMouse's distribution service is no longer contacted. The only external request left is the Pro trial form, and only when you submit it.
* The readme and the plugin name are now written in English, which is the directory's base language. The Portuguese ones come from translate.wordpress.org.

= 6.1.1 =

* Fixed: on stores with a payment method that reads the cart to decide whether it is available, the dashboard's AJAX requests could answer with an error 502 — the media library failing to load, for one. The settings now list the enabled payment methods without asking each one whether it is available.

= 6.1.0 =

* Choose which shop pages the instalments and the discounts appear on: the product page, the shop loop, related products, search results, the cart, the checkout and everywhere else. Available with the Pro add-on.
* Until the plugin is listed on WordPress.org, updates arrive through MeuMouse's distribution service. The plugin stays free: there is no licence, key or purchase check in that request.
* A new "Check for updates" link on the plugin row, under Plugins. WordPress only looks twice a day; now you can look right away, and the answer appears there.
* The plugins screen no longer asks api.wordpress.org on every load because of the dependency the Pro add-on declares.

= 6.0.0 =

* Rebuilt from scratch as a free plugin. It continues the version numbering of Parcelas Customizadas para WooCommerce 5.x.
* Redesigned settings screen, with the plugin's logo in the header.
* Texts in Brazilian Portuguese, with the English translation included.
* Every option from 5.5.9 back in the settings, including the accordion, the two best instalments, the shortcode and widget for the payment methods, the instalment button style and the design panel for the elements.
* Styles of its own for the discounted price, an icon preview in the design panel, and the REM, EM, Pixel and % units on every measurement.

== Upgrade Notice ==

= 6.2.0 =
Updates now come from WordPress.org. Your settings do not change and nothing has to be set up again.

= 6.0.0 =
Replaces the earlier "Parcelas Customizadas para WooCommerce" plugin. Your settings are imported
automatically and nothing from the old plugin is deleted. Deactivate the old plugin once you have
checked your store.

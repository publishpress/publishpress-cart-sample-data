=== PublishPress Cart Sample Data ===
Contributors: publishpress
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.8.3
License: GPLv2 or later

Create removable sample data for PublishPress Cart and Studiocart development and QA sites.

== Description ==

Install alongside PublishPress Cart, PublishPress Cart Pro, or Studiocart. Open the active cart's Sample Data menu and click Generate Course Data or Generate Sports Data. Each creates six products with distinct featured images, 180 orders dated across the previous year, 36 recurring subscriptions, categories, and tags. Product images are copied to the Media Library and removed with the sample data. If you generated products with an older version, click Add Product Images on the Sample Data screen to add images without removing orders or subscriptions. Existing featured images are preserved. Four products in each set include real downloadable files, such as a workbook, a content calendar, a training plan and a warm-up guide. Paid generated orders for those products receive download access when the cart's download table is available. These bundled demo files are public assets served through each cart's download redirect. PublishPress Cart Pro also receives a global coupon and catalog records for a collection, post-checkout offer, and subscription upgrade path. Studiocart receives collection and post-checkout offer records when those post types are registered. The bundled `sample-data/sample_ppcart_tax_rates.csv` is a PublishPress Cart reference file for manual import; this release does not import tax rates or create affiliate records. Premium catalog records are demonstration placeholders, not fully configured checkout flows. Use Remove Sample Data to delete tagged records and their download access rows.

= Sample data and design buttons =

The Sample Data screen has a separate button for each set of data and each design.

Data (one set at a time; remove it to switch):

* Generate Course Data: Creator Course, Monthly Membership, Coaching Package, Template Bundle, Live Workshop and Free Starter Guide, in the Courses, Digital Downloads, and Coaching & Membership categories.
* Generate Sports Data: Marathon Training Plan, Club Membership, Personal Coaching, Strength & Conditioning Pack, Summer Sports Camp and Free Warm-up Guide, in the Training Plans, Coaching & Club, and Camps & Events categories.

Both sets have six products with images and downloads, one monthly subscription and one free product, and the same orders and subscriptions. Remove Sample Data also deletes the sample product categories once they are empty.

Designs (one at a time):

* Install Store Design: the Demo Store theme in teal and sand with course store text.
* Install Sports Design: the same theme in navy, blue and orange with sports store text and the sports products featured.
* Install Blocks Design: block pages in the default theme. Its text and colours follow the installed data.
* Install Elementor Design: editable Elementor pages on Hello Elementor. Its text, images and colours follow the installed data.

Each design offers the optional site title change, using a tagline that matches the design, and has its own Remove button.

= Demo store design =

The plugin includes a storefront theme, PublishPress Cart Demo Store, in its `themes` folder. It is a child theme of Ipsum, the WordPress default theme, so Ipsum must be installed. The Sample Data screen installs the data and the design separately: the Generate buttons create only the data, and Install Store Design or Install Sports Design (PublishPress Cart only, not Studiocart) applies the theme. Installing the design:

* switches to the PublishPress Cart Demo Store theme,
* adds Home, Shop and My account pages (an existing published `shop` page or Cart account page is reused),
* creates a Shop menu with the product categories,
* sets the Home page as the front page,
* optionally changes the site title to "PublishPress Cart" and the tagline to "Courses, templates and coaching for creators" (checked by default).

The theme has a store header and footer, a home page with a hero, product grid, category tiles, membership highlight and questions, a Shop page, product category archives, and a single product template with the Cart checkout form. It shows Cart products, so it works best with the sample data. Remove Store Design (or Remove Sports Design) restores the previous theme, front page settings, and site title and tagline if they were changed, and deletes the generated pages and menu. Remove Sample Data leaves the design in place. The theme is only available while this plugin is active.

= Block pages design =

A second store design, Install Blocks Design, keeps the default WordPress theme (Ipsum) and its own templates instead of adding new ones. The store is built from ordinary pages made of core blocks:

* a Home page (Ipsum's "Pages No Title" template) with a hero, benefits, three bestsellers with prices, category tiles, a Cart checkout block for the Free Starter Guide, and questions,
* a Shop page with category buttons and a product Query Loop,
* one page per product category under Shop, each with a filtered Query Loop,
* a My account page and a Shop menu,
* a simpler Ipsum header with a logo mark, the site name and the Shop menu (saved as a header customization, and skipped if the header is already customized).

Product pages use Cart's own product template. This design needs the sample data, because the pages are built from the generated products, and the same optional site title change is offered. Only one design can be installed at a time. Remove Blocks Design restores the previous settings and deletes the pages, menu and header customization. Remove Sample Data also removes this design.

= Elementor design =

Install and activate the free Elementor plugin, and install the Hello Elementor theme. Generate course or sports data, then click Install Elementor Design. The plugin switches to Hello Elementor and creates editable Elementor Home, Shop, category, product checkout, Cart, Checkout, My Account and Confirmation pages. The Shop page uses Cart's native product catalog when the shopping cart feature is available, so eligible products can be added to the cart and purchased through the assigned Cart and Checkout pages. Subscription products keep their own checkout. Pages use PublishPress Cart's native Elementor widgets when available; the Receipt widget requires a Cart version that includes it. Older versions retain shortcode fallbacks. Existing assigned pages are preserved; the design assigns its own pages and restores the previous assignments when removed. The Hello header gets a Shop menu with category, Cart and account links. Elementor Pro is not required. Older Cart versions without the shopping cart feature retain the direct product checkout flow.

The design uses the selected sample data, so Remove Sample Data also removes the Elementor pages and restores the previous theme, front page, site title and tagline, Cart page assignments, shopping cart setting, and Hello menu assignment. Remove Elementor Design keeps the product data. Existing non-sample pages and menus are not overwritten. Only one design can be installed at a time.

== Changelog ==

= 0.8.3 =
* Restore the full width of product checkout pages under Hello Elementor.
* Use native PublishPress Cart Elementor widgets for generated checkout, shop, cart and account layouts, with safe fallbacks on older Cart versions.
* Convert matching shortcode widgets on an existing generated Elementor store without changing other widgets.

= 0.8.2 =
* Stack the Elementor product details and checkout cards before medium-width screens make the details unreadable.
* Design and assign the current Cart Shop, Cart, Checkout, My Account and Confirmation pages in Elementor. Preserve and restore existing page assignments.
* Use Cart's native Shop catalog for add-to-cart products and keep subscription product checkout links.

= 0.8.1 =
* Keep the Elementor store design legible when another Elementor site kit defines global fonts, buttons and backgrounds.
* Show generated product checkout URLs and receipts with editable Elementor layouts on Hello Elementor. Style the generated account page when it belongs to the sample-data plugin.

= 0.8.0 =
* Add an Elementor design on Hello Elementor with editable Home, Shop and category pages, responsive layouts, product images and checkout form.
* Restore the previous Hello menu assignment when removing the design.

= 0.7.0 =
* Separate buttons for each data set (Generate Course Data, Generate Sports Data) and each design (Store, Sports, Blocks). The Sports design can be used with either data set.

= 0.6.0 =
* Added a sports store: choose Creator store or Sports store when generating sample data. Both store designs use the sports text, products and colours.
* Remove Sample Data now deletes the empty sample product categories.

= 0.5.0 =
* Added a second store design, Block pages, that keeps the default theme and builds the store from block pages. Choose it or the Demo Store theme on the Sample Data screen.

= 0.4.0 =
* Add the PublishPress Cart Demo Store theme, a storefront child theme of Ipsum, with its own Install and Remove Demo Store Design buttons.
* Give generated products descriptions, excerpts, a shop order and fitting categories: Courses, Digital Downloads, and Coaching & Membership.
* Add an option to rename the site to PublishPress Cart with a store tagline when installing the design.


= 0.3.3 =
* Add a distinct featured image to each generated product in PublishPress Cart and Studiocart.
* Add images to products generated by older versions without replacing existing featured images.
* Remove generated Media Library images when sample data is removed.

= 0.3.2 =
* Register the Sample Data submenu after the cart parent menu so Studiocart links open correctly.

= 0.3.1 =
* Add downloadable files to four products and download access for paid generated orders.
* Remove generated download access with the corresponding orders.

= 0.3.0 =
* Add Studiocart products, orders, subscriptions, categories, tags, and available premium catalog records.
* Limit generated subscriptions to paid recurring orders.

= 0.2.1 =
* Initial GitHub release of the companion plugin.

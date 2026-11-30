=== aqui Design Tool ===
Contributors: aquidev26
Tags: landscaping, landscaper, leads, design tool, lead generation
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Homeowners upload a yard photo and see a design on your website. Connects your site to your aqui account. No code to paste.

== Description ==

aqui puts a design tool on a landscaper's website. A homeowner uploads a photo of their yard, picks what they want, and sees a design with a budget range. You get their details, their photo and what they picked.

This plugin connects your WordPress site to your aqui account and puts your design button on every page. There is no code to paste and nothing else to install.

**You need an aqui account.** aqui is a paid service. Plans and prices are at [aquihere.com](https://aquihere.com/). This plugin is free and does nothing on its own.

= How it works =

1. Install and activate the plugin.
2. Open aqui in your WordPress menu and press Connect to aqui.
3. Say yes on aquihere.com. Your button is on your site.

To remove it, press Disconnect or deactivate the plugin.

== External services ==

This plugin relies on aqui, a service run by LandscAIpe LLC. It is what provides the design tool and the button.

* **Before you press Connect, the plugin sends nothing to aqui and loads nothing from aqui.**
* **When you press Connect**, your browser goes to aquihere.com. The address it opens carries your site's home address, the address of the plugin's screen to come back to, and a one-time random value. Nothing else is sent. aqui uses these to ask which aqui account the site belongs to, and to send you back.
* **Once connected**, every page of your site loads the aqui button, a script served by aqui (from `design.aquihere.com`, aqui's design tool). As with any embedded tool, a visitor's browser then contacts aqui, which receives the visitor's IP address, their browser details and the address of your site.
* **When a visitor uses the design tool**, the photo and the details they choose to enter are sent to aqui and passed on to you.

The plugin itself never contacts aqui from your server, and it stores no password, key or token: only your aqui account's public code.

aqui's terms: [https://aquihere.com/terms](https://aquihere.com/terms)
aqui's privacy policy: [https://aquihere.com/privacy](https://aquihere.com/privacy)

== Installation ==

1. In WordPress, go to Plugins, Add Plugin, and search for "aqui".
2. Press Install Now, then Activate.
3. On the aqui screen, press Connect to aqui and say yes on aquihere.com.

== Frequently Asked Questions ==

= Do I need an aqui account? =

Yes. aqui is a paid service and this plugin connects your site to it. Plans are at aquihere.com.

= Will it slow my site down? =

The button loads after your page does, so your page does not wait for it.

= I connected but I don't see the button =

The plugin clears the common caching plugins for you. If your hosting company keeps its own stored copy of your pages, clear it once from your hosting panel.

= Can I move the button to the other corner? =

Yes. Choose the corner on aquihere.com under Install.

= How do I take it off? =

Press Disconnect on the aqui screen, or deactivate the plugin.

== Screenshots ==

1. One screen, one button: Connect to aqui.
2. Say yes on aquihere.com. The question names your business and your website.
3. Connected. Your design button is on every page of your site.

== Changelog ==

= 1.0.0 =
* First public release: connect your site to your aqui account and show your design button on every page.

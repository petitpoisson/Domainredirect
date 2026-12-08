# Domainredirect
![Joomla](https://img.shields.io/badge/Joomla!-5.x%20%7C%206.x-5091CD?logo=joomla)
![PHP](https://img.shields.io/badge/PHP-%E2%89%A5%208.1-777BB4?logo=php)
[![License](https://img.shields.io/github/license/petitpoisson/Customquickicon?refresh=1)](https://github.com/petitpoisson/Customquickicon?refresh=1/blob/main/LICENSE)

## About
Joomla plugin to redirect from a domain name to another (when both domains point to the same site)

## Requirements note
This plugin is intended for Joomla! version 5 and above (tested under 5.x and 6.x branches), which require PHP 8.1+. Version 1.x is intended for Joomla! 3 and 4, and version 5 with B/C plugin acti ativated. It is **highly** recommended that you always use the latest supported versions of PHP and Joomla! to avoid problems and security issues. 

## Use case
This plugin is intended to redirect from one domain to another, in case your Joomla website has changed domain name, or multiple domains point to your website and you only wish to use one of them to avoid [https://en.wikipedia.org/wiki/Duplicate_content](duplicate content), so you need to redirect any wrongdomain.tld/subdir/page.html to the equivalent correctdomain.tld/subdir/page.html

Note that this plugin does what a correctly written .htaccess (or equivalent server config file) does, e.g. :

```RewriteEngine On
RewriteBase /
Rewritecond %{HTTP_HOST} !^www\.correctdomain\.tld
RewriteRule ^(.*)$ http://www.correctdomain\.tld/$1 [R=301,L]
# This redirects any page from any domain to the equivalent page on the www.correctdomain.tld domain
```

## Instructions
Download this plugin from this repo, or from the [Joomla! Extensions](https://extensions.joomla.org) website, or use "Install from web" inside Joomla!. Then activate the plugin (it is not done automatically) and set the parameters :
- Status: published if not yes done
- Target domain is the destination domain (the domain to redirect to) but be careful: you **CANNOT** use any http/https prefix. This parameter should be an actual [https://csrc.nist.gov/glossary/term/fully_qualified_domain_name](FQDN) so just use mydomain.tld or www.mydomain.tld or mysubdomain.mydomain.tld. To not specify any subdirectory or web page here (see below)
- Landing page is empty by default. If you set it, the plugin will redirect to this page instead of the page taken from the original address. In other words:
  - when this is _empty_, the plugin redirects from ``wrongdfomain.tld/subdir/page.html`` to ``correctdomain.tld/subdir/page.html``
  - if this is set to "someotherpage.html" then the plugin will redirect any query to ``wrongdomain.tld/anything`` to ``correctdomain.tld/someotherpage.html``.
- Disable redirection for /administrator: we **very strongly** advise you to keep the default value, which is YES. This means the plugin will redirect only in the frontend (any query to ``wrongdomain/administrator/page.html`` will not be redirected). If set to no, the plmugin will also redirect ``/administrator`` addresses. This can lead to serious problems (partly because identification and sessions in backend are linked to the domain), and could possibly prevent you from logging in the backend of your website. Plus, certain protection extensions like the excellent Admin Tools might detect this as a security breach and ban you from your own website. **You have been warned!**
- DEBUG mode: if set to yes, redirection is disabled and the plugin just displays a message with the parameters that will be used. This can be useful if you are unsure what the plugin will do when debug is disabled. 

## FAQ 
- **I published the plugin, now nothing works anymore!**  
The most probable cause is that there's no .htaccess file for Joomla. Did you think of renaming the htaccess.txt file to .htaccess at the site root ? If not, you should do it now.  Else, redirection might now work. There can also be another error, in which case see below how to manually deactivate the plugin.

- **I can't access the administration of my site, I can't deactivate the plugin!**  
We did tell you to leave the "Disable redirection for /administrator" to YES. Now you'll have to manually deactivate the plugin. Two methods : 1. FTP to your website, go to the /plugins/system/domainredirect directory and delete everything in there ; 2. Access your DB via phpmyadmin (or equivalent), in the #__extensions table, find the line where name is equal to "plg_system_domainredirect", edit it and set the enabled field (or published, for some Joomla! versions) to 0 (zero). 

- **Redirection does not work, the "target domain" has strange characters before it.**  
The "target domain" parameter **MUST NOT** contain any http/https prefix -- if the prefix is present, it can be transformed into strange characters sometimes. Go back to the plugin administration and please set the target domain correctly (without http:// and with subdomains, e.g. www).

- **Can I redirect from a page from my old site to a different page in my new site?**  
Yes. Use the Landing page parameter of the plugin. Now calling any page with the old domaine will redirect to the landing page in the target domain.

- **Can I redirect to a different domain/page if the source page/domain is différent?**  
No. The plugin can only subsititute domains in the source URL. 

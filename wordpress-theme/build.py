#!/usr/bin/env python3
"""Regenerate saltline-dholera/index.php from ../dholera/index.html and zip the theme.
Run from anywhere: python3 wordpress-theme/build.py"""
import re, os, zipfile
here = os.path.dirname(os.path.abspath(__file__))
src = open(os.path.join(here, '..', 'dholera', 'index.html')).read()
s = src
def r(a, b):
    global s
    assert s.count(a) == 1, ('not found once', a[:70], s.count(a))
    s = s.replace(a, b)
r('<!DOCTYPE html>\n<html lang="en">', "<?php if ( ! defined( 'ABSPATH' ) ) { exit; } $sd_cfg = sd_config(); ?><!DOCTYPE html>\n<html <?php language_attributes(); ?>>")
r('<meta charset="utf-8">', "<meta charset=\"<?php bloginfo( 'charset' ); ?>\">")
s, n = re.subn(r'<title>.*?</title>\n<meta name="claude:search"[^>]*>\n', '', s, count=1); assert n == 1
r('</head>', '<?php wp_head(); ?>\n</head>')
r('<body>', '<body <?php body_class(); ?>>\n<?php wp_body_open(); ?>')
s, n = re.subn(r"const CFG=\{.*?\};", "const CFG=<?php echo wp_json_encode( $sd_cfg ); ?>;", s, count=1); assert n == 1
s, n = re.subn(r"const L=\[\n.*?\n\];\n// Photos:[^\n]*\n", "const L=<?php echo wp_json_encode( sd_plots() ); ?>;\n", s, count=1, flags=re.S); assert n == 1
r("sel=2;list();", "sel=L.length>1?2:(L.length?1:null);list();")
r("</body>", "<?php wp_footer(); ?>\n</body>")
r('Schematic, not to scale. Listings and prices are sample entries for layout. ', 'Schematic, not to scale.<?php if ( sd_has_samples() ) : ?> Listings marked sample are placeholders.<?php endif; ?> ')
r('Brand name, contacts and listings are placeholders.', '<?php if ( sd_has_samples() ) : ?>Plots marked sample are placeholders.<?php endif; ?>')
r('<p class="small">Phone, email and address shown are placeholders.</p>', "<?php if ( 'desk@example.com' === $sd_cfg['email'] ) : ?><p class=\"small\">Phone, email and address shown are placeholders. Edit them in Appearance, Customize, Business details.</p><?php endif; ?>")
r('nav{position:sticky;top:0;', '.admin-bar nav{top:32px}\n@media(max-width:782px){.admin-bar nav{top:46px}}\nnav{position:sticky;top:0;')
r('Your enquiry opens as a ready-written WhatsApp message to our desk, so nothing is stored on this site.', 'Your enquiry is saved with our desk and opens as a ready-written WhatsApp message, so you can reach us at once.')
assert '<?' not in src
open(os.path.join(here, 'saltline-dholera', 'index.php'), 'w').write(s)
z = os.path.join(here, 'saltline-dholera.zip')
with zipfile.ZipFile(z, 'w', zipfile.ZIP_DEFLATED) as f:
    for name in sorted(os.listdir(os.path.join(here, 'saltline-dholera'))):
        f.write(os.path.join(here, 'saltline-dholera', name), 'saltline-dholera/' + name)
print('built', z)

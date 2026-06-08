# -*- coding: utf-8 -*-
"""
seed_event_pages.py
Insert default content for all 5 event pages directly into the
remote MySQL database via SSH, matching the static blade fallbacks.
"""

import sys
import json
import paramiko

if sys.platform == 'win32':
    sys.stdout.reconfigure(encoding='utf-8')

# ── Credentials ──────────────────────────────────────────────────────────────
SSH_HOST     = '145.79.212.201'
SSH_PORT     = 65002
SSH_USER     = 'u276796116'
SSH_PASSWORD = 'Jyoti@45j'
DB_USER      = 'u276796116_myevent'
DB_PASS      = 'Myevent1@1234'
DB_NAME      = 'u276796116_myevent'
PHP          = '/opt/alt/php82/usr/bin/php'
REMOTE_BASE  = 'domains/dimgrey-gaur-408933.hostingersite.com/myevent'

# ── Default data for each event page ─────────────────────────────────────────
EVENT_PAGES = [

    # ── 1. BIRTHDAY ──────────────────────────────────────────────────────────
    {
        'type': 'birthday',
        'title': 'Magical Birthday Decorations & Planning',
        'description': 'From balloon wonderlands to customized grand stage setups, we create breathtaking birthday experiences. Choose from our curated packages below or request a custom theme design.',
        'hero_image': '/storage/photos/1/products/birthday_decor.png',
        'packages': [
            {
                'title': 'Standard Package',
                'subtitle': 'CLASSIC EXCELLENCE',
                'description': 'Elegant decoration, perfect for intimate venue & home parties.',
                'price': '\u20b914,999',
                'features': [
                    'Theme Balloon Decoration (Up to 150 Balloons)',
                    'Premium Curtains or Foil Backdrop (8x8 ft Setup)',
                    '1 Decorated Cake Table Setup',
                    'LED Number Lights (Matching Birthday Age)',
                    'Welcome Board at Entrance',
                    'Standard Audio System & Mic',
                ]
            },
            {
                'title': 'Luxurious Package',
                'subtitle': 'LUXURY CELEBRATION',
                'description': 'Bespoke high-end theme decor for the absolute wow-factor.',
                'price': '\u20b939,999',
                'features': [
                    'Custom Themed Backdrop (Cocomelon, Jungle, Princess, Royal Gold)',
                    'Premium Organic Balloon Arch & Garlands (Up to 500 Balloons)',
                    'Plinth Cylinders & Pedestals for Cakes and Desserts',
                    '3D Cutouts, LED Marquee Numbers, and Neon Signages',
                    'Grand Entry Fog Effect (Matak Pot/Dry Ice) & Balloon Blast',
                    'Professional Photographer (3-Hour digital coverage)',
                    'Interactive Event Host / Emcee with Fun Games',
                ]
            }
        ],
        'gallery': [
            {'image': '/storage/photos/1/products/birthday_decor.png', 'title': 'Jungle Safari Theme', 'subtitle': 'Perfect for 1st & 2nd Birthdays'},
            {'image': '/storage/photos/1/products/cat_kids.png', 'title': 'Magical Princess Theme', 'subtitle': 'Elegant pink, lilac & white setups'},
            {'image': '/storage/photos/1/products/cat_anniversary.png', 'title': 'Chrome & Rose Gold Elegance', 'subtitle': 'High-end setups for milestone birthdays'},
        ],
        'testimonials': [
            {
                'name': 'Ritu & Akash Sharma',
                'location': 'Mumbai',
                'comment': 'MyEvent Factory made our daughter\'s first birthday absolutely magical. The Jungle Safari theme setup looked so clean, rich, and detailed. The host kept all kids engaged and the photography was professional. Highly recommend their Luxurious Package!',
                'rating': 5
            }
        ],
        'status': 'active'
    },

    # ── 2. BABY SHOWER ───────────────────────────────────────────────────────
    {
        'type': 'baby-shower',
        'title': 'Beautiful & Joyous Baby Shower Setups',
        'description': 'Make this special milestone unforgettable for the mother-to-be and families. We design soft, elegant cradles, pastel balloon arches, and customized visual setups.',
        'hero_image': '/storage/photos/1/products/baby_shower.png',
        'packages': [
            {
                'title': 'Standard Package',
                'subtitle': 'ELEGANT BASIC',
                'description': 'Beautiful traditional cradle setup with ambient decorations.',
                'price': '\u20b911,999',
                'features': [
                    'Cradle Decoration (Traditional/Modern Drapes)',
                    'Fresh Flower Arrangements & Garlands',
                    'Curtains and LED String Backdrop (8x8 ft Setup)',
                    '"Baby Shower" Neon Sign / Foil Letters',
                    'Entry Welcome Board with Easel Stand',
                    'Standard Spotlight Stage Lighting',
                ]
            },
            {
                'title': 'Premium Package',
                'subtitle': 'PREMIUM STYLING',
                'description': 'Luxurious theme setup with cradle floral archways and guest gift packing.',
                'price': '\u20b927,999',
                'features': [
                    'Theme Backdrop (Cloud & Stars, Teddy Bear, Pastel Balloon Clouds)',
                    'Luxury Cradle Decor with extensive floral and tulle layouts',
                    'Large Circular Floral backdrop or Balloon Ring setup',
                    'Custom cutouts (Baby block letters, moon, baby pram) with backlighting',
                    'Photo props area for guests (Sash, tiara, photo booth cutout props)',
                    'Custom Trousseau Style Return Gift Packing for guests',
                    'Professional Ambient Sound System with Mic',
                ]
            }
        ],
        'gallery': [
            {'image': '/storage/photos/1/products/baby_welcome.png', 'title': 'Pastel Clouds Theme', 'subtitle': 'Perfect cloud balloon theme'},
            {'image': '/storage/photos/1/products/baby_shower.png', 'title': 'Teddy & Stars Theme', 'subtitle': 'Warm and cozy cradle decoration'},
            {'image': '/storage/photos/1/products/cat_kids.png', 'title': 'Royal Floral Cradle', 'subtitle': 'Exquisite fresh flower work'},
        ],
        'testimonials': [
            {
                'name': 'Anjali & Varun Mehta',
                'location': 'Delhi-NCR',
                'comment': 'The Premium Baby Shower package was worth every rupee. The cloud themed setup and the flower-decked cradle looked stunning. Guest packaging for return gifts was done artistically. Thank you Parag Dalal and team!',
                'rating': 5
            }
        ],
        'status': 'active'
    },

    # ── 3. NAMING CEREMONY ───────────────────────────────────────────────────
    {
        'type': 'naming-ceremony',
        'title': 'Elegant Naming Ceremony Decorations',
        'description': 'Celebrate your little one\'s first name with a beautifully styled naming ceremony. We create traditional and modern setups that honor this auspicious occasion with elegance.',
        'hero_image': '/storage/photos/1/products/naming_ceremony.png',
        'packages': [
            {
                'title': 'Standard Package',
                'subtitle': 'TRADITIONAL ELEGANCE',
                'description': 'Beautifully arranged traditional naming ceremony setup.',
                'price': '\u20b99,999',
                'features': [
                    'Traditional Flower Decoration & Garlands',
                    'Backdrop with Baby Name Board',
                    'Puja Mandap Decoration',
                    'Welcome Board at Entrance',
                    'Floral Torana at Entry Gate',
                    'Standard Lighting Setup',
                ]
            },
            {
                'title': 'Premium Package',
                'subtitle': 'GRAND CELEBRATION',
                'description': 'Grand naming ceremony setup with professional coverage and complete decor.',
                'price': '\u20b922,999',
                'features': [
                    'Custom Theme Backdrop with Baby Name & Photo Display',
                    'Premium Floral Arch for Stage',
                    'Decorated Cradle / Baby Chair for Main Ceremony',
                    'Ambient LED & Fairy Light Setup throughout venue',
                    'Traditional Rangoli & Floral Pathway',
                    'Professional Photographer (2-hour coverage)',
                    'Return Gift Packing for Guests',
                ]
            }
        ],
        'gallery': [
            {'image': '/storage/photos/1/products/naming_ceremony.png', 'title': 'Floral Naming Setup', 'subtitle': 'Elegant traditional decoration'},
            {'image': '/storage/photos/1/products/baby_welcome.png', 'title': 'Baby Name Board Display', 'subtitle': 'Custom name backdrop'},
            {'image': '/storage/photos/1/products/cat_kids.png', 'title': 'Premium Stage Setup', 'subtitle': 'Grand ceremony decoration'},
        ],
        'testimonials': [
            {
                'name': 'Priya & Rohan Kapoor',
                'location': 'Pune',
                'comment': 'The naming ceremony decoration exceeded our expectations. The floral arch was breathtaking and the baby name board was beautifully crafted. Our guests were amazed. Will definitely book again!',
                'rating': 5
            }
        ],
        'status': 'active'
    },

    # ── 4. RUKHWAT ───────────────────────────────────────────────────────────
    {
        'type': 'rukhwat',
        'title': 'Exquisite Rukhwat Display & Trousseau Styling',
        'description': 'Showcase the bride\'s trousseau in the most artistic and elegant manner. Our Rukhwat display service transforms gifts into a breathtaking visual experience that your guests will remember.',
        'hero_image': '/storage/photos/1/products/rukhwat_display.png',
        'packages': [
            {
                'title': 'Standard Display',
                'subtitle': 'ELEGANT SHOWCASE',
                'description': 'Clean, elegant Rukhwat display with professional arrangement.',
                'price': '\u20b912,999',
                'features': [
                    'Professional arrangement of all trousseau items',
                    'Draping & backdrop setup (8x8 ft)',
                    'Decorative props and floral accents',
                    'Saree & lehenga display stands',
                    'Jewelry & accessory display trays',
                    'Welcome board with bride\'s name',
                ]
            },
            {
                'title': 'Grand Display',
                'subtitle': 'LUXURY SHOWCASE',
                'description': 'Lavish Rukhwat display with full styling, lighting, and photography.',
                'price': '\u20b929,999',
                'features': [
                    'Complete trousseau styling & arrangement (all items)',
                    'Premium backdrop with floral or fabric draping',
                    'Ambient LED lighting for each display zone',
                    'Dedicated saree, lehenga & bridal wear wall display',
                    'Jewellery display cases with velvet lining',
                    'Electronics & utility display zone',
                    'Professional Photography of display (2 hours)',
                    'Personalized name boards & themed props',
                ]
            }
        ],
        'gallery': [
            {'image': '/storage/photos/1/products/rukhwat_display.png', 'title': 'Bridal Trousseau Display', 'subtitle': 'Elegant saree & lehenga showcase'},
            {'image': '/storage/photos/1/products/cat_anniversary.png', 'title': 'Jewelry & Accessory Display', 'subtitle': 'Premium velvet-lined presentation'},
            {'image': '/storage/photos/1/products/birthday_decor.png', 'title': 'Full Rukhwat Spread', 'subtitle': 'Complete grand display setup'},
        ],
        'testimonials': [
            {
                'name': 'Sneha & Amit Joshi',
                'location': 'Surat',
                'comment': 'The Grand Rukhwat display was absolutely stunning. Every single item was arranged so thoughtfully and artistically. All our wedding guests were in awe. The photography captured everything beautifully. Highly recommend!',
                'rating': 5
            }
        ],
        'status': 'active'
    },

    # ── 5. CONCIERGE SERVICE ─────────────────────────────────────────────────
    {
        'type': 'concierge-service',
        'title': 'Premium Event Concierge & Coordination',
        'description': 'Let us handle every detail of your event from start to finish. Our dedicated concierge team ensures flawless execution, vendor coordination, and a stress-free celebration experience.',
        'hero_image': '/storage/photos/1/products/concierge_service.png',
        'packages': [
            {
                'title': 'Day-Of Coordination',
                'subtitle': 'EVENT DAY SUPPORT',
                'description': 'Professional on-site coordination for your event day.',
                'price': '\u20b915,999',
                'features': [
                    'Dedicated Event Coordinator (8-hour coverage)',
                    'Vendor check-in & management',
                    'Timeline creation & execution',
                    'Guest assistance & seating management',
                    'On-call troubleshooting support',
                    'Post-event vendor settlement assistance',
                ]
            },
            {
                'title': 'Full Service Planning',
                'subtitle': 'COMPLETE MANAGEMENT',
                'description': 'End-to-end event planning and execution from concept to completion.',
                'price': '\u20b949,999',
                'features': [
                    'Pre-event planning sessions (up to 3 consultations)',
                    'Venue scouting & booking assistance',
                    'Complete vendor sourcing & negotiation',
                    'Decoration concept & design approval',
                    'Full day-of coordination team (2 coordinators)',
                    'Catering & menu coordination',
                    'Guest RSVP & invitation management',
                    'Post-event wrap-up & feedback session',
                ]
            }
        ],
        'gallery': [
            {'image': '/storage/photos/1/products/concierge_service.png', 'title': 'Event Coordination Team', 'subtitle': 'Professional on-site management'},
            {'image': '/storage/photos/1/products/birthday_decor.png', 'title': 'Vendor Management', 'subtitle': 'Seamless multi-vendor coordination'},
            {'image': '/storage/photos/1/products/cat_anniversary.png', 'title': 'Luxury Event Execution', 'subtitle': 'Premium end-to-end planning'},
        ],
        'testimonials': [
            {
                'name': 'Kavita & Suresh Nair',
                'location': 'Bangalore',
                'comment': 'Hiring MyEvent Factory for full concierge service was the best decision. They handled everything — from venue booking to last-minute changes — without any stress on us. The wedding went perfectly smooth. Truly professional team!',
                'rating': 5
            }
        ],
        'status': 'active'
    },
]


# ── Helpers ───────────────────────────────────────────────────────────────────
def run_ssh(ssh, cmd, label=''):
    stdin, stdout, stderr = ssh.exec_command(cmd)
    exit_code = stdout.channel.recv_exit_status()
    out = stdout.read().decode('utf-8', errors='replace').strip()
    err = stderr.read().decode('utf-8', errors='replace').strip()
    if out: print(f"     OUT: {out}")
    if err: print(f"     ERR: {err}")
    return exit_code, out, err


def mysql_pipe(ssh, sql, label=''):
    """Pass SQL via printf pipe to avoid bash backtick/expansion issues."""
    safe = sql.replace("'", "'\"'\"'")
    cmd = f"printf '%s' '{safe}' | mysql -u {DB_USER} -p\"{DB_PASS}\" {DB_NAME}"
    print(f"  >> {label or sql[:60]}")
    return run_ssh(ssh, cmd)


def escape_sql_str(val):
    """Escape a Python string for safe SQL single-quote insertion."""
    if val is None:
        return 'NULL'
    escaped = str(val).replace('\\', '\\\\').replace("'", "\\'")
    return f"'{escaped}'"


# ── Main ──────────────────────────────────────────────────────────────────────
def main():
    print("=" * 60)
    print("  MyEvent Factory - Seed Event Pages")
    print("  Inserting default content for 5 event pages")
    print("=" * 60)

    print(f"\n[1/3] Connecting to {SSH_HOST}:{SSH_PORT} ...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(SSH_HOST, SSH_PORT, SSH_USER, SSH_PASSWORD, timeout=15)
    print("      OK - Connected!")

    print(f"\n[2/3] Inserting {len(EVENT_PAGES)} event pages ...")
    now = '2026-05-30 15:00:00'
    inserted = 0
    skipped  = 0

    for page in EVENT_PAGES:
        # Check if this type already exists
        check_sql = f"SELECT COUNT(*) as cnt FROM event_pages WHERE type = '{page['type']}';"
        code, out, _ = mysql_pipe(ssh, check_sql, f"Check if '{page['type']}' exists")

        if 'cnt' in out and out.split('\n')[-1].strip() != '0':
            print(f"     SKIP: '{page['type']}' already in DB")
            skipped += 1
            continue

        packages_json    = json.dumps(page['packages'],    ensure_ascii=False)
        gallery_json     = json.dumps(page['gallery'],     ensure_ascii=False)
        testimonials_json = json.dumps(page['testimonials'], ensure_ascii=False)

        insert_sql = (
            f"INSERT INTO event_pages "
            f"(type, title, description, hero_image, packages, gallery, testimonials, status, created_at, updated_at) "
            f"VALUES ("
            f"{escape_sql_str(page['type'])}, "
            f"{escape_sql_str(page['title'])}, "
            f"{escape_sql_str(page['description'])}, "
            f"{escape_sql_str(page['hero_image'])}, "
            f"{escape_sql_str(packages_json)}, "
            f"{escape_sql_str(gallery_json)}, "
            f"{escape_sql_str(testimonials_json)}, "
            f"{escape_sql_str(page['status'])}, "
            f"'{now}', '{now}'"
            f");"
        )

        code, out, err = mysql_pipe(ssh, insert_sql, f"INSERT '{page['type']}'")
        if code == 0:
            print(f"     OK: Inserted '{page['type']}'")
            inserted += 1
        else:
            print(f"     FAIL: '{page['type']}' - {err}")

    print(f"\n      Inserted: {inserted}   Skipped (already existed): {skipped}")

    print(f"\n[3/3] Clearing Laravel caches ...")
    for artisan in ['config:clear', 'route:clear', 'view:clear', 'cache:clear']:
        run_ssh(ssh, f'cd {REMOTE_BASE} && {PHP} artisan {artisan}', f"artisan {artisan}")
        print(f"     OK: artisan {artisan}")

    ssh.close()

    print("\n" + "=" * 60)
    print("  SEEDING COMPLETE!")
    print(f"  URL: https://dimgrey-gaur-408933.hostingersite.com/admin")
    print(f"  --> Admin > Event Pages should now show 5 entries")
    print("=" * 60)


if __name__ == '__main__':
    main()

# -*- coding: utf-8 -*-
"""
deploy_event_pages.py
Deploy Event Pages admin feature to Hostinger via SSH/SFTP + MySQL
"""

import os
import sys
import paramiko

# Fix Windows console encoding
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

LOCAL_BASE   = r'd:\qubnix\myeventfactory\myeventfactory\Furniture-Shop'
REMOTE_BASE  = 'domains/dimgrey-gaur-408933.hostingersite.com/myevent'


# ── Files to deploy ───────────────────────────────────────────────────────────
def L(rel):
    return os.path.join(LOCAL_BASE, rel.replace('/', os.sep))

def R(rel):
    return f"{REMOTE_BASE}/{rel}"

FILES = [
    # Routes
    (L('routes/web.php'),                                                          R('routes/web.php')),
    # Models
    (L('app/Models/EventPage.php'),                                                R('app/Models/EventPage.php')),
    # Controllers
    (L('app/Http/Controllers/EventPageController.php'),                            R('app/Http/Controllers/EventPageController.php')),
    (L('app/Http/Controllers/FrontendController.php'),                             R('app/Http/Controllers/FrontendController.php')),
    # Admin sidebar
    (L('resources/views/backend/layouts/sidebar.blade.php'),                       R('resources/views/backend/layouts/sidebar.blade.php')),
    # Admin event views
    (L('resources/views/backend/event/index.blade.php'),                           R('resources/views/backend/event/index.blade.php')),
    (L('resources/views/backend/event/create.blade.php'),                          R('resources/views/backend/event/create.blade.php')),
    (L('resources/views/backend/event/edit.blade.php'),                            R('resources/views/backend/event/edit.blade.php')),
    # Partials
    (L('resources/views/backend/event/partials/package-row.blade.php'),            R('resources/views/backend/event/partials/package-row.blade.php')),
    (L('resources/views/backend/event/partials/gallery-row.blade.php'),            R('resources/views/backend/event/partials/gallery-row.blade.php')),
    (L('resources/views/backend/event/partials/testimonial-row.blade.php'),        R('resources/views/backend/event/partials/testimonial-row.blade.php')),
    (L('resources/views/backend/event/partials/repeater-script.blade.php'),        R('resources/views/backend/event/partials/repeater-script.blade.php')),
]


# ── SQL statements ────────────────────────────────────────────────────────────
# NOTE: passed via echo pipe to avoid bash backtick substitution
CREATE_TABLE_SQL = (
    "CREATE TABLE IF NOT EXISTS event_pages ("
    "id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,"
    "type varchar(255) NOT NULL,"
    "title varchar(255) NOT NULL,"
    "description text DEFAULT NULL,"
    "hero_image varchar(255) DEFAULT NULL,"
    "packages longtext DEFAULT NULL,"
    "gallery longtext DEFAULT NULL,"
    "testimonials longtext DEFAULT NULL,"
    "status varchar(255) NOT NULL DEFAULT 'active',"
    "created_at timestamp NULL DEFAULT NULL,"
    "updated_at timestamp NULL DEFAULT NULL,"
    "PRIMARY KEY (id),"
    "UNIQUE KEY event_pages_type_unique (type)"
    ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
)

CHECK_TABLE_SQL = "SHOW TABLES LIKE 'event_pages';"

REGISTER_MIGRATION_SQL = (
    "INSERT IGNORE INTO migrations (migration, batch) "
    "SELECT '2026_05_30_000000_create_event_pages_table', COALESCE(MAX(batch),0)+1 FROM migrations;"
)


# ── Helpers ───────────────────────────────────────────────────────────────────
def run_ssh(ssh, cmd, label=''):
    label = label or cmd[:80]
    print(f"  >> {label}")
    stdin, stdout, stderr = ssh.exec_command(cmd)
    exit_code = stdout.channel.recv_exit_status()
    out = stdout.read().decode('utf-8', errors='replace').strip()
    err = stderr.read().decode('utf-8', errors='replace').strip()
    if out:
        print(f"     OUT: {out}")
    if err:
        print(f"     ERR: {err}")
    print(f"     Exit: {exit_code}")
    return exit_code, out, err


def mysql_run(ssh, sql, label=''):
    """
    Run SQL via echo pipe to avoid bash interpreting backticks.
    echo 'SQL' | mysql -u ... db
    """
    # Use single-quoted heredoc via printf to safely pass SQL
    safe_sql = sql.replace("'", "'\"'\"'")  # escape single quotes
    cmd = f"printf '%s' '{safe_sql}' | mysql -u {DB_USER} -p\"{DB_PASS}\" {DB_NAME}"
    return run_ssh(ssh, cmd, label or f"MySQL: {sql[:60]}")


# ── Main ──────────────────────────────────────────────────────────────────────
def main():
    print("=" * 60)
    print("  MyEvent Factory - Event Pages Deploy")
    print("  Target: dimgrey-gaur-408933.hostingersite.com")
    print("=" * 60)

    # [1] Connect
    print(f"\n[1/4] Connecting to {SSH_HOST}:{SSH_PORT} ...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(SSH_HOST, SSH_PORT, SSH_USER, SSH_PASSWORD, timeout=15)
    print("      OK - Connected!")

    # [2] Upload files
    print(f"\n[2/4] Uploading {len(FILES)} files via SFTP ...")
    sftp = ssh.open_sftp()
    ok = 0
    fail = 0
    for local_path, remote_path in FILES:
        if not os.path.exists(local_path):
            print(f"      MISSING: {local_path}")
            fail += 1
            continue
        remote_dir = '/'.join(remote_path.split('/')[:-1])
        ssh.exec_command(f'mkdir -p {remote_dir}')
        try:
            sftp.put(local_path, remote_path)
            rel = local_path.replace(LOCAL_BASE, '').lstrip(os.sep)
            print(f"      OK: {rel}")
            ok += 1
        except Exception as e:
            print(f"      FAIL: {local_path} -> {e}")
            fail += 1
    sftp.close()
    print(f"\n      Uploaded: {ok}   Failed: {fail}")

    # [3] DB migration
    print(f"\n[3/4] Running DB migration ...")
    code, out, err = mysql_run(ssh, CHECK_TABLE_SQL, "Check if table exists")
    if 'event_pages' in out:
        print("      Table already exists - skipping CREATE")
    else:
        mysql_run(ssh, CREATE_TABLE_SQL, "CREATE TABLE event_pages")
        mysql_run(ssh, REGISTER_MIGRATION_SQL, "Register migration")
        print("      Table created!")

    # [4] Clear Laravel caches
    print(f"\n[4/4] Clearing Laravel caches ...")
    for artisan in ['config:clear', 'route:clear', 'view:clear', 'cache:clear']:
        run_ssh(ssh, f'cd {REMOTE_BASE} && {PHP} artisan {artisan}', f"artisan {artisan}")

    ssh.close()

    print("\n" + "=" * 60)
    print("  DEPLOYMENT COMPLETE!")
    print(f"  URL: https://dimgrey-gaur-408933.hostingersite.com/admin")
    print(f"  --> Look for 'Event Pages' in the admin sidebar")
    print("=" * 60)


if __name__ == '__main__':
    main()

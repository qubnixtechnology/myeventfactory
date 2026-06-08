import os
import paramiko

SSH_HOST     = '145.79.212.201'
SSH_PORT     = 65002
SSH_USER     = 'u276796116'
SSH_PASSWORD = 'Jyoti@45j'

PHP          = '/opt/alt/php82/usr/bin/php'
LOCAL_BASE   = r'd:\qubnix\myeventfactory\myeventfactory\Furniture-Shop'
REMOTE_BASE  = 'domains/dimgrey-gaur-408933.hostingersite.com/myevent'

FILES = [
    'resources/views/backend/event/create.blade.php',
    'resources/views/backend/event/edit.blade.php',
    'resources/views/backend/event/partials/gallery-row.blade.php',
    'resources/views/backend/event/partials/repeater-script.blade.php'
]

try:
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(SSH_HOST, SSH_PORT, SSH_USER, SSH_PASSWORD, timeout=15)
    sftp = ssh.open_sftp()

    for f in FILES:
        lp = os.path.join(LOCAL_BASE, f.replace('/', os.sep))
        rp = f"{REMOTE_BASE}/{f}"
        
        remote_dir = '/'.join(rp.split('/')[:-1])
        ssh.exec_command(f"mkdir -p {remote_dir}")
        
        print(f"Deploying {f}...")
        sftp.put(lp, rp)

    sftp.close()

    print("Clearing cache...")
    cmds = [
        f"cd {REMOTE_BASE} && {PHP} artisan view:clear",
        f"cd {REMOTE_BASE} && {PHP} artisan cache:clear"
    ]
    for c in cmds:
        _, stdout, _ = ssh.exec_command(c)
        print(stdout.read().decode().strip())

    ssh.close()
    print("Done!")
except Exception as e:
    print(f"Error: {e}")

import os
import paramiko

host = '145.79.212.201'
port = 65002
user = 'u276796116'
password = 'Jyoti@45j'

local_base = r'd:\qubnix\myeventfactory\myeventfactory\Furniture-Shop'
remote_base = 'domains/dimgrey-gaur-408933.hostingersite.com/myevent'

files_to_sync = [
    (os.path.join(local_base, 'resources/views/frontend/layouts/head.blade.php'),
     f'{remote_base}/resources/views/frontend/layouts/head.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/layouts/header.blade.php'),
     f'{remote_base}/resources/views/frontend/layouts/header.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/index.blade.php'),
     f'{remote_base}/resources/views/frontend/index.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/layouts/footer.blade.php'),
     f'{remote_base}/resources/views/frontend/layouts/footer.blade.php'),
     
    (os.path.join(local_base, 'public/frontend/css/mef-animations.css'),
     f'{remote_base}/public/frontend/css/mef-animations.css'),

    (os.path.join(local_base, 'public/frontend/css/style.css'),
     f'{remote_base}/public/frontend/css/style.css'),

    (os.path.join(local_base, 'public/frontend/css/responsive.css'),
     f'{remote_base}/public/frontend/css/responsive.css'),

    (os.path.join(local_base, 'public/frontend/css/reset.css'),
     f'{remote_base}/public/frontend/css/reset.css'),

    (os.path.join(local_base, 'resources/views/frontend/layouts/master.blade.php'),
     f'{remote_base}/resources/views/frontend/layouts/master.blade.php'),

    (os.path.join(local_base, 'resources/views/frontend/pages/product-grids.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/product-grids.blade.php'),

    (os.path.join(local_base, 'resources/views/frontend/pages/product-lists.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/product-lists.blade.php'),

    (os.path.join(local_base, 'resources/views/frontend/pages/cart.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/cart.blade.php'),

    (os.path.join(local_base, 'resources/views/frontend/pages/checkout.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/checkout.blade.php'),

    (os.path.join(local_base, 'resources/views/frontend/pages/product_detail.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/product_detail.blade.php'),
]

try:
    print("Connecting to Hostinger via SSH/SFTP...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, port, user, password, timeout=15)
    
    sftp = ssh.open_sftp()
    
    for local_path, remote_path in files_to_sync:
        if not os.path.exists(local_path):
            print(f"ERROR: Local file does not exist: {local_path}")
            continue
            
        print(f"Uploading: {local_path} -> {remote_path}")
        # Ensure remote directory structure exists (just in case)
        remote_dir = os.path.dirname(remote_path)
        # sftp has no mkdir -p, we can use ssh to make sure the dir exists
        ssh.exec_command(f'mkdir -p {remote_dir}')
        sftp.put(local_path, remote_path)
        
    sftp.close()
    print("All files successfully uploaded!")
    
    # Update remote settings in MySQL
    print("\nUpdating settings table on hostinger database...")
    sql_update = (
        "UPDATE settings SET "
        "active_theme = 'rose_noir', "
        "primary_color = '#E11D48', "
        "accent_color = '#7C3AED', "
        "font_family = 'Inter';"
    )
    cmd_mysql = f'mysql -u u276796116_myevent -p"Myevent1@1234" u276796116_myevent -e "{sql_update}"'
    stdin, stdout, stderr = ssh.exec_command(cmd_mysql)
    exit_status = stdout.channel.recv_exit_status()
    
    print('MySQL STDOUT:', stdout.read().decode())
    err = stderr.read().decode()
    if err:
        print('MySQL STDERR:', err)
    else:
        print("Database updated successfully!")
        
    # Clear Laravel cache to ensure settings are loaded
    print("\nClearing Laravel cache on Hostinger...")
    artisan_cmd = f'cd {remote_base} && /opt/alt/php81/usr/bin/php artisan optimize:clear && /opt/alt/php81/usr/bin/php artisan view:clear'
    stdin, stdout, stderr = ssh.exec_command(artisan_cmd)
    exit_status = stdout.channel.recv_exit_status()
    print('Artisan STDOUT:', stdout.read().decode())
    print('Artisan STDERR:', stderr.read().decode())
    
    ssh.close()
    print("\nDeployment, DB Update, and cache flushing completed successfully!")
    
except Exception as e:
    print('Error occurred:', e)

import os
import paramiko

host = '145.79.212.201'
port = 65002
user = 'u276796116'
password = 'Jyoti@45j'

local_base = r'd:\qubnix\myeventfactory\myeventfactory\Furniture-Shop'
remote_base = 'domains/dimgrey-gaur-408933.hostingersite.com/myevent'

files_to_sync = [
    # Routing & Controller
    (os.path.join(local_base, 'routes/web.php'),
     f'{remote_base}/routes/web.php'),
     
    (os.path.join(local_base, 'app/Http/Controllers/FrontendController.php'),
     f'{remote_base}/app/Http/Controllers/FrontendController.php'),
     
    # Layouts
    (os.path.join(local_base, 'resources/views/frontend/layouts/header.blade.php'),
     f'{remote_base}/resources/views/frontend/layouts/header.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/layouts/footer.blade.php'),
     f'{remote_base}/resources/views/frontend/layouts/footer.blade.php'),
     
    # Created & Updated Pages
    (os.path.join(local_base, 'resources/views/frontend/pages/birthday.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/birthday.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/pages/baby-shower.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/baby-shower.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/pages/naming-ceremony.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/naming-ceremony.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/pages/rukhwat.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/rukhwat.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/pages/concierge-service.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/concierge-service.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/pages/about-us.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/about-us.blade.php'),
     
    (os.path.join(local_base, 'resources/views/frontend/pages/contact.blade.php'),
     f'{remote_base}/resources/views/frontend/pages/contact.blade.php'),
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
        # Ensure remote directory structure exists
        remote_dir = os.path.dirname(remote_path)
        ssh.exec_command(f'mkdir -p {remote_dir}')
        sftp.put(local_path, remote_path)
        
    sftp.close()
    print("\nAll new files successfully uploaded!")
    
    # Clear Laravel cache to ensure views compile and load
    print("\nClearing Laravel cache on Hostinger...")
    artisan_cmd = f'cd {remote_base} && /opt/alt/php81/usr/bin/php artisan optimize:clear && /opt/alt/php81/usr/bin/php artisan view:clear'
    stdin, stdout, stderr = ssh.exec_command(artisan_cmd)
    exit_status = stdout.channel.recv_exit_status()
    print('Artisan STDOUT:', stdout.read().decode())
    print('Artisan STDERR:', stderr.read().decode())
    
    ssh.close()
    print("\nDeployment and cache flushing completed successfully!")
    
except Exception as e:
    print('Error occurred:', e)

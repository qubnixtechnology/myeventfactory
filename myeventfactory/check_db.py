import paramiko

host = '145.79.212.201'
port = 65002
user = 'u276796116'
password = 'Jyoti@45j'

try:
    print("Connecting to Hostinger...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, port, user, password, timeout=10)
    
    # 1. Query current theme settings
    print("\n--- Current settings before change ---")
    cmd_select = 'mysql -u u276796116_myevent -p"Myevent1@1234" u276796116_myevent -e "SELECT active_theme, primary_color, accent_color, font_family FROM settings;"'
    stdin, stdout, stderr = ssh.exec_command(cmd_select)
    exit_status = stdout.channel.recv_exit_status()
    print(stdout.read().decode())
    
    # 2. Update to Premium Rose Gold theme
    print("Updating theme to Premium Rose Gold & Slate...")
    sql_update = (
        "UPDATE settings SET "
        "active_theme = 'rose_gold', "
        "primary_color = '#d48c82', "
        "accent_color = '#1e1e2f', "
        "font_family = 'Outfit';"
    )
    cmd_update = f'mysql -u u276796116_myevent -p"Myevent1@1234" u276796116_myevent -e "{sql_update}"'
    stdin, stdout, stderr = ssh.exec_command(cmd_update)
    exit_status = stdout.channel.recv_exit_status()
    print('SQL STDOUT:', stdout.read().decode())
    print('SQL STDERR:', stderr.read().decode())
    
    # 3. Query after change
    print("\n--- Active settings after update ---")
    stdin, stdout, stderr = ssh.exec_command(cmd_select)
    exit_status = stdout.channel.recv_exit_status()
    print(stdout.read().decode())
    
    # 4. Clear cache to make sure changes are live
    base = 'domains/dimgrey-gaur-408933.hostingersite.com'
    print("Clearing Laravel caches...")
    ssh.exec_command(f'cd {base}/myevent && /opt/alt/php82/usr/bin/php artisan optimize:clear')
    
    ssh.close()
except Exception as e:
    print('Error:', e)

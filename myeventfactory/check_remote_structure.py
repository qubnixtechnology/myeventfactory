import paramiko

host = '145.79.212.201'
port = 65002
user = 'u276796116'
password = 'Jyoti@45j'

try:
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(host, port, user, password, timeout=10)
    
    base = 'domains/dimgrey-gaur-408933.hostingersite.com'
    
    commands = [
        f'ls -la {base}',
        f'ls -la {base}/public_html',
    ]
    
    for cmd in commands:
        print(f'=== Running: {cmd} ===')
        stdin, stdout, stderr = ssh.exec_command(cmd)
        exit_status = stdout.channel.recv_exit_status()
        print('STDOUT:')
        print(stdout.read().decode())
        print('STDERR:')
        print(stderr.read().decode())
        
    ssh.close()
except Exception as e:
    print('Error:', e)

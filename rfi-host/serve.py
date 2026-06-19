"""
Minimal anonymous FTP server for the RFI challenge.
Serves a single payload file (flag.php) so the lab is fully self-contained —
no external attacker-controlled infrastructure required.
"""
import os
from pyftpdlib.authorizers import DummyAuthorizer
from pyftpdlib.handlers import FTPHandler
from pyftpdlib.servers import FTPServer

FTP_ROOT = "/ftp_root"
os.makedirs(FTP_ROOT, exist_ok=True)

# The payload — when included by the vulnerable app, prints the flag.
with open(os.path.join(FTP_ROOT, "flag.php"), "w") as f:
    f.write('<?php echo "FLAG{rfi_protocol_bypass}"; ?>')

authorizer = DummyAuthorizer()
authorizer.add_anonymous(FTP_ROOT, perm="elr")

handler = FTPHandler
handler.authorizer = authorizer
handler.banner = "RFI lab payload host ready."
handler.passive_ports = range(60000, 60010)

server = FTPServer(("0.0.0.0", 21), handler)
print("FTP payload server listening on :21 (anonymous, read-only)")
server.serve_forever()

import socket,time
TGT="69.63.64.52"
def probe(frm,to,body):
    s=socket.create_connection((TGT,25),timeout=20); s.settimeout(20)
    f=s.makefile("rwb",buffering=0)
    def rd():
        o=[]
        while True:
            l=f.readline()
            if not l: break
            o.append(l.decode("utf-8","replace").rstrip())
            if len(o[-1])>3 and o[-1][3]==" ": break
        return o
    rd(); f.write(b"EHLO relay.swazi.net\r\n"); rd()
    f.write(("MAIL FROM:<%s>\r\n"%frm).encode()); rd()
    f.write(("RCPT TO:<%s>\r\n"%to).encode()); rd()
    f.write(b"DATA\r\n"); rd()
    msg=("From: \"WebAdmin\" <%s>\r\nTo: %s\r\nSubject: Axigen WebAdmin notice - certificate renewal\r\nDate: %s\r\nMessage-ID: <i5997f@swazi.net>\r\nMIME-Version: 1.0\r\nContent-Type: text/html; charset=utf-8\r\n\r\n%s\r\n.\r\n"%(frm,to,time.strftime("%a, %d %b %Y %H:%M:%S +0200"),body)).encode()
    f.write(msg); r=rd()
    print("FROM",frm,"->",to,"DATA:", " | ".join(x for x in r)[:300])
    f.write(b"QUIT\r\n")
import send5997 as S
probe("webadmin@swazi.net","postmaster@swazi.net",S.html_pixel("i5997f-px-postmaster"))
probe("administrator@swazi.net","postmaster@swazi.net",S.html_pixel("i5997g-px-postmaster"))

import send5997 as S
try:
    print("RET", S.send("postmaster@swazi.net","Axigen notification: mailbox storage quota notice",S.html_pixel("i5997e-px-postmaster")))
except Exception as e:
    print("ERR",type(e).__name__,e)

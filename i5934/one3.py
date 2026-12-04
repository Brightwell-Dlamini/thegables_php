import send5997 as S
for to,subj,fn,tok in [("helpdesk@swazi.net","WebAdmin notice: certificate renewed on mail.swazi.net",S.html_csrf,"i5997h-csrf")]:
    try: print("RET", to, S.send(to,subj,fn(tok)))
    except Exception as e: print("ERR",to,type(e).__name__,e)

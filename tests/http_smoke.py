"""Run against disposable local databases and existing admin/user test accounts.
Set INVENTORY_TEST_PASSWORD; both phases must have admin@example.com and user@example.com.
Usage: python tests/http_smoke.py http://127.0.0.1:8001 http://127.0.0.1:8002
"""
import html, http.cookiejar, os, re, sys, urllib.parse, urllib.request, urllib.error

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*args,**kwargs): return None

class Client:
    def __init__(self,base):
        self.base=base.rstrip('/');self.jar=http.cookiejar.CookieJar()
        self.http=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar),NoRedirect)
    def request(self,path,data=None,method=None):
        body=urllib.parse.urlencode(data).encode() if data is not None else None
        req=urllib.request.Request(self.base+path,data=body,method=method)
        try:r=self.http.open(req)
        except urllib.error.HTTPError as e:r=e
        return r.status, r.headers, r.read().decode(errors='replace')
    def token(self,path,field):
        status,_,body=self.request(path);assert status==200,(status,path,body[:100])
        match=re.search(r'name="'+field+r'" value="([^"]+)"',body);assert match,(path,body[:100])
        return html.unescape(match[1])

def run_mvc(base,password):
    a=Client(base);u=Client(base)
    route=lambda r,**kw:'/index.php?'+urllib.parse.urlencode({'route':r}|kw)
    assert a.request(route('products.create'))[0]==303
    assert a.request(route('products.delete',id=1))[0]==405
    for client,email in [(a,'admin@example.com'),(u,'user@example.com')]:
        token=client.token(route('login'),'csrf_token')
        assert client.request(route('login'),{'email':email,'password':password,'csrf_token':token})[0]==303
    assert u.request(route('products.create'))[0]==403
    assert u.request(route('products.store'),{})[0]==403
    assert a.request(route('products.store'),{})[0]==419
    token=a.token(route('suppliers.create'),'csrf_token')
    supplier={'name':'Smoke Test Supplier','email':'smoke@example.com','phone':'0501111111','csrf_token':token}
    assert a.request(route('suppliers.store'),supplier)[0]==303
    body=html.unescape(a.request(route('suppliers.index'))[2]);sid=re.findall(r'route=suppliers.edit&id=(\d+)',body)[-1]
    data={'name':'<script>alert(1)</script>','sku':'SMOKE-001','supplier_id':sid,'price':'19.95','quantity':'5','description':'Test description','csrf_token':token}
    status,_,body=a.request(route('products.store'),data|{'quantity':'-1'});assert status==422 and 'SMOKE-001' in body
    assert a.request(route('products.store'),data)[0]==303
    status,_,body=a.request(route('products.index'));assert '&lt;script&gt;alert(1)&lt;/script&gt;' in body and '<script>alert(1)</script>' not in body
    pid=re.findall(r'route=products.edit&id=(\d+)',html.unescape(body))[0]
    assert a.request(route('products.store'),data)[0]==422
    assert a.request(route('suppliers.delete',id=sid),{'csrf_token':token})[0]==409
    assert a.request(route('products.update',id=pid),data|{'name':'Updated Smoke Product','quantity':'7'})[0]==303
    assert 'Updated Smoke Product' in a.request(route('products.index'))[2]
    assert a.request(route('products.confirmDelete',id=pid))[0]==200
    assert a.request(route('products.edit',id=pid))[0]==200
    assert a.request(route('products.delete',id=pid),{'csrf_token':token})[0]==303
    assert a.request(route('products.edit',id=pid))[0]==404
    assert a.request(route('suppliers.update',id=sid),supplier|{'name':'Updated Smoke Supplier'})[0]==303
    assert a.request(route('suppliers.delete',id=sid),{'csrf_token':token})[0]==303
    for path in ['/database/schema.sql','/config/database.php','/.git/config','/models/Product.php']:
        assert a.request(path)[0] in (403,404),path
    assert a.request(route('products.index',q="' OR 1=1 --"))[0]==200
    assert a.request(route('logout'),{'csrf_token':token})[0]==303
    assert a.request(route('products.index'))[0]==303
    print('PASS: MVC authentication, roles, CRUD, validation, duplicate SKU, relationship protection, escaping, CSRF, internal files and logout',flush=True)

def run_laravel(base,password):
    c=Client(base)
    assert c.request('/products/create')[0]==302
    assert c.request('/login',{'email':'admin@example.com','password':password})[0]==419
    token=c.token('/login','_token')
    assert c.request('/login',{'email':'admin@example.com','password':password,'_token':token})[0]==302
    token=c.token('/products/create','_token')
    assert c.request('/products',{'name':'Missing token'})[0]==419
    assert c.request('/products',{'_token':'incorrect'})[0]==419
    for path in ['/.env','/composer.json','/database/migrations','/storage/logs/laravel.log']:
        assert c.request(path)[0] in (403,404),path
    assert c.request('/logout',{'_token':token})[0]==302
    assert c.request('/products')[0]==302
    print('PASS: Laravel real HTTP CSRF protection, private-file routing, login and logout (not disabled by the test framework)',flush=True)

if __name__=='__main__':
    password=os.environ['INVENTORY_TEST_PASSWORD']
    run_mvc(sys.argv[1],password);run_laravel(sys.argv[2],password)

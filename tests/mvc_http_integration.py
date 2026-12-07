"""MVC regression checks; run only against a disposable five-product SQL import."""
import http.cookiejar
import json
import os
from pathlib import Path
import urllib.error
import urllib.request

url = os.environ.get('FTF_TEST_URL', 'http://127.0.0.1:8123/api.php')
base = url.rsplit('/', 1)[0]
client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

def request(path, method='GET', payload=None, content_type='application/json'):
    data = None if payload is None else (payload if isinstance(payload, bytes) else json.dumps(payload).encode())
    req = urllib.request.Request(base + path, data=data, method=method, headers={'Content-Type': content_type})
    try:
        with client.open(req) as response:
            return response.status, response.headers, response.read()
    except urllib.error.HTTPError as response:
        return response.code, response.headers, response.read()

status, headers, body = request('/index.php')
assert status == 200 and b'id="root"' in body
assert 'text/html' in headers['Content-Type']
assert body == (Path(__file__).resolve().parents[1] / 'php/app.html').read_bytes(), 'entry point must serve the packaged application view'
status, headers, body = request('/api.php', method='PUT')
assert status == 405 and headers['Allow'] == 'GET, POST'
assert request('/api.php', method='POST', payload=b'{}', content_type='text/plain')[0] == 415
assert request('/api.php', method='POST', payload=b'{broken')[0] == 400
status, headers, body = request('/api.php')
state = json.loads(body)
assert headers['Cache-Control'] == 'no-store'
token = state['csrfToken']
assert request('/api.php', method='POST', payload={'action':'invalid','csrfToken':token})[0] == 400
# An initial rejected mutation rolls back its new cart rather than polluting the session.
assert request('/api.php', method='POST', payload={'action':'add','productId':1,'quantity':31,'csrfToken':token})[0] == 400
state = json.loads(request('/api.php')[2])
assert state['quantities'] == {}
state = json.loads(request('/api.php', method='POST', payload={'action':'add','productId':1,'quantity':1,'csrfToken':token})[2])
assert state['quantities'] == {'1':1}
# The caller cannot select another cart by injecting its own cartId.
other = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
with other.open(url) as response: other_state = json.load(response)
req = urllib.request.Request(url, data=json.dumps({'action':'checkout','cartId':1,'csrfToken':other_state['csrfToken']}).encode(), headers={'Content-Type':'application/json'})
with other.open(req) as response: assert json.load(response)['quantities'] == {}
assert json.loads(request('/api.php')[2])['quantities'] == {'1':1}
assert json.loads(request('/api.php', method='POST', payload={'action':'checkout','csrfToken':token})[2])['quantities'] == {}
print('PASS: MVC HTML view; original compiled assets; HTTP errors; JSON errors; response headers; rollback recovery; cart ownership')

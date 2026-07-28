import json
import os
from urllib.request import Request, urlopen
from urllib.error import HTTPError

BASE = 'http://127.0.0.1:8000/api/ai-chat'
SESSION_ID = 'audit_session_001'
FILE_PATH = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', 'storage', 'ai-chat-sessions', f'{SESSION_ID}.json'))

print('SESSION_ID:', SESSION_ID)
print('FILE_PATH:', FILE_PATH)
print('EXISTS BEFORE:', os.path.exists(FILE_PATH))
if os.path.exists(FILE_PATH):
    print('CONTENT BEFORE:')
    print(open(FILE_PATH, 'r', encoding='utf-8').read())
else:
    print('CONTENT BEFORE: <missing>')
print('---')

def post(action, data):
    payload = {'action': action, 'session_id': SESSION_ID}
    payload.update(data)
    body = json.dumps(payload).encode('utf-8')
    req = Request(BASE, data=body, headers={'Content-Type': 'application/json'})
    try:
        with urlopen(req) as res:
            raw = res.read().decode('utf-8')
            print(f'=== {action} ===')
            print('HTTP_STATUS:', res.status)
            print('HEADERS:')
            for k, v in res.getheaders():
                print(f'  {k}: {v}')
            print('BODY_RAW:')
            print(raw)
            print('BODY_JSON:')
            try:
                print(json.dumps(json.loads(raw), indent=2, ensure_ascii=False))
            except Exception as e:
                print('JSON PARSE ERROR:', e)
            print('---')
            return json.loads(raw)
    except HTTPError as e:
        raw = e.read().decode('utf-8')
        print(f'=== {action} ERROR ===')
        print('HTTP_STATUS:', e.code)
        print('HEADERS:')
        for k, v in e.headers.items():
            print(f'  {k}: {v}')
        print('BODY_RAW:')
        print(raw)
        print('---')
        raise

list_before = post('list', {})
create_resp = post('create', {'title': 'Audit Create', 'model': 'gpt-4'})
conv_id = create_resp.get('data', {}).get('id')
print('CONVERSATION_ID CREATED:', conv_id)
print('CONTENT AFTER CREATE:')
print(open(FILE_PATH, 'r', encoding='utf-8').read())
print('---')
if conv_id:
    add_resp = post('add-message', {'conversation_id': conv_id, 'content': 'Audit message body', 'role': 'user'})
    print('CONTENT AFTER ADD-MESSAGE:')
    print(open(FILE_PATH, 'r', encoding='utf-8').read())
    print('---')
    list_after = post('list', {})

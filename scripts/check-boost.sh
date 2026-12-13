#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
python3 - <<'PY'
import json
import selectors
import subprocess
import tomllib
from pathlib import Path

cfg = tomllib.loads(Path('.codex/config.toml').read_text())['mcp_servers']['laravel-boost']
assert cfg['command'] == 'php' and cfg['args'] == ['artisan', 'boost:mcp']
process = subprocess.Popen([cfg['command'], *cfg['args']], stdin=subprocess.PIPE, stdout=subprocess.PIPE, stderr=subprocess.PIPE)
selector = selectors.DefaultSelector()
selector.register(process.stdout, selectors.EVENT_READ)
def send(payload):
    process.stdin.write((json.dumps(payload) + '\n').encode())
    process.stdin.flush()
def receive(expected_id):
    for _ in range(10):
        if not selector.select(timeout=15):
            raise RuntimeError('MCP response timed out')
        line = process.stdout.readline()
        if not line:
            raise RuntimeError('MCP process exited')
        response = json.loads(line)
        if response.get('id') == expected_id:
            assert 'error' not in response, response
            return response['result']
    raise RuntimeError('MCP response not received')
try:
    send({'jsonrpc':'2.0','id':1,'method':'initialize','params':{'protocolVersion':'2025-03-26','capabilities':{},'clientInfo':{'name':'bazar-ci','version':'1.0'}}})
    result = receive(1)
    assert 'serverInfo' in result, result
    send({'jsonrpc':'2.0','method':'notifications/initialized'})
    send({'jsonrpc':'2.0','id':2,'method':'tools/list','params':{}})
    result = receive(2)
    tools = [tool['name'] for tool in result['tools']]
    assert tools, 'No Boost tools available'
    print('Boost MCP handshake successful; tools:', ', '.join(tools))
finally:
    process.terminate()
    try:
        process.communicate(timeout=5)
    except subprocess.TimeoutExpired:
        process.kill()
        process.communicate()
PY

from pathlib import Path
import json
base = Path('app/Controllers')
bc = base / 'BaseController.php'
text = bc.read_text(encoding='utf-8')
if 'protected function getRequestData' not in text:
    insert = "\n    protected function getRequestData(): array\n    {\n        $data = $this->request->getJSON(true);\n\n        if (empty($data)) {\n            $raw = $this->request->getBody();\n            $data = json_decode($raw, true);\n        }\n\n        if (!is_array($data)) {\n            $data = $this->request->getPost() or [];\n        }\n\n        return is_array($data) ? $data : [];\n    }\n\n"
    marker = "        // Preload any models, libraries, etc, here.\n        // $this->session = service('session');\n    }\n"
    if marker in text:
        text = text.replace(marker, marker + insert)
    else:
        text = text.rstrip()[:-1] + insert + '\n}'
    bc.write_text(text, encoding='utf-8')
    print('Patched BaseController')
else:
    print('BaseController already patched')
for p in sorted(base.glob('C_exo*.php')):
    t = p.read_text(encoding='utf-8')
    if '$this->request->getJSON(true)' in t:
        new = t.replace('$data = $this->request->getJSON(true);', '$data = $this->getRequestData();')
        if new != t:
            p.write_text(new, encoding='utf-8')
            print(f'Patched {p.name}')

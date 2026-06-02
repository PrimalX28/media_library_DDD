from pathlib import Path
import re
root = Path(r"c:\xampp\htdocs\PHP_OOP_DDD_MVC_SOLID")
app_root = root / 'App'
for php_file in app_root.rglob('*.php'):
    text = php_file.read_text(encoding='utf-8')
    rel_dir = php_file.parent.relative_to(app_root)
    namespace = 'App' + ''.join(f'\\{part}' for part in rel_dir.parts)
    if 'namespace ' in text:
        text = re.sub(r'namespace\s+[^;]+;', lambda m, namespace=namespace: f'namespace {namespace};', text, count=1)
    else:
        text = re.sub(r'(<\?php\s*)', lambda m: m.group(1) + f'namespace {namespace};\n\n', text, count=1)
    php_file.write_text(text, encoding='utf-8')
print('namespaces normalized')
import requests, re, html

s = requests.Session()
lp = s.get('http://127.0.0.1:8000/login')
t = re.search(r'name="_token" value="([^"]+)"', lp.text).group(1)
s.post('http://127.0.0.1:8000/login', data={'_token': t, 'email': 'admin@nyemilsaji.com', 'password': 'password'}, allow_redirects=True)

r = s.get('http://127.0.0.1:8000/admin/statistics')
c = r.text

# Find section between "Top 10 Menu" and "Peak Hours"
start_marker = 'Top 10 Menu Terlaris'
end_marker = 'Peak Hours'
idx_start = c.find(start_marker)
idx_end = c.find(end_marker)
if idx_start >= 0:
    section = c[idx_start:idx_end]
    # Also get a bit before and after
    full_section = c[max(0,idx_start-500):idx_end+2000]
else:
    full_section = c

# Find what's in the topMenu card
print("=== Full section around Top Menu ===")
print(full_section[:3000])

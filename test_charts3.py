import requests, re, html

s = requests.Session()
lp = s.get('http://127.0.0.1:8000/login')
t = re.search(r'name="_token" value="([^"]+)"', lp.text).group(1)
s.post('http://127.0.0.1:8000/login', data={'_token': t, 'email': 'admin@nyemilsaji.com', 'password': 'password'}, allow_redirects=True)

r = s.get('http://127.0.0.1:8000/admin/statistics')
c = r.text

# Find the topMenuChart canvas and extract surrounding content
idx = c.find('topMenuChart')
start = max(0, idx - 2000)
end = min(len(c), idx + 50)
segment = c[start:end]

# Check if the x-init contains actual data (labels/values)
print("=== Looking for chart data in HTML ===")
checks = ['Nasi Goreng', 'Pisang Goreng', 'total_sold', 'labels', 'values', 'doughnut']
for ch in checks:
    if ch in segment:
        print(f'  FOUND: {ch}')
    else:
        print(f'  MISSING: {ch}')

# Also check financial report dailyRevenue
r2 = s.get('http://127.0.0.1:8000/admin/financial-report')
c2 = r2.text
idx2 = c2.find('revenueChart')
seg2 = c2[max(0,idx2-1000):idx2+100]
print("\n=== Financial Report chart data ===")
checks2 = ['2026', 'dailyRevenue', 'labels', 'values', 'array_keys']
for ch in checks2:
    if ch in seg2:
        print(f'  FOUND: {ch}')
    else:
        print(f'  MISSING: {ch}')

# Show the x-init content from financial report
m = re.search(r'x-init="(.{0,500})"', seg2)
if m:
    print(f'\n  x-init start: {html.unescape(m.group(1)[:300])}')

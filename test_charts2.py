import requests, re, json, html

s = requests.Session()
lp = s.get('http://127.0.0.1:8000/login')
t = re.search(r'name="_token" value="([^"]+)"', lp.text).group(1)
s.post('http://127.0.0.1:8000/login', data={'_token': t, 'email': 'admin@nyemilsaji.com', 'password': 'password'}, allow_redirects=True)

# Test Statistics with default filter (bulan)
r = s.get('http://127.0.0.1:8000/admin/statistics')
c = r.text

# Extract x-init data to see what data is passed
import re
# Find x-init on topMenuChart
match = re.search(r'id="topMenuChart"[^>]*x-init="([^"]+)"', c)
if match:
    init_code = match.group(1)
    print("=== topMenuChart x-init (truncated) ===")
    print(init_code[:1000])
else:
    # Try to find the x-init in the canvas
    idx = c.find('topMenuChart')
    if idx >= 0:
        print("Found topMenuChart at", idx)
        print(c[idx-200:idx+400])
    else:
        print("topMenuChart NOT FOUND")

# Check for peakHourChart
print("\n=== peakHourChart presence ===")
print('peakHourChart' in c)

# Check for revenueChart on financial report
r2 = s.get('http://127.0.0.1:8000/admin/financial-report')
c2 = r2.text
print("\n=== Financial Report ===")
print('revenueChart' in c2)

# Check stats data in the HTML (look for numbers)
print("\n=== Stats values in HTML ===")
for n in re.findall(r'Rp ([\d.]+)', c):
    print(f'  Rp {n}')
for n in re.findall(r'(\d+)\s*porsi', c):
    print(f'  {n} porsi')

print("\n=== Report values in HTML ===")
for n in re.findall(r'Rp ([\d.]+)', c2):
    print(f'  Rp {n}')

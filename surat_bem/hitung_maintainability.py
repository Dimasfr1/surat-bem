import math

data = [
    {
        "bahasa": "C++",
        "loc": 1741,
        "cc": 0,
        "volume": 0
    },
    {
        "bahasa": "JavaScript",
        "loc": 1293,
        "cc": 0,
        "volume": 0
    },
    {
        "bahasa": "PHP",
        "loc": 488,
        "cc": 0,
        "volume": 0
    },
    {
        "bahasa": "Java",
        "loc": 1425,
        "cc": 0,
        "volume": 0
    },
    {
        "bahasa": "Python",
        "loc": 592,
        "cc": 0,
        "volume": 0
    }
]

def hitung_mi(volume, cc, loc):
    mi = 171 - (5.2 * math.log(volume)) - (0.23 * cc) - (16.2 * math.log(loc))
    mi_100 = max(0, min(100, mi * 100 / 171))
    return mi_100

def kategori(mi):
    if mi >= 85:
        return "Sangat Baik"
    elif mi >= 65:
        return "Baik"
    elif mi >= 40:
        return "Sedang"
    else:
        return "Rendah"

print("HASIL MAINTAINABILITY INDEX")
print("=" * 80)
print(f"{'Bahasa':<15} {'LOC':>8} {'CC':>8} {'Volume':>12} {'MI':>10} {'Kategori':>15}")
print("-" * 80)

for item in data:
    if item["cc"] == 0 or item["volume"] == 0:
        print(f"{item['bahasa']:<15} {item['loc']:>8} {'-':>8} {'-':>12} {'Belum':>10} {'Butuh CC & V':>15}")
    else:
        mi = hitung_mi(item["volume"], item["cc"], item["loc"])
        print(f"{item['bahasa']:<15} {item['loc']:>8} {item['cc']:>8} {item['volume']:>12} {mi:>10.2f} {kategori(mi):>15}")
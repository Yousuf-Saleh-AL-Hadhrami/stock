@php
    $onlineSince = now()->subSeconds(30);
    $total   = $reports->count();
    $online  = $reports->where('updated_at', '>', $onlineSince)->count();
    $lowDisk = $reports->whereNotNull('free_disk_gb')->where('free_disk_gb', '<', 20)->count();
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>حالة الأجهزة</title>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bg: #eef2f4; --surface: #fff; --text: #14242f; --muted: #5a6b76; --line: #d8e0e5;
            --ok: #0f7a55; --bad: #b3261e; --bad-bg: #fdecea; --focus: #1668a8;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --bg: #0f1a21; --surface: #172630; --text: #e6eef2; --muted: #9bb0bc; --line: #2a3d49;
                --ok: #4fd1a1; --bad: #ff8a80; --bad-bg: #3d2426; --focus: #6cbcf5;
            }
        }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: "IBM Plex Sans Arabic", Tahoma, sans-serif; background: var(--bg); color: var(--text); padding: 24px 16px; }
        main { max-width: 1200px; margin: auto; }
        h1 { font-size: 1.6rem; }
        .muted { color: var(--muted); font-size: .85rem; }
        .summary { display: flex; flex-wrap: wrap; gap: 32px; margin: 20px 0; padding: 16px 20px; background: var(--surface); border-radius: 10px; }
        .summary strong { display: block; font-size: 1.8rem; line-height: 1.3; }
        .is-ok { color: var(--ok); }
        .is-bad { color: var(--bad); }
        input { font: inherit; width: 100%; max-width: 340px; padding: 9px 12px; margin-bottom: 12px; border: 1px solid var(--line); border-radius: 6px; background: var(--surface); color: var(--text); }
        :focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; }
        .table-wrap { overflow-x: auto; background: var(--surface); border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; white-space: nowrap; }
        th, td { padding: 12px 16px; text-align: start; border-bottom: 1px solid var(--line); }
        th { font-size: .85rem; font-weight: 500; color: var(--muted); }
        tbody tr:last-child td { border-bottom: 0; }
        tbody td:first-child { border-inline-start: 4px solid var(--ok); }
        tbody tr.offline td:first-child { border-inline-start-color: var(--bad); }
        .num { font-variant-numeric: tabular-nums; }
        .warn { display: inline-block; padding: 2px 8px; border-radius: 4px; background: var(--bad-bg); color: var(--bad); font-weight: 700; }
        .empty { text-align: center; padding: 40px; color: var(--muted); white-space: normal; }
    </style>
</head>
<body>
<main>
    <h1>حالة الأجهزة</h1>
    <p class="muted" id="sync">تتحدث الصفحة تلقائياً كل 5 ثوانٍ</p>

    <div id="summary">
        <div class="summary">
            <div><strong>{{ $total }}</strong>كل الأجهزة</div>
            <div class="is-ok"><strong>{{ $online }}</strong>متصل</div>
            <div class="{{ $total - $online ? 'is-bad' : '' }}"><strong>{{ $total - $online }}</strong>غير متصل</div>
            <div class="{{ $lowDisk ? 'is-bad' : '' }}"><strong>{{ $lowDisk }}</strong>مساحة منخفضة</div>
        </div>
    </div>

    <input type="search" id="search" placeholder="ابحث باسم الموظف أو الجهاز أو IP" aria-label="بحث">

    <div id="list">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>الجهاز</th><th>الحالة</th><th>المستخدم</th><th>عنوان IP</th>
                        <th>النظام</th><th>الرام المتاح</th><th>المساحة الفارغة</th><th>آخر تقرير</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        @php
                            $isOnline = $report->updated_at->gt($onlineSince);
                            $fullName = $report->full_name ?? null;
                        @endphp
                        <tr class="{{ $isOnline ? '' : 'offline' }}">
                            <td>
                                <strong><bdi>{{ $report->hostname }}</bdi></strong>
                                <div class="muted"><bdi>{{ $report->serial_number ?? 'بدون رقم تسلسلي' }}</bdi></div>
                            </td>
                            <td class="{{ $isOnline ? 'is-ok' : 'is-bad' }}">{{ $isOnline ? '● متصل' : '○ غير متصل' }}</td>
                            <td>
                                <bdi>{{ $fullName ?: ($report->username ?? '-') }}</bdi>
                                @if ($fullName)
                                    <div class="muted"><bdi>{{ $report->username }}</bdi></div>
                                @endif
                            </td>
                            <td class="num"><bdi>{{ $report->ip_address ?? '-' }}</bdi></td>
                            <td><bdi>{{ $report->os ?? '-' }}</bdi></td>
                            <td class="num">
                                @if (is_null($report->free_ram_mb)) -
                                @else <bdi @class(['warn' => $report->free_ram_mb < 1000])>{{ number_format($report->free_ram_mb / 1024, 1) }} GB</bdi>
                                @endif
                            </td>
                            <td class="num">
                                @if (is_null($report->free_disk_gb)) -
                                @else <bdi @class(['warn' => $report->free_disk_gb < 20])>{{ $report->free_disk_gb }} GB</bdi>
                                @endif
                            </td>
                            <td class="muted">{{ $report->updated_at->locale('ar')->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty">لا توجد تقارير بعد. شغّل السكربت على أحد الأجهزة ليظهر هنا.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    const search = document.getElementById('search');
    const sync = document.getElementById('sync');

    function filter() {
        const term = search.value.trim().toLowerCase();
        document.querySelectorAll('#list tbody tr').forEach(row => {
            row.hidden = !row.textContent.toLowerCase().includes(term);
        });
    }
    search.addEventListener('input', filter);

    async function refresh() {
        try {
            const res = await fetch(location.href, { cache: 'no-store' });
            if (!res.ok) throw new Error(res.status);
            const page = new DOMParser().parseFromString(await res.text(), 'text/html');
            ['summary', 'list'].forEach(id => {
                document.getElementById(id).innerHTML = page.getElementById(id).innerHTML;
            });
            filter();
            sync.textContent = 'تتحدث الصفحة تلقائياً كل 5 ثوانٍ';
        } catch {
            sync.textContent = 'تعذر التحديث، البيانات المعروضة قديمة. تأكد أن المنصة تعمل.';
        }
        setTimeout(refresh, 5000);
    }
    setTimeout(refresh, 5000);
</script>
</body>
</html>
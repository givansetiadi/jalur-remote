# Cetak ebook HTML menjadi PDF lewat Microsoft Edge (headless), setelah mengecek halaman yang luber.
# Pemakaian:  powershell -File ebooks\build.ps1 ebooks\peta-profesi-remote\peta-profesi-remote.html "Peta-Profesi-Remote-Jalur-Remote.pdf"
param(
    [Parameter(Mandatory = $true)][string]$Html,
    [Parameter(Mandatory = $true)][string]$PdfName
)

$edge = "${env:ProgramFiles(x86)}\Microsoft\Edge\Application\msedge.exe"
if (-not (Test-Path $edge)) { $edge = "$env:ProgramFiles\Microsoft\Edge\Application\msedge.exe" }

$htmlPath = (Resolve-Path $Html).Path
$url = "file:///" + ($htmlPath -replace '\\', '/')
$out = Join-Path (Split-Path $htmlPath) $PdfName

# 1. Cek halaman luber
$dom = & $edge --headless=new --disable-gpu --virtual-time-budget=10000 --dump-dom $url 2>$null | Out-String
$overflow = ([regex]::Match($dom, 'data-overflow="([^"]*)"')).Groups[1].Value
$pages = ([regex]::Match($dom, 'data-pages="([^"]*)"')).Groups[1].Value
Write-Output "Halaman: $pages | luber: $overflow"
if ($overflow -and $overflow -ne 'none') {
    Write-Output "Perbaiki halaman yang luber dulu. PDF tidak dicetak."
    exit 1
}

# 2. Cetak PDF
& $edge --headless=new --disable-gpu --no-pdf-header-footer --virtual-time-budget=10000 --print-to-pdf="$out" $url 2>$null | Out-Null
Start-Sleep -Seconds 2
$raw = [IO.File]::ReadAllText($out)
$pdfPages = ([regex]::Matches($raw, '/Type\s*/Page[^s]')).Count
$links = ([regex]::Matches($raw, '/URI\s*\(')).Count
Write-Output ("PDF: {0} | {1} halaman | {2} tautan | {3:N0} KB" -f $PdfName, $pdfPages, $links, ((Get-Item $out).Length / 1KB))

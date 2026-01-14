$out = @()
Get-ChildItem -Path . -Recurse -Include *.php,*.html -File | ForEach-Object {
    $f = $_.FullName
    $text = Get-Content -Raw -Path $f -ErrorAction SilentlyContinue
    if ($null -eq $text) { return }
    $matches = [regex]::Matches($text,'<style[^>]*>(.*?)</style>','Singleline')
    if ($matches.Count -gt 0) {
        foreach ($m in $matches) {
            $css = $m.Groups[1].Value.Trim()
            if ($css -ne '') {
                $header = "`n/* MOVED from: $f */`n"
                Add-Content -Path css/style.css -Value ($header + $css + "`n")
            }
        }
        $new = [regex]::Replace($text,'<style[^>]*>.*?</style>','', 'Singleline')
        Set-Content -Path $f -Value $new
        $out += $f
    }
}
$out | Set-Content moved_files.txt
$out | ConvertTo-Json -Depth 4 | Set-Content moved_files.json
Write-Output "Moved styles from $($out.Count) files."
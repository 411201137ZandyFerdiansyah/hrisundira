Set-Location -Path "c:\xampp\htdocs\APK HRD"
$pattern = 'App\\Models\\([A-Z][a-zA-Z]+)'
$models = @()
Get-ChildItem -Path 'app', 'resources\views', 'routes' -Recurse -Filter '*.php' | ForEach-Object {
    $content = Get-Content -Path $_.FullName -Raw
    $matches = [regex]::Matches($content, $pattern)
    foreach ($m in $matches) {
        $models += $m.Groups[1].Value
    }
}
$models = $models | Sort-Object -Unique
$missing = @()
foreach ($model in $models) {
    $file = "app\Models\$model.php"
    if (-not (Test-Path -Path $file)) {
        $missing += $model
    }
}
if ($missing.Count -gt 0) {
    Write-Output 'MISSING MODELS:'
    $missing | ForEach-Object { Write-Output "  - $_" }
} else {
    Write-Output 'ALL REFERENCED MODELS EXIST'
}
Write-Output ""
Write-Output "Models checked: $($models.Count)"

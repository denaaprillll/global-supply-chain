$content = Get-Content "resources/views/admin/dashboard/index.blade.php"
$lineNumber = 0
foreach ($line in $content) {
    $lineNumber++
    if ($line -match '\$\w+->' -and $line -notmatch '//.*\$\w+->' -and $line -notmatch '/\*.*\$\w+->.*\*/') {
        Write-Host "Line $lineNumber : $line"
    }
}
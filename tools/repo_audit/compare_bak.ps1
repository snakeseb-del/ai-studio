$root = 'C:\Users\snake\ZCodeProject\projet_3'
$results = @()
Get-ChildItem -Path $root -Recurse -Filter '*.bak.audit' -File | ForEach-Object {
    $bak = $_.FullName
    $orig = $bak.Substring(0, $bak.Length - 9)
    $origExists = Test-Path $orig
    $bakHash = (Get-FileHash -Algorithm SHA1 -Path $bak).Hash
    $bakSize = $_.Length
    $origHash = ''
    $origSize = 0
    if ($origExists) {
        $origHash = (Get-FileHash -Algorithm SHA1 -Path $orig).Hash
        $origSize = (Get-Item -LiteralPath $orig).Length
    }
    $obj = [PSCustomObject]@{
        backup = $bak
        original = $orig
        orig_exists = $origExists
        bak_sha1 = $bakHash
        orig_sha1 = $origHash
        bak_size = $bakSize
        orig_size = $origSize
    }
    $results += $obj
}
$results | ConvertTo-Json -Depth 5

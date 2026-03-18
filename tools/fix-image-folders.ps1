Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

Set-Location 'c:\xampp\htdocs\food-order2'

New-Item -ItemType Directory -Force -Path 'images\food', 'images\category' | Out-Null

$exts = @('.jpg', '.jpeg', '.png', '.gif', '.webp')
$imgs = Get-ChildItem -Path 'images' -File | Where-Object { $exts -contains $_.Extension.ToLowerInvariant() }

foreach ($f in $imgs) {
  Copy-Item -LiteralPath $f.FullName -Destination 'images\food' -Force
  Copy-Item -LiteralPath $f.FullName -Destination 'images\category' -Force
}

Write-Output ("Copied {0} images into images\food and images\category." -f $imgs.Count)

$fonts = @{
    "Roboto-Regular.ttf" = "https://github.com/google/fonts/raw/main/apache/roboto/Roboto-Regular.ttf"
    "Roboto-Bold.ttf" = "https://github.com/google/fonts/raw/main/apache/roboto/Roboto-Bold.ttf"
    "Roboto-Light.ttf" = "https://github.com/google/fonts/raw/main/apache/roboto/Roboto-Light.ttf"
}

$fontsDir = "assets/fonts"

foreach ($font in $fonts.GetEnumerator()) {
    $outputFile = Join-Path $fontsDir $font.Key
    Write-Host "Downloading $($font.Key)..."
    Invoke-WebRequest -Uri $font.Value -OutFile $outputFile
}

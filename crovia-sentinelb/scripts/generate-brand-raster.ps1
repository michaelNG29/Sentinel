Add-Type -AssemblyName System.Drawing

$brandDir = Join-Path $PSScriptRoot '..\public\images\brand'
$publicDir = Join-Path $PSScriptRoot '..\public'
New-Item -ItemType Directory -Force -Path $brandDir | Out-Null

function New-Brush($hex) {
    return [System.Drawing.SolidBrush]::new([System.Drawing.ColorTranslator]::FromHtml($hex))
}

function New-Pen($hex, $width) {
    $pen = [System.Drawing.Pen]::new([System.Drawing.ColorTranslator]::FromHtml($hex), $width)
    $pen.StartCap = [System.Drawing.Drawing2D.LineCap]::Round
    $pen.EndCap = [System.Drawing.Drawing2D.LineCap]::Round
    $pen.LineJoin = [System.Drawing.Drawing2D.LineJoin]::Round
    return $pen
}

function Add-Polygon($graphics, $points, $brush) {
    $graphics.FillPolygon($brush, [System.Drawing.PointF[]]$points)
}

function Draw-Mark($graphics, $x, $y, $size) {
    $scale = $size / 256.0
    $orange = New-Brush '#F97316'
    $navy = New-Brush '#0B2554'
    $white = New-Brush '#FFFFFF'

    $rect = [System.Drawing.RectangleF]::new($x, $y, $size, $size)
    $path = [System.Drawing.Drawing2D.GraphicsPath]::new()
    $radius = 56 * $scale
    $diameter = $radius * 2
    $path.AddArc($rect.X, $rect.Y, $diameter, $diameter, 180, 90)
    $path.AddArc($rect.Right - $diameter, $rect.Y, $diameter, $diameter, 270, 90)
    $path.AddArc($rect.Right - $diameter, $rect.Bottom - $diameter, $diameter, $diameter, 0, 90)
    $path.AddArc($rect.X, $rect.Bottom - $diameter, $diameter, $diameter, 90, 90)
    $path.CloseFigure()
    $graphics.FillPath((New-Brush '#061A3A'), $path)

    Add-Polygon $graphics @(
        [System.Drawing.PointF]::new($x + 128*$scale, $y + 28*$scale),
        [System.Drawing.PointF]::new($x + 202*$scale, $y + 56*$scale),
        [System.Drawing.PointF]::new($x + 202*$scale, $y + 112*$scale),
        [System.Drawing.PointF]::new($x + 174*$scale, $y + 200*$scale),
        [System.Drawing.PointF]::new($x + 128*$scale, $y + 226*$scale),
        [System.Drawing.PointF]::new($x + 82*$scale, $y + 200*$scale),
        [System.Drawing.PointF]::new($x + 54*$scale, $y + 112*$scale),
        [System.Drawing.PointF]::new($x + 54*$scale, $y + 56*$scale)
    ) $orange

    Add-Polygon $graphics @(
        [System.Drawing.PointF]::new($x + 128*$scale, $y + 49*$scale),
        [System.Drawing.PointF]::new($x + 183*$scale, $y + 70*$scale),
        [System.Drawing.PointF]::new($x + 183*$scale, $y + 113*$scale),
        [System.Drawing.PointF]::new($x + 163*$scale, $y + 180*$scale),
        [System.Drawing.PointF]::new($x + 128*$scale, $y + 201*$scale),
        [System.Drawing.PointF]::new($x + 93*$scale, $y + 180*$scale),
        [System.Drawing.PointF]::new($x + 73*$scale, $y + 113*$scale),
        [System.Drawing.PointF]::new($x + 73*$scale, $y + 70*$scale)
    ) $navy

    Add-Polygon $graphics @(
        [System.Drawing.PointF]::new($x + 136*$scale, $y + 77*$scale),
        [System.Drawing.PointF]::new($x + 95*$scale, $y + 128*$scale),
        [System.Drawing.PointF]::new($x + 123*$scale, $y + 128*$scale),
        [System.Drawing.PointF]::new($x + 111*$scale, $y + 178*$scale),
        [System.Drawing.PointF]::new($x + 163*$scale, $y + 112*$scale),
        [System.Drawing.PointF]::new($x + 133*$scale, $y + 112*$scale)
    ) $white

    Add-Polygon $graphics @(
        [System.Drawing.PointF]::new($x + 147*$scale, $y + 74*$scale),
        [System.Drawing.PointF]::new($x + 113*$scale, $y + 117*$scale),
        [System.Drawing.PointF]::new($x + 139*$scale, $y + 117*$scale),
        [System.Drawing.PointF]::new($x + 132*$scale, $y + 148*$scale),
        [System.Drawing.PointF]::new($x + 164*$scale, $y + 107*$scale),
        [System.Drawing.PointF]::new($x + 143*$scale, $y + 107*$scale)
    ) $orange
}

function Save-MarkPng($size, $fileName) {
    $bitmap = [System.Drawing.Bitmap]::new($size, $size)
    $graphics = [System.Drawing.Graphics]::FromImage($bitmap)
    $graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $graphics.Clear([System.Drawing.Color]::Transparent)
    Draw-Mark $graphics 0 0 $size
    $bitmap.Save((Join-Path $brandDir $fileName), [System.Drawing.Imaging.ImageFormat]::Png)
    $graphics.Dispose()
    $bitmap.Dispose()
}

function Save-HorizontalPng($width, $height, $fileName) {
    $bitmap = [System.Drawing.Bitmap]::new($width, $height)
    $graphics = [System.Drawing.Graphics]::FromImage($bitmap)
    $graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $graphics.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit
    $graphics.Clear([System.Drawing.Color]::Transparent)

    $markSize = [Math]::Round($height * 0.72)
    $markX = [Math]::Round($height * 0.12)
    $markY = [Math]::Round(($height - $markSize) / 2)
    Draw-Mark $graphics $markX $markY $markSize

    $fontLarge = [System.Drawing.Font]::new('Arial', [Math]::Round($height * 0.23), [System.Drawing.FontStyle]::Bold)
    $fontSmall = [System.Drawing.Font]::new('Arial', [Math]::Round($height * 0.125), [System.Drawing.FontStyle]::Bold)
    $textX = $markX + $markSize + [Math]::Round($height * 0.12)
    $graphics.DrawString('CROVIA', $fontLarge, (New-Brush '#061A3A'), $textX, [Math]::Round($height * 0.23))
    $graphics.DrawString('SENTINEL', $fontSmall, (New-Brush '#F97316'), $textX + 4, [Math]::Round($height * 0.57))
    $graphics.DrawLine((New-Pen '#0B2554' ([Math]::Max(5, [Math]::Round($height * 0.035)))), $textX + 5, [Math]::Round($height * 0.78), $width - [Math]::Round($height * 0.42), [Math]::Round($height * 0.78))
    $graphics.DrawLine((New-Pen '#F97316' ([Math]::Max(5, [Math]::Round($height * 0.035)))), $width - [Math]::Round($height * 0.33), [Math]::Round($height * 0.78), $width - [Math]::Round($height * 0.14), [Math]::Round($height * 0.78))

    $bitmap.Save((Join-Path $brandDir $fileName), [System.Drawing.Imaging.ImageFormat]::Png)
    $fontLarge.Dispose()
    $fontSmall.Dispose()
    $graphics.Dispose()
    $bitmap.Dispose()
}

Save-MarkPng 64 'crovia-mark-64.png'
Save-MarkPng 32 'favicon-32.png'
Save-MarkPng 180 'apple-touch-icon.png'
Save-MarkPng 192 'crovia-mark-192.png'
Save-MarkPng 512 'crovia-mark-512.png'
Save-HorizontalPng 1200 360 'crovia-logo-horizontal.png'

$pngPath = Join-Path $brandDir 'favicon-32.png'
$icoPath = Join-Path $publicDir 'favicon.ico'
$pngBytes = [System.IO.File]::ReadAllBytes($pngPath)
$stream = [System.IO.File]::Open($icoPath, [System.IO.FileMode]::Create)
$writer = [System.IO.BinaryWriter]::new($stream)
$writer.Write([UInt16]0)
$writer.Write([UInt16]1)
$writer.Write([UInt16]1)
$writer.Write([byte]32)
$writer.Write([byte]32)
$writer.Write([byte]0)
$writer.Write([byte]0)
$writer.Write([UInt16]1)
$writer.Write([UInt16]32)
$writer.Write([UInt32]$pngBytes.Length)
$writer.Write([UInt32]22)
$writer.Write($pngBytes)
$writer.Dispose()
$stream.Dispose()

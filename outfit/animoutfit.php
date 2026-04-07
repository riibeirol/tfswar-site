<?php
/**
 * Outfit image placeholder for Tibia Survival.
 * Returns an SVG character silhouette — no GD/sprites required.
 */
header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=86400');

$id      = (int)($_GET['id']      ?? 128);
$head    = (int)($_GET['head']    ?? 78);
$body    = (int)($_GET['body']    ?? 113);
$legs    = (int)($_GET['legs']    ?? 57);
$feet    = (int)($_GET['feet']    ?? 115);
$addons  = (int)($_GET['addons']  ?? 0);

// Convert 0-255 Tibia color index to rough HSL hue
function tibiaColorToHex(int $idx): string {
    if ($idx === 0) return '#555';
    $hue = ($idx % 19) * (360 / 19);
    $sat = 60 + ($idx % 3) * 10;
    $lig = 30 + (intdiv($idx, 19) % 3) * 12;
    return "hsl($hue, $sat%, $lig%)";
}

$cHead  = tibiaColorToHex($head);
$cBody  = tibiaColorToHex($body);
$cLegs  = tibiaColorToHex($legs);
$cFeet  = tibiaColorToHex($feet);

echo <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">
  <!-- head -->
  <circle cx="32" cy="12" r="9" fill="{$cHead}" stroke="#000" stroke-width="1"/>
  <!-- body -->
  <rect x="22" y="21" width="20" height="18" rx="3" fill="{$cBody}" stroke="#000" stroke-width="1"/>
  <!-- left arm -->
  <rect x="13" y="22" width="7" height="14" rx="3" fill="{$cBody}" stroke="#000" stroke-width="1"/>
  <!-- right arm -->
  <rect x="44" y="22" width="7" height="14" rx="3" fill="{$cBody}" stroke="#000" stroke-width="1"/>
  <!-- legs -->
  <rect x="22" y="38" width="8"  height="14" rx="3" fill="{$cLegs}" stroke="#000" stroke-width="1"/>
  <rect x="34" y="38" width="8"  height="14" rx="3" fill="{$cLegs}" stroke="#000" stroke-width="1"/>
  <!-- feet -->
  <rect x="20" y="50" width="10" height="6"  rx="2" fill="{$cFeet}" stroke="#000" stroke-width="1"/>
  <rect x="34" y="50" width="10" height="6"  rx="2" fill="{$cFeet}" stroke="#000" stroke-width="1"/>
  <!-- eyes -->
  <circle cx="28" cy="11" r="2" fill="#000"/>
  <circle cx="36" cy="11" r="2" fill="#000"/>
</svg>
SVG;

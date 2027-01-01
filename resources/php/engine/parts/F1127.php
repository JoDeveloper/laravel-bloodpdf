<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1127 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
$l14 = 0.0;
$l13 = (namespace\__loadI328U($l1 + 16));
if ((((namespace\__loadI328U($l0 + 16)) === 0))) { goto B5; }
$l11 = (namespace\f253($l0, $l7));
if (((($l13 & 255) === 0))) { goto B11; }
$l10 = (namespace\f253($l1, $l7));
$l14 = (($l7 - $l11) - $l10) - $l8;
if (((($l2 & 1) === 0))) { goto B17; }
if (((($l3 & 1) === 0))) { goto B20; }
$s0 = ($l6 + $l11) + ($l14 * (0.5));
return $s0;
B20:
$s0 = ((($l6 + $l7) - $l10) - $l5) - $l8;
return $s0;
B17:
if (($l3 & 1)) { goto B4; }
$t9 = (($l12 & 255) + 4294967292) & 0xFFFFFFFF;
if ($t9 === 0) { goto B33; } elseif ($t9 === 1) { goto B31; } elseif ($t9 === 2) { goto B33; } elseif ($t9 === 3) { goto B32; } else { goto B31; }
B33:
$s0 = ((($l6 + $l7) - $l10) - $l5) - $l8;
return $s0;
B32:
$s0 = ($l4 + ($l6 + $l11)) + ((($l14 - $l4) - $l5) * (0.5));
return $s0;
B31:
$s0 = $l4 + ($l6 + $l11);
return $s0;
B11:
$s0 = $l4 + ($l6 + $l11);
return $s0;
B5:
if (((($l13 & 255) === 0))) { goto B49; }
$t11 = namespace\f253($l1, $l7);
$s0 = ((($l6 + $l7) - $t11) - $l5) - $l8;
return $s0;
B49:
$s0 = $l4 + (($l9 & 1) ? ($l10 - (($l5 + ($l4 + $l8)) * $l11)) : $l6);
return $s0;
B4:
return $l4 + ($l6 + $l11);
}
}

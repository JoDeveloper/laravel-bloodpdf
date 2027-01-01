<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1122 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
$l15 = 0.0;
$l14 = (namespace\__loadI328U($l1 + 16));
if ((((namespace\__loadI328U($l0 + 16)) === 0))) { goto B8; }
$l12 = (namespace\f253($l0, $l7));
if (((($l14 & 255) === 0))) { goto B14; }
$l11 = (namespace\f253($l1, $l7));
$l15 = (($l7 - $l12) - $l11) - $l8;
if (((($l2 & 1) === 0))) { goto B20; }
if (((($l3 & 1) === 0))) { goto B23; }
if (((((int)(($l15 >= (0.0)))) === 0))) { goto B26; }
$s0 = ($l6 + $l12) + ($l15 * (0.5));
return $s0;
B26:
$s0 = ($l9 & 1) ? ((($l6 + $l7) - $l11) - $l8) : ($l6 + $l12);
return $s0;
B23:
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
B20:
if (($l3 & 1)) { goto B4; }
$t10 = (($l13 & 255) + 4294967294) & 0xFFFFFFFF;
if ($t10 === 0) { goto B41; } elseif ($t10 === 1) { goto B42; } elseif ($t10 === 2) { goto B44; } elseif ($t10 === 3) { goto B43; } elseif ($t10 === 4) { goto B45; } else { goto B40; }
B45:
$s0 = ($l4 + ($l6 + $l12)) + ((($l15 - $l4) - $l5) * (0.5));
return $s0;
B44:
$s0 = $l4 + ($l6 + $l12);
return $s0;
B43:
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
B42:
if (((($l9 & 1) === 0))) { goto B5; }
$s0 = $l4 + ($l6 + $l12);
return $s0;
B41:
if (((($l9 & 1) === 0))) { goto B6; }
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
B40:
if (((($l9 & 1) === 0))) { goto B7; }
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
B14:
$s0 = $l4 + ($l6 + $l12);
return $s0;
B8:
if (((($l14 & 255) === 0))) { goto B76; }
$t15 = namespace\f253($l1, $l7);
$s0 = ((($l6 + $l7) - $t15) - $l5) - $l8;
return $s0;
B76:
$s0 = $l4 + (($l10 & 1) ? ($l11 - (($l5 + ($l4 + $l8)) * $l12)) : $l6);
return $s0;
B7:
$s0 = $l4 + ($l6 + $l12);
return $s0;
B6:
$s0 = $l4 + ($l6 + $l12);
return $s0;
B5:
$s0 = ((($l6 + $l7) - $l11) - $l5) - $l8;
return $s0;
B4:
return $l4 + ($l6 + $l12);
}
}

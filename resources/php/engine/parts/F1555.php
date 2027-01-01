<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1555 {
public static function run($l0) {
$l1 = 0.0;
$l2 = 0.0;
$l1 = 0.0;
if ((((namespace\__loadI328U($l0 + 11)) !== 255))) { goto B4; }
$t3 = ((namespace\__loadI328U($l0 + 12)) + 4294967294) & 0xFFFFFFFF;
if ($t3 === 0) { goto B9; } elseif ($t3 === 1) { goto B4; } elseif ($t3 === 2) { goto B4; } elseif ($t3 === 3) { goto B8; } else { goto B4; }
B9:
$s0 = (F1561::run((namespace\__loadF64($l0)))) * (0.5);
return $s0;
B8:
$l2 = (namespace\__loadF64($l0));
if (((((int)(($l2 >= (1.5)))) === 0))) { goto B4; }
$l1 = 1.0;
$l2 = \floor((namespace\__fdiv(((\floor((($l2 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
if ((($l2 < (1.0)))) { goto B24; }
$l1 = $l2;
if ((($l2 != (1.0)))) { goto B24; }
$l1 = 1.0;
B24:
$l1 = ($l1 * (0.75)) * (0.5);
B4:
return $l1;
}
}

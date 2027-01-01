<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F111 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l9 = 0.0;
$l9 = 0.0;
$t0 = $l0 & 255;
if ($t0 === 0) { goto B3; } elseif ($t0 === 1) { goto B3; } elseif ($t0 === 2) { goto B5; } elseif ($t0 === 3) { goto B6; } elseif ($t0 === 4) { goto B3; } elseif ($t0 === 5) { goto B4; } elseif ($t0 === 6) { goto B7; } elseif ($t0 === 7) { goto B8; } else { goto B3; }
B8:
$l9 = ((\floor((((namespace\__fdiv(($l5 * (1.3333333333333333)), (3.0))) + (1.0)) * (64.0)))) * (-0.015625)) * (0.75);
goto B3;
B7:
$l9 = ((\floor((((($l5 * (1.3333333333333333)) * (0.2)) + (1.0)) * (64.0)))) * (0.015625)) * (0.75);
goto B3;
B6:
$l9 = (($l2 - $l3) - $l8) * (0.5);
goto B3;
B5:
$l9 = $l2 - $l6;
goto B3;
B4:
$l9 = $l7 - $l3;
B3:
if ((((namespace\__loadI328U($l1 + 16)) === 0))) { goto B26; }
$t3 = namespace\f252($l1, $l4);
$l9 = $l9 - $t3;
B26:
return $l9;
}
}

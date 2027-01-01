<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F572 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l3 = $l2 - $l3;
if (((($l0 & 1) === 0))) { goto B4; }
if (((($l1 & 1) === 0))) { goto B7; }
$l2 = 0.0;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B11; }
$l2 = $l3;
if ((($l3 != (0.0)))) { goto B11; }
$l2 = 0.0;
B11:
$l2 = $l2 * (0.5);
namespace\__storeF64($l4 + 24, $l2);
$l0 = 8;
goto B3;
B7:
$l2 = 0.0;
$l0 = 24;
$t4 = namespace\__loadF64($l4 + 8);
$l3 = $l3 - $t4;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B3; }
$l2 = 0.0;
if ((($l3 == (0.0)))) { goto B3; }
$l2 = $l3;
goto B3;
B4:
if (((($l1 & 1) === 0))) { goto B2; }
$l2 = 0.0;
$l0 = 8;
$t8 = namespace\__loadF64($l4 + 24);
$l3 = $l3 - $t8;
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B3; }
$l2 = 0.0;
if ((($l3 == (0.0)))) { goto B3; }
$l2 = $l3;
B3:
namespace\__storeF64((($l4 + $l0) & 0xFFFFFFFF), $l2);
B2:
}
}

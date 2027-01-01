<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1485 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
$l9 = 0;
$l7 = 0;
$l8 = (namespace\__loadF64($l1 + 2928));
if (((((int)(($l8 <= (0.001)))) === 0))) { goto B5; }
$l9 = 0;
goto B4;
B5:
if ((((namespace\__loadI328U($l1 + 3037)) === 0))) { goto B14; }
$l9 = 0;
$l2 = ((($l2 + $l4) + $l3) + $l6) + $l5;
if (((((int)(($l2 <= (0.0)))) === 0))) { goto B13; }
goto B4;
B14:
$l9 = 0;
if ((($l2 <= (0.0)))) { goto B4; }
B13:
$l9 = \unpack('q', \pack('e', (namespace\__fdiv($l2, $l8))))[1];
$l7 = 1;
B4:
namespace\__storeI64($l0 + 8, $l9);
namespace\__storeI64($l0, $l7);
}
}

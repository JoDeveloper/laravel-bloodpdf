<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F211 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = \abs($l0);
if (((((int)(($l2 < (0.7853981633974482)))) === 0))) { goto B6; }
$l3 = (F2867::run($l2, 0.0));
goto B5;
B6:
if (((((int)(($l2 < (67108864.0)))) === 0))) { goto B16; }
F2875::run(($l1 + 24) & 0xFFFFFFFF, $l0);
if ((((namespace\__loadI328U($l1 + 40)) !== 1))) { goto B15; }
$t5 = namespace\__loadI64($l1 + 32);
$t6 = namespace\__loadF64($l1 + 48);
$t7 = namespace\__loadF64($l1 + 56);
$l3 = (F2866::run($t5, $t6, $t7));
goto B5;
B16:
$l3 = NAN;
if (((((\unpack('q', \pack('e', $l0))[1]) & 9223372036854775807) <= 9218868437227405311))) { goto B14; }
goto B5;
B15:
$t10 = namespace\__loadF64($l1 + 24);
$l3 = (F2864::run($l0, $t10));
goto B5;
B14:
F2876::run($l1, $l2);
$t12 = namespace\__loadI64($l1);
$t13 = namespace\__loadF64($l1 + 8);
$t14 = namespace\__loadF64($l1 + 16);
$l3 = (F2866::run($t12, $t13, $t14));
B5:
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}

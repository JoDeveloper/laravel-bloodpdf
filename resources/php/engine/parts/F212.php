<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F212 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = \abs($l0);
if (((((int)(($l2 < (0.7853981633974482)))) === 0))) { goto B6; }
if ((($l0 != (0.0)))) { goto B10; }
$l3 = $l0;
goto B5;
B10:
$l3 = (F2868::run($l0, 0.0));
goto B5;
B6:
if (((((int)(($l2 < (67108864.0)))) === 0))) { goto B20; }
F2875::run(($l1 + 24) & 0xFFFFFFFF, $l0);
if ((((namespace\__loadI328U($l1 + 40)) !== 1))) { goto B24; }
$t6 = namespace\__loadI64($l1 + 32);
$t7 = namespace\__loadF64($l1 + 48);
$t8 = namespace\__loadF64($l1 + 56);
$l3 = (F2888::run($t6, $t7, $t8));
goto B5;
B24:
$t10 = namespace\__loadF64($l1 + 24);
$l3 = (F2889::run($l0, $t10));
goto B5;
B20:
$l3 = NAN;
if (((((\unpack('q', \pack('e', $l0))[1]) & 9223372036854775807) > 9218868437227405311))) { goto B5; }
F2876::run($l1, $l2);
$t13 = namespace\__loadI64($l1);
$t14 = namespace\__loadF64($l1 + 8);
$t15 = namespace\__loadF64($l1 + 16);
$l3 = (F2888::run($t13, $t14, $t15));
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
B5:
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}

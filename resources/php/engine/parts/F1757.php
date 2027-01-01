<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1757 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = \abs($l0);
if (((((int)(($l2 < (67108864.0)))) === 0))) { goto B6; }
if (((((int)(($l2 < (0.7853981633974482)))) === 0))) { goto B10; }
if (((((int)(($l2 < (7.450580596923828E-9)))) === 0))) { goto B13; }
$l3 = $l0;
goto B5;
B13:
$l3 = (F2776::run($l0, 0.0, 0));
goto B5;
B10:
$l3 = $l0 * (0.6366197723675814);
$l3 = namespace\__ftrunc(($l3 + ((($l3 < (0.0))) ? (-0.5) : (0.5))));
F2749::run(($l1 + 8) & 0xFFFFFFFF, $l0, $l3);
$t4 = namespace\__loadF64($l1 + 8);
$t5 = namespace\__loadF64($l1 + 16);
$l3 = (F2776::run($t4, $t5, ((\unpack('q', \pack('e', ($l3 + (6755399441055744.0))))[1]) & 0xFFFFFFFF)));
goto B5;
B6:
$l3 = NAN;
if ((namespace\__ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63))))) { goto B5; }
F2760::run(($l1 + 24) & 0xFFFFFFFF, $l2);
$t8 = namespace\__loadF64($l1 + 32);
$t9 = namespace\__loadF64($l1 + 40);
$t10 = namespace\__loadI32($l1 + 24);
$l3 = (F2776::run($t8, $t9, $t10));
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
B5:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}
}

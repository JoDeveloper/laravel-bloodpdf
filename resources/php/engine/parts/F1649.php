<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1649 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0.0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$l2 = \abs($l0);
$t0 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t0) { break 1; }
do {
$t1 = (((int)(($l2 < (0.7853981633974482)))) === 0);
if ($t1) { break 1; }
do {
$t2 = (((int)(($l2 < (7.450580596923828E-9)))) === 0);
if ($t2) { break 1; }
$l3 = $l0;
break 4;
} while (false);
$t3 = F2220::run($l0, 0.0, 0);
$l3 = $t3;
break 3;
} while (false);
$l3 = $l0 * (0.6366197723675814);
$l3 = __ftrunc(($l3 + ((($l3 < (0.0))) ? (-0.5) : (0.5))));
F2202::run(($l1 + 8) & 0xFFFFFFFF, $l0, $l3);
$t4 = __loadF64($l1 + 8);
$t5 = __loadF64($l1 + 16);
$t6 = F2220::run($t4, $t5, ((\unpack('q', \pack('e', ($l3 + (6755399441055744.0))))[1]) & 0xFFFFFFFF));
$l3 = $t6;
break 2;
} while (false);
$l3 = NAN;
$t7 = __ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t7) { break 1; }
F2208::run(($l1 + 24) & 0xFFFFFFFF, $l2);
$t8 = __loadF64($l1 + 32);
$t9 = __loadF64($l1 + 40);
$t10 = __loadI32($l1 + 24);
$t11 = F2220::run($t8, $t9, $t10);
$l3 = $t11;
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}
}

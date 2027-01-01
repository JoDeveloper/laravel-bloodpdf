<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F220 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0.0;
$l3 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$l2 = \abs($l0);
$t0 = (((int)(($l2 < (0.7853981633974482)))) === 0);
if ($t0) { break 1; }
$t1 = F2749::run($l2, 0.0);
$l3 = $t1;
break 2;
} while (false);
do {
do {
do {
$t2 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t2) { break 1; }
F2757::run(($l1 + 24) & 0xFFFFFFFF, $l0);
$t3 = __loadI328U($l1 + 40);
$t4 = ($t3 !== 1);
if ($t4) { break 2; }
$t5 = __loadI64($l1 + 32);
$t6 = __loadF64($l1 + 48);
$t7 = __loadF64($l1 + 56);
$t8 = F2748::run($t5, $t6, $t7);
$l3 = $t8;
break 4;
} while (false);
$l3 = NAN;
$t9 = !__ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t9) { break 2; }
break 3;
} while (false);
$t10 = __loadF64($l1 + 24);
$t11 = F2746::run($l0, $t10);
$l3 = $t11;
break 2;
} while (false);
F2758::run($l1, $l2);
$t12 = __loadI64($l1);
$t13 = __loadF64($l1 + 8);
$t14 = __loadF64($l1 + 16);
$t15 = F2748::run($t12, $t13, $t14);
$l3 = $t15;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}

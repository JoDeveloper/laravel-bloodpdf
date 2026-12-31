<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F323 {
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
$t1 = F2204::run($l2, 0.0);
$l3 = $t1;
break 2;
} while (false);
do {
do {
do {
$t2 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t2) { break 1; }
F2207::run(($l1 + 32) & 0xFFFFFFFF, $l0);
$t3 = __loadF64($l1 + 32);
$l2 = $t3;
$t4 = __loadI328U($l1 + 40);
$t5 = ($t4 !== 1);
if ($t5) { break 2; }
$t6 = __loadF64($l1 + 48);
$t7 = __loadF64($l1 + 56);
$t8 = F2203::run((\unpack('q', \pack('e', ($l2 + (6755399441055744.0))))[1]) & 3, $t6, $t7);
$l3 = $t8;
break 4;
} while (false);
$l3 = NAN;
$t9 = !__ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t9) { break 2; }
break 3;
} while (false);
$t10 = F2201::run($l0, $l2);
$l3 = $t10;
break 2;
} while (false);
F2208::run(($l1 + 8) & 0xFFFFFFFF, $l2);
$t11 = __loadI64($l1 + 8);
$t12 = __loadF64($l1 + 16);
$t13 = __loadF64($l1 + 24);
$t14 = F2203::run($t11, $t12, $t13);
$l3 = $t14;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}

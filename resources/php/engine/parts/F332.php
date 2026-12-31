<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F332 {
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
do {
$t1 = ($l0 != (0.0));
if ($t1) { break 1; }
$l3 = $l0;
break 3;
} while (false);
$t2 = F2205::run($l0, 0.0);
$l3 = $t2;
break 2;
} while (false);
do {
$t3 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t3) { break 1; }
F2207::run(($l1 + 32) & 0xFFFFFFFF, $l0);
$t4 = __loadF64($l1 + 32);
$l3 = $t4;
do {
$t5 = __loadI328U($l1 + 40);
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$t7 = __loadF64($l1 + 48);
$t8 = __loadF64($l1 + 56);
$t9 = F2216::run((\unpack('q', \pack('e', ($l3 + (6755399441055744.0))))[1]) & 3, $t7, $t8);
$l3 = $t9;
break 3;
} while (false);
$t10 = F2217::run($l0, $l3);
$l3 = $t10;
break 2;
} while (false);
$l3 = NAN;
$t11 = __ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t11) { break 1; }
F2208::run(($l1 + 8) & 0xFFFFFFFF, $l2);
$t12 = __loadI64($l1 + 8);
$t13 = __loadF64($l1 + 16);
$t14 = __loadF64($l1 + 24);
$t15 = F2216::run($t12, $t13, $t14);
$l3 = $t15;
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}

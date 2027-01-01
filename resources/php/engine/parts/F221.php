<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F221 {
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
$t2 = F2750::run($l0, 0.0);
$l3 = $t2;
break 2;
} while (false);
do {
$t3 = (((int)(($l2 < (67108864.0)))) === 0);
if ($t3) { break 1; }
F2757::run(($l1 + 24) & 0xFFFFFFFF, $l0);
do {
$t4 = __loadI328U($l1 + 40);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 32);
$t7 = __loadF64($l1 + 48);
$t8 = __loadF64($l1 + 56);
$t9 = F2770::run($t6, $t7, $t8);
$l3 = $t9;
break 3;
} while (false);
$t10 = __loadF64($l1 + 24);
$t11 = F2771::run($l0, $t10);
$l3 = $t11;
break 2;
} while (false);
$l3 = NAN;
$t12 = __ltu64(-9007199254740993, ((\unpack('q', \pack('e', $l0))[1]) << (1 & 63)));
if ($t12) { break 1; }
F2758::run($l1, $l2);
$t13 = __loadI64($l1);
$t14 = __loadF64($l1 + 8);
$t15 = __loadF64($l1 + 16);
$t16 = F2770::run($t13, $t14, $t15);
$l3 = $t16;
$l3 = (($l0 < (0.0))) ? (-$l3) : $l3;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l3;
}
}

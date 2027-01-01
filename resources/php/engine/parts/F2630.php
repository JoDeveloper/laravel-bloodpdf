<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2630 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
$t0 = __ltu64($l3, $l2);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 16);
$l5 = $t1;
$t2 = __loadI64($l1 + 8);
$t3 = __ltu64(((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t2), $l3);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l4 + 16);
$l6 = $t4;
$t5 = __loadI64($l4 + 8);
$l7 = (($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t5;
$t6 = (((int)(($l7 === 0))) === 0);
if ($t6) { break 1; }
$l3 = 1;
break 4;
} while (false);
$l3 = __sub64($l3, $l2);
$t7 = !__ltu64($l3, $l7);
if ($t7) { break 2; }
$l3 = 0;
$l2 = 0;
break 3;
} while (false);
F49::run(394670053);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI32($l1);
$t9 = __loadI32($l4);
$t10 = F2581::run((((($l5 < -6917529027641081856)) ? $l1 : $t8) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l3, (($l6 < -6917529027641081856)) ? $l4 : $t9, $l7);
$l5 = $t10;
$l1 = (int)(__ltu64($l5, $l3));
$l2 = ($l1) ? (__add64($l5, $l2)) : 0;
$l3 = $l1;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l3);
}
}

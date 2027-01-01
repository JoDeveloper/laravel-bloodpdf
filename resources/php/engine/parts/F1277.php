<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1277 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __ltu64(1, $l2);
if ($t0) { break 1; }
$l5 = 0;
$l6 = 0;
$l7 = 1097335;
$l3 = 0;
do {
$t1 = ($l2 & 0xFFFFFFFF);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } else { break 3; }
} while (false);
$t2 = __loadI328U((($l1 & 0xFFFFFFFF)));
$l7 = $t2;
$l3 = -9151314442816847872;
break 2;
} while (false);
do {
do {
$t3 = __ltu64(23, $l2);
if ($t3) { break 1; }
F2579::run($l4, $l1, $l2);
$t4 = __loadI64($l4 + 8);
$t5 = __loadI64($l4);
$l1 = $t5;
$t6 = __loadI64($l4 + 16);
$l2 = $t6;
$l6 = ((int)(($l1 === 0))) & ((int)(($l2 > -6917529027641081857)));
$l5 = ($l6) ? 0 : $t4;
do {
$t7 = ($l2 < -6917529027641081856);
if ($t7) { break 1; }
$t8 = !__ltu64($l5, 2147483648);
if ($t8) { break 3; }
} while (false);
$l3 = ($l6) ? 0 : $l2;
$l7 = ($l6) ? 1097335 : (($l1 & 0xFFFFFFFF));
$l6 = ($l6) ? 0 : (((__shru64($l1, 32)) & 0xFFFFFFFF));
break 3;
} while (false);
F2782::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l2, $l3);
$t9 = __loadI64($l4 + 40);
$l3 = $t9;
$t10 = __loadI64($l4 + 32);
$l5 = $t10;
$t11 = __loadI32($l4 + 28);
$l6 = $t11;
$t12 = __loadI32($l4 + 24);
$l7 = $t12;
break 2;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}

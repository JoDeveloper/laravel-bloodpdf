<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2650 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __ltu64($l1, $l2);
if ($t0) { break 1; }
$t1 = __ltu64((__sub64($l1, $l2)), $l4);
if ($t1) { break 1; }
$l7 = 0;
do {
$t2 = !__ltu64(16, $l4);
if ($t2) { break 1; }
$l1 = __add64($l4, -8);
$t3 = __loadI64((($l0 + (((__add64($l1, $l2)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = __loadI64((($l3 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = __loadI64($l3);
$t8 = ($t6 !== $t7);
if ($t8) { break 1; }
$t9 = __loadI64($l5);
$l1 = __add64($t9, 1);
__storeI64($l5, $l1);
$t10 = __ltu64($l1, 16);
if ($t10) { break 1; }
F20::run($l6, $l1, 0, $l4, 0);
$t11 = __loadI64($l6 + 8);
$t12 = __loadI64($l6);
$l7 = ((int)(($t11 !== 0))) | ((int)(__ltu64(($l2 << (1 & 63)), $t12)));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F49::run(270533999);
throw new \RuntimeException('wasm trap: unreachable');
}
}

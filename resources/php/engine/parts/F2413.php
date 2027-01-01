<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2413 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
$t0 = __loadI32($l2 + 12);
$l3 = $t0;
$t1 = $l3;
if ($t1) { break 1; }
do {
do {
$t2 = __loadI328U($l2 + 16);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64($l2);
$l4 = $t4;
$t5 = __ltu64($l4, $l1);
if ($t5) { break 2; }
} while (false);
__storeI328($l2 + 16, 1);
break 6;
} while (false);
$l5 = __add64($l4, 1);
__storeI64($l2, $l5);
do {
$t6 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t6;
$t7 = ($l6 !== 255);
if ($t7) { break 1; }
do {
$t8 = __ltu64($l5, $l1);
if ($t8) { break 1; }
__storeI328($l2 + 16, 1);
break 7;
} while (false);
$t9 = __loadI328U((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10) { break 4; }
__storeI64($l2, __add64($l4, 2));
} while (false);
$l3 = 7;
__storeI32($l2 + 12, 7);
__storeI32($l2 + 8, $l6);
break 2;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
__storeI32($l2 + 12, $l3);
$t11 = ($l3 > 31);
if ($t11) { break 3; }
$t12 = __loadI32($l2 + 8);
$l6 = $t12;
} while (false);
$s0 = ($l6 >> ($l3 & 31)) & 1;
return $s0;
} while (false);
__storeI328($l2 + 16, 1);
__storeI64($l2, $l4);
break 2;
} while (false);
F47::run(1198523759, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 0;
}
}

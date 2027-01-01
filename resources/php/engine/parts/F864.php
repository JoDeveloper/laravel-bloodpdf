<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F864 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 6256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = __loadI64($l0 + 1424);
$l5 = $l1;
$t1 = !__ltu64($l5, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1416);
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
F500::run(($l3 + 3128) & 0xFFFFFFFF, $l0, $l4);
$t4 = __loadI328U($l3 + 4616);
$t5 = __loadI328U($l3 + 3464);
$l6 = $t5;
__storeI32($l0 + 3576, (($t4 | $l6) & 255) ? 4294967295 : $l1);
$l4 = ($l3 + 4600) & 0xFFFFFFFF;
do {
$t6 = ($l6 !== 1);
if ($t6) { break 1; }
F865::run(($l3 + 3464) & 0xFFFFFFFF);
} while (false);
$t7 = __loadI64($l2);
__storeI64($l4, $t7);
$t8 = __loadI64($l2 + 8);
__storeI64($l4 + 8, $t8);
$t9 = __loadI64($l2 + 16);
__storeI64($l4 + 16, $t9);
__storeI328($l3 + 3464, 0);
__copy($__bloodpdfEngineM, $l3, ($l3 + 3128) & 0xFFFFFFFF, 3128);
$t10 = F139::run($l0, $l3);
$l4 = $t10;
do {
$t11 = __loadI64($l0 + 1424);
$l7 = $t11;
$t12 = !__ltu64($l5, $l7);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 1416);
$l2 = $t13;
do {
$t14 = __loadI64($l0 + 1432);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, $l7);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l2);
F530::run($l3, $l7, $l7, 2131424785);
$t16 = __loadI32($l3);
$l2 = $t16;
$t17 = __loadI64($l3 + 8);
$l5 = $t17;
$t18 = __loadI64($l3 + 16);
__storeI64($l0 + 1432, $t18);
__storeI64($l0 + 1424, $l5);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l2);
} while (false);
__storeI32((($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$__bloodpdfEngineG0 = ($l3 + 6256) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1065712392, 31);
throw new \RuntimeException('wasm trap: unreachable');
}
}

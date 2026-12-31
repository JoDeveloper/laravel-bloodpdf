<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1297 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
$t0 = ($l1 != (0.0));
if ($t0) { break 1; }
$t1 = ($l2 == (0.0));
if ($t1) { break 2; }
} while (false);
$t2 = __loadI64($l0 + 176);
$l5 = $t2;
$l6 = 0;
$t3 = __loadI32($l0 + 168);
$l7 = $t3;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 === $l6);
if ($t4) { break 2; }
do {
do {
$t5 = __loadF64($l8);
$t6 = ($t5 != $l1);
if ($t6) { break 1; }
$t7 = __loadF64((($l8 + 8) & 0xFFFFFFFF));
$t8 = ($t7 == $l2);
if ($t8) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
$l8 = ($l8 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l4 = ($l6 & 0xFFFFFFFF);
break 2;
} while (false);
$t9 = __ltu64(65534, $l5);
if ($t9) { break 1; }
do {
$t10 = __loadI64($l0 + 184);
$l6 = $t10;
$t11 = __ltu64($l5, $l6);
if ($t11) { break 1; }
F68::run($l3, $l7, $l5, $l6, 16, 1961905821);
$t12 = __loadI32($l3);
$l7 = $t12;
$t13 = __loadI64($l3 + 8);
$l6 = $t13;
__storeI64($l0 + 168, 0);
__storeI64($l0 + 184, $l6);
__storeI32($l0 + 168, $l7);
} while (false);
$l4 = ($l5 & 0xFFFFFFFF);
__storeI64($l0 + 176, __add64($l5, 1));
$l8 = ($l7 + (((($l5 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l8 + 8, $l2);
__storeF64($l8, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1283 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
$t1 = ((($l1 + 4294967169) & 0xFFFFFFFF) < 33);
if ($t1) { break 1; }
$t2 = ($l1 === 173);
if ($t2) { break 1; }
$t3 = ($l1 === 847);
if ($t3) { break 1; }
$t4 = ($l1 === 1564);
if ($t4) { break 1; }
$t5 = ($l1 === 65279);
if ($t5) { break 1; }
$t6 = ((($l1 + 4294959008) & 0xFFFFFFFF) < 10);
if ($t6) { break 1; }
do {
do {
$l3 = ($l1 + 4294959093) & 0xFFFFFFFF;
$t7 = ($l3 > 35);
if ($t7) { break 1; }
$t8 = (((((__shru64(66571993119, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = (($l1 & 4294967280) === 65024);
if ($t9) { break 2; }
} while (false);
$t10 = __loadI64($l0 + 80);
$l4 = $t10;
$t11 = !__ltu64($l4, 64);
if ($t11) { break 1; }
$l5 = -1;
$t12 = __loadI32($l0 + 72);
$l6 = $t12;
$l3 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, 1);
$t13 = ($l4 === $l5);
if ($t13) { break 2; }
$t14 = __loadI32($l3);
$l7 = $t14;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t15 = ($l7 !== $l1);
if ($t15) { continue 1; }
break 3;
}
} while (false);
do {
$t16 = __loadI64($l0 + 88);
$l5 = $t16;
$t17 = __ltu64($l4, $l5);
if ($t17) { break 1; }
F68::run($l2, $l6, $l4, $l5, 4, 2583299981);
$t18 = __loadI32($l2);
$l6 = $t18;
$t19 = __loadI64($l2 + 8);
$l5 = $t19;
__storeI64($l0 + 72, 0);
__storeI64($l0 + 88, $l5);
__storeI32($l0 + 72, $l6);
} while (false);
__storeI64($l0 + 80, __add64($l4, 1));
__storeI32((($l6 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}

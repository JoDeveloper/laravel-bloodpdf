<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F880 {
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
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 0);
__storeI64($l2 + 24, 0);
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l7 = ($l5) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !__ltu64($l3, $l6);
if ($t3) { break 2; }
$l5 = ($l7 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === $l4);
if ($t4) { break 3; }
do {
$t5 = __loadI648U($l5);
$l3 = $t5;
$t6 = __ltu64(32, $l3);
if ($t6) { break 1; }
$t7 = (((((__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0);
if ($t7) { break 1; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
$t8 = F1647::run($l1, $l4, 0, 1);
$l3 = $t8;
F67::run($l2, $l1, $l4, $l3);
$t9 = __loadI64($l2);
$l4 = $t9;
$t10 = __loadI64($l2 + 8);
$l8 = $t10;
$t11 = __loadI64($l2 + 16);
$l9 = $t11;
$t12 = F74::run(($l2 + 24) & 0xFFFFFFFF, 24, 1999189999);
$l5 = $t12;
__storeI64($l5 + 16, $l9);
__storeI64($l5 + 8, $l8);
__storeI64($l5, $l4);
continue 1;
}
} while (false);
$t13 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t13);
$t14 = __loadI64($l2 + 32);
__storeI64($l0 + 8, $t14);
$t15 = __loadI64($l2 + 24);
__storeI64($l0, $t15);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}

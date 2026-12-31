<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F569 {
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
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = __loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$l4 = ($l2 + 32) & 0xFFFFFFFF;
$t3 = __loadI64($l0 + 152);
$l3 = $t3;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l3 === 0))) === 0);
if ($t4) { break 1; }
$l1 = 4294967295;
break 3;
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 2);
__storeI32($l2 + 4, 0);
__storeI32($l2, 271830);
F157::run(($l2 + 24) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
$t5 = __loadI328U($l2 + 24);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI64($l4 + 16);
$l8 = $t7;
__storeI64($l2 + 72, $l8);
$t8 = __loadI64($l4 + 8);
$l9 = $t8;
__storeI64($l2 + 64, $l9);
$t9 = __loadI64($l4);
__storeI64($l2 + 56, $t9);
$l10 = (int)(($l8 < -6917529027641081856));
$l9 = ($l10) ? ((__shru64($l8, 56)) & 31) : $l9;
$l11 = (int)(($l9 === $l5));
do {
$t10 = ($l9 !== $l5);
if ($t10) { break 1; }
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$t12 = __loadI32($l2 + 56);
$t13 = F20::run(($l10) ? (($l2 + 56) & 0xFFFFFFFF) : $t12, $l7, $l6);
$l11 = (int)(($t13 === 0));
} while (false);
do {
$t14 = ($l8 < 1);
if ($t14) { break 1; }
F61::run($l4);
} while (false);
$t15 = $l11;
if ($t15) { break 3; }
} while (false);
$l3 = __add64($l3, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l1;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F304 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$t0 = __loadI64($l3 + 16);
$l5 = $t0;
$t1 = __loadI64($l3 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
$l8 = ($l7 & 0xFFFFFFFF);
$t2 = __loadI32($l3);
$l9 = ($l6) ? $l3 : $t2;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$t3 = __loadI64($l1 + 56);
$l5 = $t3;
$l3 = 104;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l5 === 0))) === 0);
if ($t4) { break 1; }
$l3 = 0;
break 5;
} while (false);
do {
do {
$t5 = __loadI32($l1 + 48);
$l6 = ($t5 + $l3) & 0xFFFFFFFF;
$t6 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
$t7 = ($t6 !== $l2);
if ($t7) { break 1; }
$t8 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
$t9 = ($t8 !== $l7);
if ($t9) { break 1; }
$t10 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l11 = $t10;
$t11 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l12 = (int)(($l11 < -6917529027641081856));
$t12 = ((($l12) ? ((__shru64($l11, 56)) & 31) : $t11) !== $l7);
if ($t12) { break 1; }
$t13 = ($l7 === 0);
if ($t13) { break 2; }
$t14 = __loadI32($l6);
$t15 = F21::run(($l12) ? $l6 : $t14, $l9, $l8);
$t16 = ($t15 === 0);
if ($t16) { break 4; }
} while (false);
$l5 = __add64($l5, -1);
$l3 = ($l3 + 152) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l3 = ($l6 + 4294967192) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = ($l6 + 4294967192) & 0xFFFFFFFF;
} while (false);
F311::run($l10, $l3, $l4);
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
}
}

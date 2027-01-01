<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2631 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __ltu64($l1, 2);
if ($t0) { break 1; }
$t1 = (((int)(($l2 === 0))) === 0);
if ($t1) { break 1; }
F2694::run($l3, __add64($l1, -1075));
$t2 = __loadI64($l3 + 8);
$l1 = $t2;
$t3 = __loadI64($l3);
$l2 = $t3;
break 2;
} while (false);
F2116::run(($l3 + 32) & 0xFFFFFFFF, $l1, (($l1 === 0)) ? $l2 : ($l2 | 4503599627370496));
$t4 = __loadI64($l3 + 40);
$l4 = $t4;
$t5 = __loadI64($l3 + 32);
$l1 = $t5;
do {
$t6 = __loadI64($l3 + 56);
$l2 = $t6;
$t7 = __loadI64($l3 + 48);
$l5 = $t7;
$l6 = __add64($l2, $l5);
$t8 = !__ltu64($l6, ($l2 << (1 & 63)));
if ($t8) { break 1; }
do {
$l2 = __add64($l4, (((int)(__ltu64($l6, $l2)))));
$l4 = __rotl64((__mul64($l2, -3689348814741910323)), 63);
$t9 = __ltu64(1844674407370955161, $l4);
if ($t9) { break 1; }
$l2 = __rotl64((__mul64($l2, -4078282918271054303)), 56);
$l7 = (int)(__ltu64($l2, 184467440738));
F2695::run(($l3 + 16) & 0xFFFFFFFF, ($l7) ? $l2 : $l4, __add64((($l7) ? 9 : 2), $l1));
$t10 = __loadI64($l3 + 24);
$l1 = $t10;
$t11 = __loadI64($l3 + 16);
$l2 = $t11;
break 3;
} while (false);
$l1 = __add64($l1, 1);
break 2;
} while (false);
$t12 = F2118::run($l5);
$l2 = __add64($t12, (__mul64($l4, 10)));
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l1);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}

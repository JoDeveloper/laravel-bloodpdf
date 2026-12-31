<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2141 {
public static function run($l0, $l1) {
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
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (__add64((__mul64($l1, 631305)), -261663)) >> (21 & 63);
$l4 = (((586 - (((($l3 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$t0 = __loadI64((($l4 + 406920) & 0xFFFFFFFF));
$l5 = __add64($t0, (((int)(__ltu64((__add64($l3, -1)), -56)))));
$l1 = __add64((__shru64((__mul64($l3, 31812785)), 19)), $l1);
$l6 = 9007199254740993 << ($l1 & 63);
F19::run(($l2 + 80) & 0xFFFFFFFF, $l5, 0, $l6, 0);
$t1 = __loadI64((($l4 + 406912) & 0xFFFFFFFF));
$l7 = $t1;
F19::run(($l2 + 112) & 0xFFFFFFFF, $l7, 0, $l6, 0);
$l6 = 18014398509481983 << ($l1 & 63);
F19::run(($l2 + 64) & 0xFFFFFFFF, $l5, 0, $l6, 0);
F19::run(($l2 + 96) & 0xFFFFFFFF, $l7, 0, $l6, 0);
do {
do {
$t2 = __loadI64($l2 + 112);
$t3 = __loadI64($l2 + 88);
$t4 = __loadI64($l2 + 120);
$l6 = __add64((((int)(__ltu64(($t2 ^ -1), $t3)))), $t4);
$l8 = __divu64($l6, 10);
$t5 = __loadI64($l2 + 72);
$l9 = $t5;
$t6 = __loadI64($l2 + 96);
$l10 = __add64($l9, $t6);
$t7 = __loadI64($l2 + 104);
$l9 = __add64((((int)(__ltu64($l10, $l9)))), $t7);
$l9 = __add64((__shru64($l9, 1)), (((((int)(($l10 !== 0))) | (($l9 & 0xFFFFFFFF)))) & 1));
$t8 = __ltu64((__mul64($l8, 10)), $l9);
if ($t8) { break 1; }
F2142::run(($l2 + 48) & 0xFFFFFFFF, $l8, __add64($l3, 1));
$t9 = __loadI64($l2 + 56);
$l3 = $t9;
$t10 = __loadI64($l2 + 48);
$l1 = $t10;
break 2;
} while (false);
$l1 = 9007199254740992 << (($l1 & 63) & 63);
F19::run(($l2 + 16) & 0xFFFFFFFF, $l5, 0, $l1, 0);
F19::run($l2, $l7, 0, $l1, 0);
$t11 = __loadI64($l2 + 24);
$l5 = $t11;
$t12 = __loadI64($l2);
$l1 = __add64($l5, $t12);
$t13 = __loadI64($l2 + 8);
$l5 = __add64((((int)(__ltu64($l1, $l5)))), $t13);
$l1 = __add64($l5, (((((int)(__ltu64((PHP_INT_MIN), $l1))) | (((int)(($l1 === (PHP_INT_MIN)))) & (($l5 & 0xFFFFFFFF))))) & 1));
$l1 = (__ltu64($l9, $l1)) ? $l1 : $l9;
F2142::run(($l2 + 32) & 0xFFFFFFFF, (__ltu64($l1, $l6)) ? $l1 : $l6, $l3);
$t14 = __loadI64($l2 + 40);
$l3 = $t14;
$t15 = __loadI64($l2 + 32);
$l1 = $t15;
} while (false);
__storeI64($l0, $l1);
__storeI64($l0 + 8, $l3);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}

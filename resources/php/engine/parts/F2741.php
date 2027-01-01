<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2741 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 1;
do {
$t0 = !__ltu64($l3, $l2);
if ($t0) { break 1; }
do {
$t1 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t2 = (($t1 & 223) === 69);
if ($t2) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l6 = 1;
do {
$l3 = __add64($l3, 1);
$t3 = __ltu64($l3, $l2);
if ($t3) { break 1; }
$l2 = $l3;
break 2;
} while (false);
do {
$t4 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t4;
$l3 = __add64($l3, (((int)((((($l7 + 4294967253) & 0xFFFFFFFF) & 253) === 0)))));
$t5 = !__ltu64($l3, $l2);
if ($t5) { break 1; }
$l8 = __sub64($l2, $l3);
do {
$t6 = __ltu64($l2, 4);
if ($t6) { break 1; }
$t7 = __ltu64(4, $l8);
if ($t7) { break 1; }
do {
$t8 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l9 = ($t8 ^ 808464432) & ((4294967295 << ((__mul32((($l8 & 0xFFFFFFFF)), 24)) & 31)) & 0xFFFFFFFF);
$t9 = ((((($l9 + 101058054) & 0xFFFFFFFF) | $l9) & 4042322160) === 0);
if ($t9) { break 1; }
F2745::run($l5, $l1, $l2, $l3, 0, (int)((($l7 & 255) === 45)));
$t10 = __loadI64($l5 + 8);
$l2 = $t10;
$t11 = __loadI64($l5);
$l6 = $t11;
break 4;
} while (false);
$l6 = 0;
$l2 = ((__mul32((((__mul32($l9, 2561)) >> (8 & 31)) & 16711935), 6553601)) >> (16 & 31));
$l2 = __add64((((($l7 & 255) === 45)) ? (__sub64(0, $l2)) : $l2), $l4);
break 3;
} while (false);
$t12 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = ($t12 + 4294967248) & 0xFFFFFFFF;
$t13 = (($l9 & 255) > 9);
if ($t13) { break 1; }
do {
$t14 = ($l8 !== 1);
if ($t14) { break 1; }
$l6 = 0;
$l2 = $l9 & 255;
$l2 = __add64((((($l7 & 255) === 45)) ? (__sub64(0, $l2)) : $l2), $l4);
break 3;
} while (false);
F2745::run(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, __add64($l3, 1), $l9 & 255, (int)((($l7 & 255) === 45)));
$t15 = __loadI64($l5 + 16);
$l1 = (int)(($t15 !== 0));
$t16 = __loadI64($l5 + 24);
$l2 = __add64((($l1) ? 0 : $l4), $t16);
$l6 = $l1;
break 2;
} while (false);
$l2 = $l3;
} while (false);
__storeI64($l0, $l6);
__storeI64($l0 + 8, $l2);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}

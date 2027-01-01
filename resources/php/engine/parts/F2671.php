<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2671 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
$t0 = F2668::run($l0, $l1, $l2, $l3, $l6);
$l9 = $t0;
$t1 = ($l9 === 0);
if ($t1) { break 1; }
$l8 = 0;
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, 0);
__storeI64($l7 + 24, 0);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7 + 16, 0);
$l10 = 0;
do {
do {
$t2 = !__ltu64($l9, $l1);
if ($t2) { break 1; }
do {
$t3 = __loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t4 = ($t3 !== 125);
if ($t4) { break 1; }
$t5 = F74::run($l5, 56, 1482472315);
$l0 = $t5;
__storeI328($l0, 5);
__fill($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, 0, 48);
$l8 = __add64($l9, 1);
break 4;
} while (false);
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = __sub64($l1, $l2);
$l2 = (__ltu64(1541, $l2)) ? 256 : ((__divu(((($l2 & 0xFFFFFFFF)) & 65535), 6)));
$t7 = ($l2 === 0);
if ($t7) { break 2; }
$l8 = (__ltu64($l2, $l4)) ? $l2 : $l4;
F808::run(($l7 + 24) & 0xFFFFFFFF, $l8);
F2151::run($l7, $l8);
$t8 = __loadI64($l7 + 16);
$l8 = $t8;
$t9 = __loadI64($l7 + 8);
$l11 = $t9;
$t10 = __loadI32($l7);
$l10 = $t10;
$t11 = __loadI64($l7 + 40);
$l12 = $t11;
$t12 = __loadI64($l7 + 32);
$l13 = $t12;
$t13 = __loadI32($l7 + 24);
$l14 = $t13;
break 2;
} while (false);
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
} while (false);
$t14 = F2673::run($l0, $l1, $l9, __add64($l3, 1), $l14, $l13, $l12, $l10, $l11, $l8, $l5, $l6);
$l8 = $t14;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return $l8;
}
}

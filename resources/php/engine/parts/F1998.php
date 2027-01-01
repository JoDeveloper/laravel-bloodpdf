<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1998 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
$t0 = __loadI328U($l1 + 3107);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l6 = 0;
$l1 = 1097345;
$l7 = 0;
break 2;
} while (false);
do {
$t2 = __loadI64($l1 + 2464);
$l7 = $t2;
$t3 = __ltu64($l7, 2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 2456);
$l6 = $l2;
$l7 = __shru64($l7, 1);
$l1 = ($t4 + (__mul32(((((((__ltu64($l6, $l7)) ? $l6 : (__add64($l7, -1))) << (1 & 63)) | ((($l3 ^ 4294967295)) & 1)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t5 = __loadI64($l1);
__storeI64($l4 + 8, $t5);
$t6 = __loadI64($l1 + 8);
__storeI64($l4 + 16, $t6);
$t7 = __loadI64($l1 + 16);
$l7 = $t7;
__storeI64($l4 + 24, $l7);
do {
do {
$t8 = ($l7 > 0);
if ($t8) { break 1; }
$t9 = ($l7 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F73::run(($l4 + 8) & 0xFFFFFFFF);
$t10 = __loadI64($l4 + 24);
$l7 = $t10;
} while (false);
$t11 = __loadI64($l4 + 16);
$l6 = $t11;
$t12 = __loadI32($l4 + 12);
$l5 = $t12;
$t13 = __loadI32($l4 + 8);
$l1 = $t13;
break 2;
} while (false);
$l1 = $l3 & 1;
$l1 = ($l2) ? (($l1) ? 1049010 : 1049006) : (($l1) ? 1049002 : 1048998);
$l7 = 0;
$l6 = 3;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}

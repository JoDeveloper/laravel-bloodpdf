<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1339 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l2 >= 14);
if ($t0) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
do {
$t1 = __loadI64($l1 + 32);
$l2 = ($l2 + 4294967282) & 0xFFFFFFFF;
$t2 = __ltu64($l2, $t1);
if ($t2) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
do {
$t3 = __loadI32($l1 + 24);
$l2 = ($t3 + (__mul32($l2, 1624))) & 0xFFFFFFFF;
$t4 = __loadI64($l2 + 1168);
$l5 = $l3 & 65535;
$t5 = __ltu64($l5, $t4);
if ($t5) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$t6 = __loadI32($l2 + 1160);
$l3 = (($l3 & 65535) << (1 & 31)) & 0xFFFFFFFF;
$t7 = __loadI3216U((($t6 + $l3) & 0xFFFFFFFF));
$l1 = $t7;
do {
do {
$t8 = __loadI64($l2 + 1192);
$t9 = !__ltu64($l5, $t8);
if ($t9) { break 1; }
$t10 = __loadI32($l2 + 1184);
$t11 = __loadI3216U((($t10 + $l3) & 0xFFFFFFFF));
$l3 = $t11;
$t12 = ($l3 !== 65535);
if ($t12) { break 2; }
} while (false);
$t13 = F279::run($l2, $l1);
$l3 = $t13;
} while (false);
$l6 = (float)($l3 & 65535);
do {
$t14 = (($l1 & 65535) !== 65535);
if ($t14) { break 1; }
__fill($__bloodpdfEngineM, ($l0 + 16) & 0xFFFFFFFF, 0, 40);
__storeI328($l0, 1);
__storeF64($l0 + 8, $l6);
break 2;
} while (false);
F1363::run(($l4 + 8) & 0xFFFFFFFF, $l2, $l1);
do {
$t15 = __loadI328U($l4 + 8);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadF64($l4 + 32);
$l7 = $t17;
$t18 = __loadF64($l4 + 24);
$l8 = $t18;
$t19 = __loadF64($l4 + 16);
$l9 = $t19;
$t20 = __loadF64($l4 + 40);
$l10 = $t20;
__storeF64($l0 + 40, $l10);
__storeF64($l0 + 32, $l7);
__storeF64($l0 + 24, $l8);
__storeF64($l0 + 16, $l9);
__storeF64($l0 + 8, $l6);
__storeI328($l0, 1);
__storeI328($l0 + 48, ((int)(($l7 > $l9))) & ((int)(($l10 > $l8))));
break 2;
} while (false);
__storeF64($l0 + 8, $l6);
__storeI328($l0, 1);
__fill($__bloodpdfEngineM, ($l0 + 16) & 0xFFFFFFFF, 0, 40);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}

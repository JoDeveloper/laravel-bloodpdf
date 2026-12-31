<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F875 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 40);
$l3 = $t0;
__storeI64($l2 + 152, $l3);
$t1 = __loadI64($l2 + 32);
$l4 = $t1;
__storeI64($l2 + 144, $l4);
$t2 = __loadI32($l2 + 28);
__storeI32($l2 + 140, $t2);
$t3 = __loadI32($l2 + 24);
$l1 = $t3;
__storeI32($l2 + 136, $l1);
$l5 = 0;
do {
do {
$l6 = (int)(($l3 < -6917529027641081856));
$l4 = ($l6) ? ((__shru64($l3, 56)) & 31) : $l4;
$t4 = ($l4 !== 0);
if ($t4) { break 1; }
$l1 = 0;
$l6 = 309776;
do {
$t5 = ($l3 >= 1);
if ($t5) { break 1; }
$l3 = 0;
break 3;
} while (false);
F61::run(($l2 + 136) & 0xFFFFFFFF);
$l3 = 0;
$l5 = 0;
break 2;
} while (false);
F273::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 0);
__storeI32($l2 + 76, 0);
__storeI64($l2 + 88, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI32($l2 + 72, ($l6) ? (($l2 + 136) & 0xFFFFFFFF) : $l1);
__storeI64($l2 + 80, $l4);
do {
$t6 = __loadI64($l2 + 128);
$l3 = $t6;
$t7 = __ltu64($l4, $l3);
if ($t7) { break 1; }
F308::run($l2, ($l2 + 72) & 0xFFFFFFFF, 0, $l3, 0, 3370878313);
$t8 = __loadI64($l2);
$l5 = $t8;
__storeI64($l2 + 96, $l5);
$t9 = __loadI64($l2 + 16);
$l3 = $t9;
__storeI64($l2 + 112, $l3);
$t10 = __loadI64($l2 + 8);
$l4 = $t10;
__storeI64($l2 + 104, $l4);
__storeI64($l2 + 64, $l3);
__storeI64($l2 + 48, $l5);
__storeI64($l2 + 56, $l4);
do {
do {
$t11 = ($l3 > 0);
if ($t11) { break 1; }
$t12 = ($l3 !== -5764607523034234880);
if ($t12) { break 2; }
} while (false);
F179::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
do {
$t13 = ($l3 < 1);
if ($t13) { break 1; }
F61::run(($l2 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t14 = __loadI64($l2 + 152);
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64($l2 + 64);
$l3 = $t16;
$t17 = __loadI64($l2 + 56);
$l5 = $t17;
$t18 = __loadI32($l2 + 52);
$l1 = $t18;
$t19 = __loadI32($l2 + 48);
$l6 = $t19;
break 2;
} while (false);
F41::run(1685439156, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}

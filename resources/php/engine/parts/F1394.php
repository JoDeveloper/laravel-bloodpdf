<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1394 {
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
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 4294967295;
do {
$t0 = __loadI64($l0 + 152);
$l4 = $t0;
$t1 = !__ltu64($l1, $l4);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 144);
$t3 = __loadI32((($t2 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4);
$l3 = $t3;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l3 === 4294967295);
if ($t4) { break 2; }
do {
$t5 = !__ltu64($l3, $l4);
if ($t5) { break 1; }
do {
$t6 = __loadI32($l0 + 144);
$l1 = ($t6 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t7 = __loadI328U($l1 + 26);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
F189::run(($l2 + 24) & 0xFFFFFFFF, $l0, $l3);
$t9 = __loadI64($l2 + 40);
$l5 = $t9;
__storeI64($l2 + 88, $l5);
$t10 = __loadI64($l2 + 32);
__storeI64($l2 + 80, $t10);
$t11 = __loadI64($l2 + 24);
__storeI64($l2 + 72, $t11);
F1006::run($l2, ($l2 + 72) & 0xFFFFFFFF);
__storeI32($l2 + 52, 0);
$t12 = __loadI64($l2 + 16);
$l6 = $t12;
__storeI64($l2 + 64, $l6);
$t13 = __loadI64($l2 + 8);
$l7 = $t13;
__storeI64($l2 + 56, $l7);
$t14 = __loadI32($l2);
$l8 = $t14;
__storeI32($l2 + 48, $l8);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
do {
$l10 = (int)(($l6 < -6917529027641081856));
$t16 = ((($l10) ? ((__shru64($l6, 56)) & 31) : $l7) !== 4);
if ($t16) { break 1; }
$t17 = __loadI32((($l10) ? (($l2 + 48) & 0xFFFFFFFF) : $l8));
$l9 = (int)(($t17 === 1886352499));
} while (false);
do {
$t18 = ($l6 < 1);
if ($t18) { break 1; }
F61::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
$t19 = $l9;
if ($t19) { break 4; }
} while (false);
$t20 = __loadI32($l1 + 8);
$l3 = $t20;
continue 2;
} while (false);
break;
}
F41::run(1220093356, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return (int)(($l3 !== 4294967295));
}
}

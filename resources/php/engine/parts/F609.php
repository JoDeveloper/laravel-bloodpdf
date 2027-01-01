<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F609 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = ($l3 > 15);
if ($t0) { break 1; }
$t1 = __loadI328U($l0 + 102);
$t2 = (($t1 & 255) === 6);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 32);
$l5 = $t3;
__storeI64($l0 + 32, 0);
$t4 = __loadI64($l0 + 40);
$l6 = $t4;
__storeI64($l0 + 40, 0);
$t5 = __loadI64($l0 + 48);
$l7 = $t5;
__storeI64($l0 + 48, 0);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = $l1 + (-0.05);
$l10 = ($l0 + 32) & 0xFFFFFFFF;
$l11 = $l6;
$l0 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l11 === 0);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 104) & 0xFFFFFFFF, $l0, 104);
do {
$t7 = ($l7 !== 0);
if ($t7) { break 1; }
F332::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l4, ($l4 + 104) & 0xFFFFFFFF, 104);
$t8 = __loadI64($l2 + 264);
$t9 = __loadI32($l4 + 84);
$l3 = $t9;
$t10 = !__ltu64($l3, $t8);
if ($t10) { break 4; }
do {
do {
$t11 = __loadI32($l2 + 256);
$t12 = __loadI328U((((($t11 + (__mul32($l3, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t13 = (($t12 & 6) === 2);
if ($t13) { break 1; }
do {
$t14 = __loadF64($l4 + 8);
$t15 = (((int)(($t14 >= $l9))) === 0);
if ($t15) { break 1; }
$t16 = __loadI32($l4 + 32);
$t17 = __loadI64($l4 + 40);
$t18 = __loadI64($l4 + 48);
F476::run($t16, $t17, $t18);
break 3;
} while (false);
F609::run($l4, $l1, $l2, $l8);
} while (false);
F409::run($l10, $l4);
} while (false);
$l11 = __add64($l11, -1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t19 = __loadI64(0 + 1298136);
$l11 = $t19;
$l12 = $l11 & 4294967295;
__storeI64(0 + 1298136, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l11 & -4294967296));
F154::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
__storeI6432(0 + 1298136, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1203700135, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2094 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = ($l5 + 40) & 0xFFFFFFFF;
$l8 = ($l1 & 0xFFFFFFFF);
$t0 = __loadI64($l2 + 16);
$l9 = $t0;
$l10 = (int)(($l4 > 15));
$t1 = __loadI64($l2 + 8);
$l11 = $t1;
$l12 = $l11;
$t2 = __loadI32($l2);
$l13 = $t2;
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t3 = ($l12 === 0);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, $l2, 104);
do {
$t4 = ($l9 !== 0);
if ($t4) { break 1; }
F332::run(($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = __loadI32($l5 + 92);
$l4 = $t5;
$t6 = ($l4 >= $l8);
if ($t6) { break 2; }
$t7 = $l10;
if ($t7) { break 3; }
$t8 = __loadI328U((((($l0 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t9 = $t8 & 1;
if ($t9) { break 3; }
$t10 = __loadI328U($l5 + 110);
$t11 = $t10 & 255;
if ($t11) { break 3; }
$t12 = F2093::run(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, 0);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 3; }
F476::run(0, 0, 0);
F2094::run($l0, $l1, $l7, $l3, $l6);
break 4;
} while (false);
$t14 = __loadI64(0 + 1298392);
$l12 = $t14;
$l1 = $l12 & 4294967295;
__storeI64(0 + 1298392, ((($l1 === 4294967295)) ? 4294967295 : (__add64($l1, 1))) | ($l12 & -4294967296));
F154::run($l13, ($l13) ? ((($l9 === 0)) ? $l11 : 0) : $l11, $l9);
__storeI6432(0 + 1298392, $l12);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1801182449, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F114::run($l3, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l12, -1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 1;
}
}
}

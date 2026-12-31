<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1454 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = ($l2 > 128);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 152);
$l5 = $t1;
$t2 = !__ltu64($l1, $l5);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = __loadI32($l0 + 144);
$l6 = $t3;
$l1 = ($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t4 = __loadI328U($l1 + 26);
$t5 = ($t4 + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } else { break 5; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = __loadI32($l1);
$l1 = $t6;
$t7 = ($l1 === 4294967295);
if ($t7) { break 5; }
F1454::run($l0, $l1, $l2, $l3);
$t8 = !__ltu64($l1, $l5);
if ($t8) { break 3; }
$l1 = ((($l6 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t9 = __loadI32($l1 + 16);
$l6 = $t9;
$t10 = $l6;
if ($t10) { break 2; }
break 3;
} while (false);
F41::run(997170436, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l6;
$t11 = __loadI32($l1 + 12);
$l1 = $t11;
$l8 = __add64($l7, $l1);
$t12 = __loadI64($l0 + 208);
$l5 = $t12;
$t13 = __loadI64($l0 + 200);
$l6 = (int)(($l5 < -6917529027641081856));
$l5 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t13;
$t14 = __ltu64($l5, $l8);
if ($t14) { break 1; }
$t15 = __loadI32($l0 + 192);
$l0 = ($l6) ? (($l0 + 192) & 0xFFFFFFFF) : $t15;
$l1 = ($l0 + $l1) & 0xFFFFFFFF;
$t16 = __loadI328S($l1);
$t17 = (__s32($t16) <= __s32(4294967231));
if ($t17) { break 2; }
do {
$t18 = ($l8 === $l5);
if ($t18) { break 1; }
$t19 = __loadI328S((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t20 = (__s32($t19) <= __s32(4294967231));
if ($t20) { break 4; }
} while (false);
__storeI64($l4 + 24, -5764607523034234880);
__storeI64($l4 + 16, $l7);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l1);
F89::run($l3, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F46::run(997170436, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(997170436, 50);
throw new \RuntimeException('wasm trap: unreachable');
}
}

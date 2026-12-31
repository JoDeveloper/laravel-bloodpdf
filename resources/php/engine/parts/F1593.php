<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1593 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (__add64($l2, 1)) & 63;
$l4 = __sub64(((__ltu64(56, $l4)) ? 120 : 56), $l4);
F520::run(($l3 + 80) & 0xFFFFFFFF, __add64((__add64($l2, $l4)), 9));
F90::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l2);
$l1 = 128;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F88::run(($l3 + 80) & 0xFFFFFFFF, $l1);
$t0 = ($l4 === 0);
if ($t0) { break 2; }
$l4 = __add64($l4, -1);
$l1 = 0;
continue 1;
}
} while (false);
$l2 = $l2 << (3 & 63);
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l4 === 64);
if ($t1) { break 2; }
F88::run(($l3 + 80) & 0xFFFFFFFF, ((__shru64($l2, $l4)) & 0xFFFFFFFF));
$l4 = __add64($l4, 8);
continue 1;
}
} while (false);
F120::run($l3, ($l3 + 80) & 0xFFFFFFFF);
$t2 = __loadI32($l3);
$l5 = $t2;
$t3 = __loadI64($l3 + 8);
$l6 = $t3;
__fill($__bloodpdfEngineM, ($l3 + 16) & 0xFFFFFFFF, 0, 64);
$l7 = __add64($l6, -3);
$l8 = __add64($l6, -1);
$l9 = 1732584193;
$l10 = 4023233417;
$l11 = 2562383102;
$l12 = 271733878;
$l13 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = !__ltu64($l13, $l6);
if ($t4) { break 5; }
$l1 = ($l3 + 16) & 0xFFFFFFFF;
$l4 = 0;
$l14 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t5 = ($l4 !== 64);
if ($t5) { break 1; }
$l14 = 0;
$l2 = 0;
$l15 = $l9;
$l16 = $l10;
$l1 = $l11;
$l17 = $l12;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l1;
$l1 = $l16;
$t6 = ($l4 === 64);
if ($t6) { break 2; }
do {
do {
$t7 = __ltu64(15, $l4);
if ($t7) { break 1; }
$l16 = (($l18 ^ $l17) & $l1) ^ $l17;
$l19 = $l4;
break 2;
} while (false);
do {
do {
$t8 = __ltu64(31, $l4);
if ($t8) { break 1; }
$l19 = __add64((__mul64($l4, 5)), 1);
$l16 = (($l1 ^ $l18) & $l17) ^ $l18;
break 2;
} while (false);
do {
$t9 = __ltu64(47, $l4);
if ($t9) { break 1; }
$l19 = __add64((__mul64($l4, 3)), 5);
$l16 = ($l18 ^ $l1) ^ $l17;
break 2;
} while (false);
$l16 = ($l1 | ($l17 ^ 4294967295)) ^ $l18;
$l19 = $l2;
} while (false);
$l19 = $l19 & 15;
} while (false);
$t10 = __loadI32((((($l3 + 16) & 0xFFFFFFFF) + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t11 = __loadI32((($l14 + 381456) & 0xFFFFFFFF));
$t12 = __loadI32((($l14 + 381712) & 0xFFFFFFFF));
$l16 = ((__rotl32((((($t10 + $t11) & 0xFFFFFFFF) + (($l16 + $l15) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t12)) + $l1) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
$l2 = __add64($l2, 7);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l15 = $l17;
$l17 = $l18;
continue 1;
}
} while (false);
$l5 = ($l5 + 64) & 0xFFFFFFFF;
$l13 = __add64($l13, 64);
$l12 = ($l17 + $l12) & 0xFFFFFFFF;
$l11 = ($l18 + $l11) & 0xFFFFFFFF;
$l10 = ($l1 + $l10) & 0xFFFFFFFF;
$l9 = ($l15 + $l9) & 0xFFFFFFFF;
continue 3;
} while (false);
do {
$l2 = __add64($l13, $l4);
$t13 = !__ltu64($l2, $l6);
if ($t13) { break 1; }
$t14 = !__ltu64($l2, $l8);
if ($t14) { break 4; }
$t15 = !__ltu64((__add64($l2, 2)), $l6);
if ($t15) { break 5; }
$t16 = !__ltu64($l2, $l7);
if ($t16) { break 6; }
$t17 = __loadI32($l14);
__storeI32($l1, $t17);
$l4 = __add64($l4, 4);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F41::run(724064141, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(724064141, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(724064141, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(724064141, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F118::run(($l3 + 80) & 0xFFFFFFFF);
__storeI64($l0 + 8, ($l12 << (32 & 63)) | $l11);
__storeI64($l0, ($l10 << (32 & 63)) | $l9);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}

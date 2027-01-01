<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2540 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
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
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
do {
$t0 = __loadI32($l0 + 544);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 448);
$l3 = $t2;
$t3 = __ltu64($l3, 2);
if ($t3) { break 1; }
$t4 = F2529::run($l0);
$l4 = $t4;
do {
do {
do {
do {
$t5 = __loadI64($l0 + 280);
$l5 = $t5;
$t6 = !__ltu64($l4, $l5);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 272);
$l6 = $t7;
$l4 = ($l6 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t8 = __loadI328U($l4 + 26);
$t9 = ($t8 !== 1);
if ($t9) { break 5; }
$t10 = __loadI64($l0 + 400);
$l7 = $t10;
$t11 = __loadI3216U($l4 + 24);
$l4 = $t11;
$t12 = !__ltu64($l4, $l7);
if ($t12) { break 2; }
__storeI64($l1 + 24, -5764607523034234880);
__storeI32($l1 + 12, 0);
$t13 = __loadI32($l0 + 392);
$l8 = $t13;
$l4 = ($l8 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t14 = __loadI32($l4);
$t15 = __loadI64($l4 + 16);
$l9 = $t15;
$l10 = (int)(($l9 < -6917529027641081856));
__storeI32($l1 + 8, ($l10) ? $l4 : $t14);
$t16 = __loadI64($l4 + 8);
__storeI64($l1 + 16, ($l10) ? ((__shru64($l9, 56)) & 31) : $t16);
$t17 = F386::run(1247624, ($l1 + 8) & 0xFFFFFFFF);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 5; }
$l10 = ((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l3 < 2);
if ($t19) { break 6; }
$t20 = __loadI32($l0 + 440);
$t21 = __loadI32((($t20 + $l10) & 0xFFFFFFFF));
$l4 = $t21;
$l11 = $l4;
$t22 = !__ltu64($l11, $l5);
if ($t22) { break 4; }
$t23 = __loadI3216U((((($l6 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l4 = $t23;
$t24 = !__ltu64($l4, $l7);
if ($t24) { break 5; }
do {
$l4 = ($l8 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t25 = __loadI64($l4 + 16);
$l9 = $t25;
$t26 = __loadI64($l4 + 8);
$l12 = (int)(($l9 < -6917529027641081856));
$l9 = __add64((($l12) ? ((__shru64($l9, 56)) & 31) : $t26), -3);
$t27 = __ltu64(5, $l9);
if ($t27) { break 1; }
$t28 = __loadI32($l4);
$l4 = ($l12) ? $l4 : $t28;
do {
do {
do {
do {
$t29 = ($l9 & 0xFFFFFFFF);
if ($t29 === 0) { break 3; } elseif ($t29 === 1) { break 4; } elseif ($t29 === 2) { break 1; } elseif ($t29 === 3) { break 5; } elseif ($t29 === 4) { break 5; } elseif ($t29 === 5) { break 2; } else { break 3; }
} while (false);
$t30 = F21::run($l4, 1058726, 5);
$t31 = $t30;
if ($t31) { break 4; }
$l2 = ($l11 << (32 & 63)) | 1;
break 10;
} while (false);
$t32 = __loadI64($l4);
$t33 = ($t32 === 7310575213499737460);
if ($t33) { break 9; }
break 3;
} while (false);
$t34 = F21::run($l4, 1056717, 3);
$t35 = ($t34 === 0);
if ($t35) { break 8; }
break 2;
} while (false);
$t36 = __loadI32($l4);
$t37 = ($t36 === 1752457581);
if ($t37) { break 7; }
} while (false);
$l3 = __add64($l3, -1);
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1661093569, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}

<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F63 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadF64($l3 + 24);
$l5 = $t0;
$t1 = __loadF64($l3 + 16);
$l6 = $t1;
$t2 = __loadF64($l3 + 8);
$l7 = $t2;
$t3 = __loadF64($l3);
$l8 = $t3;
F59::run(($l4 + 72) & 0xFFFFFFFF, $l1);
$t4 = __loadI64($l4 + 88);
$l9 = $t4;
__storeI64($l4 + 184, $l9);
$t5 = __loadI64($l4 + 80);
__storeI64($l4 + 176, $t5);
$t6 = __loadI64($l4 + 72);
__storeI64($l4 + 168, $t6);
F60::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
$t7 = __loadI64($l4 + 64);
$l10 = $t7;
__storeI64($l4 + 160, $l10);
$t8 = __loadI64($l4 + 56);
$l11 = $t8;
__storeI64($l4 + 152, $l11);
$t9 = __loadI32($l4 + 52);
__storeI32($l4 + 148, $t9);
$t10 = __loadI32($l4 + 48);
$l1 = $t10;
__storeI32($l4 + 144, $l1);
$l3 = 0;
do {
do {
do {
do {
$l11 = __add64(((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l11), -1);
$t11 = __ltu64(3, $l11);
if ($t11) { break 1; }
do {
do {
$t12 = ($l11 & 0xFFFFFFFF);
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 3; } elseif ($t12 === 2) { break 3; } elseif ($t12 === 3) { break 1; } else { break 2; }
} while (false);
$t13 = __loadI32(((($l10 < -6917529027641081856)) ? (($l4 + 144) & 0xFFFFFFFF) : $l1));
$t14 = ($t13 !== 1701736302);
if ($t14) { break 2; }
$t15 = ($l10 < 1);
if ($t15) { break 3; }
F61::run(($l4 + 144) & 0xFFFFFFFF);
break 3;
} while (false);
$t16 = __loadI328U(((($l10 < -6917529027641081856)) ? (($l4 + 144) & 0xFFFFFFFF) : $l1));
$l3 = (int)(($t16 === 48));
} while (false);
do {
$t17 = ($l10 < 1);
if ($t17) { break 1; }
F61::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$t18 = ($l3 === 0);
if ($t18) { break 2; }
} while (false);
do {
$t19 = ($l9 < 1);
if ($t19) { break 1; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F64::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF);
do {
$t20 = ($l9 < 1);
if ($t20) { break 1; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$l12 = 0.75;
$l13 = 0;
$l10 = 0;
$t21 = __loadI64($l4 + 136);
$l14 = $t21;
$t22 = __loadI64($l4 + 128);
$l11 = $t22;
$t23 = __loadI32($l4 + 120);
$l15 = $t23;
$l16 = $l2;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l15 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l11 === $l10);
if ($t24) { break 2; }
F60::run(($l4 + 24) & 0xFFFFFFFF, $l3);
$t25 = __loadI64($l4 + 40);
$l9 = $t25;
__storeI64($l4 + 112, $l9);
$t26 = __loadI64($l4 + 32);
__storeI64($l4 + 104, $t26);
$t27 = __loadI64($l4 + 24);
__storeI64($l4 + 96, $t27);
$t28 = F71::run(($l4 + 96) & 0xFFFFFFFF);
$l1 = $t28 & 255;
do {
$t29 = ($l9 < 1);
if ($t29) { break 1; }
F61::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l10, 1);
$t30 = ($l1 !== 10);
if ($t30) { break 3; }
F73::run(($l4 + 8) & 0xFFFFFFFF, $l3, $l8, $l7, $l6, $l5);
do {
$t31 = __loadI64($l4 + 8);
$t32 = ($t31 !== 1);
if ($t32) { break 1; }
$l10 = __add64($l10, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t33 = __loadI64($l4 + 16);
$l12 = \unpack('e', \pack('q', $t33))[1];
$l17 = 1;
continue 2;
} while (false);
break;
}
$t34 = F67::run($l3, $l2);
$l10 = $t34;
$l16 = ((($l10 & 255) === 1)) ? (((__shru64($l10, 8)) & 0xFFFFFFFF)) : $l16;
$l10 = $l9;
continue 3;
} while (false);
F69::run($l15, $l11, $l14);
__storeI328($l0 + 12, $l13);
__storeI3216($l0 + 13, 257);
__storeI32($l0 + 8, $l16);
__storeF64($l0, ($l17 & 1) ? $l12 : (2.25));
break 3;
} while (false);
$l10 = $l9;
$l13 = $l1;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
}
}

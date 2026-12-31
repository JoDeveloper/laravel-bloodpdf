<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F669 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 152) & 0xFFFFFFFF;
$l6 = 12.0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l0 + (__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === $l7);
if ($t0) { break 3; }
F59::run(($l4 + 40) & 0xFFFFFFFF, $l8);
$t1 = __loadI64($l4 + 56);
$l9 = $t1;
__storeI64($l4 + 80, $l9);
$t2 = __loadI64($l4 + 48);
__storeI64($l4 + 72, $t2);
$t3 = __loadI64($l4 + 40);
__storeI64($l4 + 64, $t3);
F60::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t4 = __loadI64($l4 + 32);
$l10 = $t4;
$t5 = __loadI64($l4 + 24);
$l11 = $t5;
$t6 = __loadI32($l4 + 20);
$l12 = $t6;
$t7 = __loadI32($l4 + 16);
$l13 = $t7;
do {
$t8 = ($l9 < 1);
if ($t8) { break 1; }
F61::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
$l7 = __add64($l7, 1);
__storeI32($l4 + 172, $l12);
__storeI32($l4 + 168, $l13);
__storeI64($l4 + 184, $l10);
__storeI64($l4 + 176, $l11);
$l12 = 0;
do {
$l14 = (int)(($l10 < -6917529027641081856));
$l11 = __add64((($l14) ? ((__shru64($l10, 56)) & 31) : $l11), -4);
$t9 = __ltu64(1, $l11);
if ($t9) { break 1; }
do {
do {
$t10 = ($l11 & 0xFFFFFFFF);
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 1; } else { break 2; }
} while (false);
$t11 = F20::run(($l14) ? (($l4 + 168) & 0xFFFFFFFF) : $l13, 263834, 5);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = ($l10 < 1);
if ($t13) { break 4; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
break 4;
} while (false);
$t14 = __loadI32((($l14) ? (($l4 + 168) & 0xFFFFFFFF) : $l13));
$l12 = (int)(($t14 === 1819112552));
} while (false);
do {
$t15 = ($l10 < 1);
if ($t15) { break 1; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$l8 = ($l8 + 104) & 0xFFFFFFFF;
$t16 = ($l12 === 0);
if ($t16) { continue 1; }
break;
}
$l8 = ($l8 + 4294967192) & 0xFFFFFFFF;
} while (false);
$t17 = __loadI64($l8 + 32);
$l9 = $t17;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __mul32((($l10 & 0xFFFFFFFF)), 56);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l9 === $l10);
if ($t18) { continue 4; }
do {
do {
$t19 = __loadI32($l8 + 24);
$l12 = ($t19 + $l13) & 0xFFFFFFFF;
$t20 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l11 = $t20;
$t21 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l11 < -6917529027641081856));
$t22 = ((($l14) ? ((__shru64($l11, 56)) & 31) : $t21) !== 9);
if ($t22) { break 1; }
$t23 = __loadI32($l12);
$t24 = F20::run(($l14) ? $l12 : $t23, 269635, 9);
$t25 = ($t24 === 0);
if ($t25) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = __add64($l10, 1);
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI64($l4 + 144, 4624971637328130867);
__storeI64($l4 + 136, 4624971637328130867);
__storeI64($l4 + 120, 4622945017495814144);
__storeF64($l4 + 112, $l3);
__storeF64($l4 + 104, $l2);
__storeF64($l4 + 96, $l6);
__storeF64($l4 + 88, $l6);
__storeF64($l4 + 128, $l6 * (0.5));
F213::run($l4, ($l12 + 24) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
$t26 = __loadF64($l4 + 8);
$t27 = __loadI64($l4);
$l6 = (($t27 === 1)) ? $t26 : $l6;
continue 1;
}
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
return $l6;
}
}

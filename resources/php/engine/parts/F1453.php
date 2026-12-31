<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1453 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
do {
do {
$t0 = __loadI64((($l0 + 56) & 0xFFFFFFFF));
$l3 = $t0;
$t1 = !__ltu64(1, $l3);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 80);
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 8);
$l5 = $t4;
$t5 = ($l5 === 0);
if ($t5) { break 1; }
$l6 = __add64($l3, 4294967294);
$l7 = __add64($l3, -2);
$l8 = (($l2 & 0xFFFFFFFF)) >> (25 & 31);
$t6 = __loadI32($l0 + 48);
$l9 = $t6;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l2 & $l7;
$l12 = ($l9 + ((((($l6 & $l11) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = __loadI328U($l12);
$l13 = $t7;
$t8 = __loadI328U($l12 + 1);
$l14 = $t8;
$t9 = __loadI328U($l12 + 2);
$l15 = $t9;
$t10 = __loadI328U($l12 + 3);
$l16 = $t10;
$t11 = __loadI328U($l12 + 4);
$l17 = $t11;
$t12 = __loadI328U($l12 + 5);
$l18 = $t12;
$t13 = __loadI328U($l12 + 6);
$l19 = $t13;
$t14 = __loadI328U($l12 + 7);
$l20 = $t14;
$t15 = __loadI328U($l12 + 8);
$l21 = $t15;
$t16 = __loadI328U($l12 + 9);
$l22 = $t16;
$t17 = __loadI328U($l12 + 10);
$l23 = $t17;
$t18 = __loadI328U($l12 + 11);
$l24 = $t18;
$t19 = __loadI328U($l12 + 12);
$l25 = $t19;
$t20 = __loadI328U($l12 + 13);
$l26 = $t20;
$t21 = __loadI328U($l12 + 14);
$l27 = $t21;
$t22 = __loadI328U($l12 + 15);
$l28 = $t22;
$t23 = F748::run((0 - ((int)(($l13 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === $l8)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === $l8)))) & 0xFFFFFFFF);
$l12 = $t23;
$l12 = ((($l10 === 0)) ? (($l12 + 4294967295) & 0xFFFFFFFF) : 4294967295) & $l12;
$l3 = $l11 << (3 & 63);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l12 === 0);
if ($t24) { break 2; }
$l2 = __add64($l3, ((__ctz32($l12))));
$t25 = !__ltu64($l2, $l4);
if ($t25) { break 4; }
do {
$t26 = __loadI32($l0 + 72);
$t27 = __loadI32((($t26 + (((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l29 = $t27;
$l2 = $l29;
$t28 = !__ltu64($l2, $l5);
if ($t28) { break 1; }
$t29 = __loadI32($l0);
$t30 = __loadI32((($t29 + (($l29 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t31 = ($t30 === $l1);
if ($t31) { break 6; }
} while (false);
$l12 = (($l12 + 4294967295) & 0xFFFFFFFF) & $l12;
continue 1;
}
} while (false);
$t32 = F748::run((0 - ((int)(($l13 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l14 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l15 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l16 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l17 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l18 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l19 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l20 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l21 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l22 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l23 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l24 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l25 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l26 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l27 === 128)))) & 0xFFFFFFFF, (0 - ((int)(($l28 === 128)))) & 0xFFFFFFFF);
$t33 = $t32;
if ($t33) { break 2; }
$l10 = __add64($l10, 2);
$l2 = __add64($l11, $l10);
continue 1;
}
} while (false);
$l2 = -1;
} while (false);
return $l2;
}
}
